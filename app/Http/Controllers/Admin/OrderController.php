<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;

/**
 * OrderController (Admin) - Manajemen pesanan (full CRUD + soft delete).
 */
class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    /**
     * Daftar semua order, bisa difilter by status.
     * GET /admin/orders
     * GET /admin/orders?trash=1  → tampilkan soft-deleted
     */
    public function index(Request $request): View
    {
        $trash = $request->boolean('trash');

        $query = Order::with(['restaurantTable', 'orderItems'])
            ->orderByDesc('created_at');

        if ($trash) {
            $query->onlyTrashed();
        } else {
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('payment_status')) {
                $query->where('payment_status', $request->payment_status);
            }
        }

        $orders = $query->get();

        // Hitung jumlah per status (hanya untuk mode normal)
        $counts = collect(OrderStatus::cases())
            ->mapWithKeys(fn (OrderStatus $s) => [
                $s->value => Order::where('status', $s)->count(),
            ])
            ->prepend(Order::count(), 'all')
            ->all();

        $trashedCount = Order::onlyTrashed()->count();

        return view('admin.orders.index', compact('orders', 'counts', 'trash', 'trashedCount'));
    }

    /**
     * Form tambah order baru.
     * GET /admin/orders/create
     */
    public function create(): View
    {
        $tables      = RestaurantTable::orderBy('table_number')->get();
        $menuItems   = MenuItem::where('stock', '>', 0)->orderBy('name')->get();
        $orderStatuses   = OrderStatus::cases();
        $paymentStatuses = PaymentStatus::cases();
        $paymentMethods  = PaymentMethod::cases();

        return view('admin.orders.create', compact('tables', 'menuItems', 'orderStatuses', 'paymentStatuses', 'paymentMethods'));
    }

    /**
     * Simpan order baru.
     * POST /admin/orders
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'table_id'       => ['required', 'exists:restaurant_tables,id'],
            'customer_name'  => ['nullable', 'string', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'customer_email' => ['nullable', 'email', 'max:100'],
            'status'         => ['required', new Enum(OrderStatus::class)],
            'payment_status' => ['required', new Enum(PaymentStatus::class)],
            'payment_method' => ['nullable', new Enum(PaymentMethod::class)],
            'notes'          => ['nullable', 'string', 'max:500'],
            'items'          => ['required', 'array', 'min:1'],
            'items.*.menu_id'      => ['required', 'exists:menu_items,id'],
            'items.*.quantity'     => ['required', 'integer', 'min:1'],
            'items.*.special_notes' => ['nullable', 'string', 'max:255'],
        ], [
            'table_id.required'    => 'Meja wajib dipilih.',
            'table_id.exists'      => 'Meja tidak ditemukan.',
            'status.required'      => 'Status pesanan wajib dipilih.',
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
            'items.required'       => 'Minimal satu item pesanan harus ditambahkan.',
            'items.min'            => 'Minimal satu item pesanan harus ditambahkan.',
            'items.*.menu_id.required' => 'Menu wajib dipilih.',
            'items.*.quantity.required' => 'Jumlah wajib diisi.',
            'items.*.quantity.min'      => 'Jumlah minimal 1.',
        ]);

        $order = Order::create([
            'table_id'       => $validated['table_id'],
            'customer_name'  => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'status'         => $validated['status'],
            'payment_status' => $validated['payment_status'],
            'payment_method' => $validated['payment_method'] ?? null,
            'notes'          => $validated['notes'] ?? null,
            'total_amount'   => 0,
        ]);

        foreach ($validated['items'] as $item) {
            $menu = MenuItem::findOrFail($item['menu_id']);
            OrderItem::create([
                'order_id'       => $order->id,
                'menu_id'        => $menu->id,
                'quantity'       => $item['quantity'],
                'price_at_order' => $menu->price,
                'special_notes'  => $item['special_notes'] ?? null,
            ]);
        }

        $order->refreshTotal();

        // Tandai meja sebagai occupied jika status bukan selesai/batal
        if (! OrderStatus::from($validated['status'])->freesTable()) {
            $order->restaurantTable->markOccupied();
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', "Pesanan #{$order->id} berhasil dibuat.");
    }

    /**
     * Detail order beserta semua items dan ratings.
     * GET /admin/orders/{order}
     */
    public function show(Order $order): View
    {
        $order->load([
            'restaurantTable',
            'orderItems.menuItem',
            'orderItems.rating',
            'paymentTransactions',
        ]);

        $orderStatuses  = OrderStatus::cases();
        $paymentStatuses = PaymentStatus::cases();
        $paymentMethods  = PaymentMethod::cases();

        return view('admin.orders.show', compact('order', 'orderStatuses', 'paymentStatuses', 'paymentMethods'));
    }

    /**
     * Form edit order.
     * GET /admin/orders/{order}/edit
     */
    public function edit(Order $order): View
    {
        $order->load(['restaurantTable', 'orderItems.menuItem']);

        $tables          = RestaurantTable::orderBy('table_number')->get();
        $menuItems       = MenuItem::orderBy('name')->get();
        $orderStatuses   = OrderStatus::cases();
        $paymentStatuses = PaymentStatus::cases();
        $paymentMethods  = PaymentMethod::cases();

        return view('admin.orders.edit', compact('order', 'tables', 'menuItems', 'orderStatuses', 'paymentStatuses', 'paymentMethods'));
    }

    /**
     * Update data order.
     * PUT /admin/orders/{order}
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'table_id'       => ['required', 'exists:restaurant_tables,id'],
            'customer_name'  => ['nullable', 'string', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'customer_email' => ['nullable', 'email', 'max:100'],
            'status'         => ['required', new Enum(OrderStatus::class)],
            'payment_status' => ['required', new Enum(PaymentStatus::class)],
            'payment_method' => ['nullable', new Enum(PaymentMethod::class)],
            'notes'          => ['nullable', 'string', 'max:500'],
            'items'          => ['required', 'array', 'min:1'],
            'items.*.menu_id'       => ['required', 'exists:menu_items,id'],
            'items.*.quantity'      => ['required', 'integer', 'min:1'],
            'items.*.special_notes' => ['nullable', 'string', 'max:255'],
        ], [
            'table_id.required'    => 'Meja wajib dipilih.',
            'table_id.exists'      => 'Meja tidak ditemukan.',
            'status.required'      => 'Status pesanan wajib dipilih.',
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
            'items.required'       => 'Minimal satu item pesanan harus ditambahkan.',
            'items.min'            => 'Minimal satu item pesanan harus ditambahkan.',
            'items.*.menu_id.required' => 'Menu wajib dipilih.',
            'items.*.quantity.required' => 'Jumlah wajib diisi.',
            'items.*.quantity.min'      => 'Jumlah minimal 1.',
        ]);

        $oldStatus = $order->status;

        $order->update([
            'table_id'       => $validated['table_id'],
            'customer_name'  => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'status'         => $validated['status'],
            'payment_status' => $validated['payment_status'],
            'payment_method' => $validated['payment_method'] ?? null,
            'notes'          => $validated['notes'] ?? null,
        ]);

        // Sync items (otomatis handle stok)
        $this->orderService->syncOrderItems($order, $validated['items']);

        // Handle side effects status (stok & meja) jika status berubah
        if ($validated['status'] !== $oldStatus->value) {
            // Kita panggil updateStatus lagi (meskipun sudah diupdate di atas)
            // untuk memicu logika stok dan meja yang ada di OrderService
            $this->orderService->updateStatus($order, $validated['status']);
        } else {
            // Jika status tidak berubah, pastikan meja dicek (mungkin payment_status berubah)
            $this->orderService->checkAndReleaseTable($order);
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', "Pesanan #{$order->id} berhasil diperbarui.");
    }

    /**
     * Update status order.
     * PATCH /admin/orders/{order}/status
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => ['required', new Enum(OrderStatus::class)],
        ]);

        $this->orderService->updateStatus($order, $request->status);

        $label = OrderStatus::from($request->status)->label();

        return redirect()->back()
            ->with('success', "Status pesanan #{$order->id} diubah menjadi \"{$label}\".");
    }

    /**
     * Update status pembayaran order.
     * PATCH /admin/orders/{order}/payment
     */
    public function updatePayment(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'payment_status' => ['required', new Enum(PaymentStatus::class)],
            'payment_method' => ['nullable', new Enum(PaymentMethod::class)],
        ]);

        $this->orderService->updatePaymentStatus(
            $order,
            $request->payment_status,
            $request->payment_method
        );

        $label = PaymentStatus::from($request->payment_status)->label();

        return redirect()->back()
            ->with('success', "Status pembayaran pesanan #{$order->id} diubah menjadi \"{$label}\".");
    }

    /**
     * Soft delete order.
     * DELETE /admin/orders/{order}
     */
    public function destroy(Order $order): RedirectResponse
    {
        $orderId = $order->id;
        $this->orderService->deleteOrder($order);

        return redirect()->route('admin.orders.index')
            ->with('success', "Pesanan #{$orderId} berhasil dihapus.");
    }

    /**
     * Restore order dari trash.
     * PATCH /admin/orders/{id}/restore
     */
    public function restore(int $id): RedirectResponse
    {
        $order = $this->orderService->restoreOrder($id);

        return redirect()->route('admin.orders.index', ['trash' => 1])
            ->with('success', "Pesanan #{$order->id} berhasil dipulihkan.");
    }

    /**
     * Hapus permanen order dari trash.
     * DELETE /admin/orders/{id}/force
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $order = Order::onlyTrashed()->findOrFail($id);
        $order->orderItems()->forceDelete();
        $order->forceDelete();

        return redirect()->route('admin.orders.index', ['trash' => 1])
            ->with('success', "Pesanan #{$id} berhasil dihapus permanen.");
    }
}
