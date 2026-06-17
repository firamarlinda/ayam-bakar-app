<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use Illuminate\Support\Facades\DB;

/**
 * OrderService - Business logic untuk order management.
 */
class OrderService
{
    /**
     * Buat order baru dan tandai meja sebagai occupied.
     */
    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $order = Order::create([
                'table_id'       => $data['table_id'],
                'customer_name'  => $data['customer_name'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'customer_email' => $data['customer_email'] ?? null,
                'notes'          => $data['notes'] ?? null,
                'status'         => OrderStatus::Confirmed,
                'payment_status' => PaymentStatus::Unpaid,
                'total_amount'   => 0,
            ]);

            // Tandai meja sebagai occupied
            RestaurantTable::find($data['table_id'])->markOccupied();

            // Tambah items jika disertakan dalam request
            if (! empty($data['items'])) {
                $this->addItemsToOrder($order, $data['items']);
            }

            return $order->load(['restaurantTable', 'orderItems.menuItem']);
        });
    }

    /**
     * Tambah banyak item ke order sekaligus.
     */
    public function addItemsToOrder(Order $order, array $items): void
    {
        DB::transaction(function () use ($order, $items) {
            foreach ($items as $item) {
                $menuItem = MenuItem::findOrFail($item['menu_id']);

                OrderItem::create([
                    'order_id'       => $order->id,
                    'menu_id'        => $item['menu_id'],
                    'quantity'       => $item['quantity'],
                    'price_at_order' => $menuItem->price,
                    'special_notes'  => $item['special_notes'] ?? null,
                ]);

                // Kurangi stok menu
                $menuItem->reduceStock($item['quantity']);
            }

            $order->load('orderItems');
            $order->refreshTotal();
        });
    }

    /**
     * Update status order dan handle side effects.
     *
     * Side effect: completed & paid / cancelled → bebaskan meja.
     */
    public function updateStatus(Order $order, string|OrderStatus $status): Order
    {
        return DB::transaction(function () use ($order, $status) {
            // Terima string atau Enum
            $enumStatus = $status instanceof OrderStatus
                ? $status
                : OrderStatus::from($status);

            $oldStatus = $order->status;
            $order->update(['status' => $enumStatus]);

            // Jika status berubah menjadi Cancelled, kembalikan stok
            if ($enumStatus === OrderStatus::Cancelled && $oldStatus !== OrderStatus::Cancelled) {
                $this->restoreOrderStock($order);
            }
            // Jika status berubah DARI Cancelled ke status aktif lagi (misal salah klik), kurangi stok lagi
            elseif ($oldStatus === OrderStatus::Cancelled && $enumStatus !== OrderStatus::Cancelled) {
                $this->reduceOrderStock($order);
            }

            $this->checkAndReleaseTable($order);

            return $order->fresh();
        });
    }

    /**
     * Kembalikan semua stok item dalam satu order.
     */
    private function restoreOrderStock(Order $order): void
    {
        $order->load('orderItems.menuItem');

        foreach ($order->orderItems as $item) {
            $item->menuItem?->restoreStock($item->quantity);
        }
    }

    /**
     * Kurangi semua stok item dalam satu order.
     */
    private function reduceOrderStock(Order $order): void
    {
        $order->load('orderItems.menuItem');

        foreach ($order->orderItems as $item) {
            $item->menuItem?->reduceStock($item->quantity);
        }
    }

    /**
     * Update status pembayaran order.
     */
    public function updatePaymentStatus(Order $order, string|PaymentStatus $status, string|PaymentMethod|null $method = null): Order
    {
        $enumStatus = $status instanceof PaymentStatus
            ? $status
            : PaymentStatus::from($status);

        $data = ['payment_status' => $enumStatus];
        if ($method) {
            $data['payment_method'] = $method;
        }

        $order->update($data);

        $this->checkAndReleaseTable($order);

        return $order->fresh();
    }

    /**
     * Update/Sync item pesanan (biasanya dari admin).
     */
    public function syncOrderItems(Order $order, array $items): void
    {
        DB::transaction(function () use ($order, $items) {
            // 1. Kembalikan stok item lama sebelum dihapus (hanya jika statusnya bukan Cancelled)
            // Karena jika Cancelled, stok sudah dikembalikan sebelumnya.
            if ($order->status !== OrderStatus::Cancelled) {
                $this->restoreOrderStock($order);
            }

            // 2. Hapus item lama secara fisik
            $order->orderItems()->forceDelete();

            // 3. Tambahkan item baru
            foreach ($items as $item) {
                $menuItem = MenuItem::findOrFail($item['menu_id']);

                OrderItem::create([
                    'order_id'       => $order->id,
                    'menu_id'        => $item['menu_id'],
                    'quantity'       => $item['quantity'],
                    'price_at_order' => $menuItem->price,
                    'special_notes'  => $item['special_notes'] ?? null,
                ]);

                // Kurangi stok baru (hanya jika statusnya bukan Cancelled)
                if ($order->status !== OrderStatus::Cancelled) {
                    $menuItem->reduceStock($item['quantity']);
                }
            }

            $order->load('orderItems');
            $order->refreshTotal();
        });
    }

    /**
     * Hapus order dan handle side effects (kembalikan stok jika perlu).
     */
    public function deleteOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            // Jika belum dibatalkan, kembalikan stok saat dihapus
            if ($order->status !== OrderStatus::Cancelled) {
                $this->restoreOrderStock($order);
            }

            // Bebaskan meja jika belum bebas
            if (! $order->status?->freesTable()) {
                $order->restaurantTable?->markAvailable();
            }

            $order->delete();
        });
    }

    /**
     * Pulihkan order yang dihapus.
     */
    public function restoreOrder(int $id): Order
    {
        return DB::transaction(function () use ($id) {
            $order = Order::onlyTrashed()->findOrFail($id);
            $order->restore();

            // Jika statusnya bukan Cancelled, kurangi stok lagi karena saat hapus stok dikembalikan
            if ($order->status !== OrderStatus::Cancelled) {
                $this->reduceOrderStock($order);
            }

            return $order;
        });
    }

    /**
     * Bebaskan meja jika order sudah selesai & lunas, atau jika dibatalkan.
     */
    public function checkAndReleaseTable(Order $order): void
    {
        $order->refresh();

        $isCompletedAndPaid = ($order->status === OrderStatus::Completed && $order->payment_status === PaymentStatus::Paid);
        $isCancelled = ($order->status === OrderStatus::Cancelled);

        if ($isCompletedAndPaid || $isCancelled) {
            $order->restaurantTable?->markAvailable();
        }
    }
}
