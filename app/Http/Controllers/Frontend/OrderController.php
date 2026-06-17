<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRatingRequest;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Services\MidtransService;
use App\Services\OrderService;
use App\Services\RatingService;
use App\Services\SeoService;
use App\Support\OrderingGate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * OrderController - Customer ordering flow.
 */
class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService  $orderService,
        private readonly RatingService $ratingService,
        private readonly MidtransService $midtransService,
    ) {}

    /**
     * Initialize order session (store table, customer info).
     * POST /order/init
     */
    public function init(Request $request): RedirectResponse
    {
        if (OrderingGate::isEnabled() && ! OrderingGate::isTableVerified()) {
            return redirect()->route('home')
                ->with('error', 'Silakan scan QR code di meja Anda terlebih dahulu.');
        }

        $sessionTable = OrderingGate::sessionTable() ?? OrderingGate::defaultTable();

        if (! $sessionTable) {
            return redirect()->route('home')
                ->with('error', 'Belum ada meja tersedia. Hubungi staff restoran.');
        }

        $allowedOrderTypes = config('ordering.takeaway_enabled')
            ? ['dine-in', 'takeaway']
            : ['dine-in'];

        $request->validate([
            'table_id'        => ['required', 'integer', 'exists:restaurant_tables,id'],
            'order_type'      => ['required', 'in:' . implode(',', $allowedOrderTypes)],
            'guest_count'     => ['required', 'integer', 'min:1', 'max:10'],
            'customer_name'   => ['required', 'string', 'max:255'],
            'customer_phone'  => ['nullable', 'string', 'max:20'],
        ]);

        if (OrderingGate::isEnabled() && (int) $request->table_id !== (int) $sessionTable->id) {
            return redirect()->route('home')
                ->with('error', 'Data meja tidak valid. Silakan scan QR ulang.');
        }

        $table = RestaurantTable::findOrFail($request->table_id);

        OrderingGate::rememberTable($table);

        session([
            'order_type'       => $request->order_type,
            'guest_count'      => $request->guest_count,
            'customer_name'    => $request->customer_name,
            'customer_phone'   => $request->customer_phone,
            'cart'             => [],
            'ordering_started' => true,
        ]);

        return redirect()->route('menu.index');
    }

    /**
     * Halaman keranjang / checkout.
     * GET /order
     */
    public function create(): View|RedirectResponse
    {
        $table = OrderingGate::sessionTable();

        $seo = (new SeoService())->set(
            title: $table
                ? 'Pesan — Meja #' . $table->table_number
                : 'Keranjang',
            description: 'Review keranjang dan selesaikan pesananmu.',
        );

        return view('frontend.orders.create', [
            'table' => $table,
            'seo'   => $seo,
        ]);
    }

    /**
     * Proses submit order dari customer.
     * POST /order
     */
    public function store(Request $request): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('menu.index')
                ->with('error', 'Keranjang kosong.');
        }

        $table = OrderingGate::sessionTable();

        if (! $table && ! OrderingGate::isEnabled()) {
            $table = OrderingGate::defaultTable();
        }

        if (! $table) {
            return redirect()->route('home')
                ->with('error', 'Sesi meja tidak ditemukan. Silakan scan QR ulang.');
        }

        $orderData = [
            'table_id'        => $table->id,
            'customer_name'   => session('customer_name'),
            'customer_phone'  => session('customer_phone'),
            'notes'           => $request->notes,
            'items'           => [],
        ];

        foreach ($cart as $id => $item) {
            // Validasi stok terakhir sebelum checkout
            $menuItem = MenuItem::find($item['id']);
            if (! $menuItem || ! $menuItem->isInStock()) {
                return redirect()->route('menu.index')
                    ->with('error', "Maaf, stok {$item['name']} tiba-tiba habis. Silakan periksa kembali keranjang Anda.");
            }

            $orderData['items'][] = [
                'menu_id'       => $item['id'],
                'quantity'      => $item['qty'],
                'special_notes' => $item['notes'] ?? null,
            ];
        }

        $order = $this->orderService->createOrder($orderData);

        session()->forget(['cart']);

        // Jika bayar di kasir, arahkan ke halaman konfirmasi kasir
        if ($request->payment_method === 'cashier') {
            return redirect()->route('order.pending', $order->id)
                ->with('success', 'Pesanan berhasil! Silakan menuju kasir untuk pembayaran.');
        }

        // VA — simpan pilihan bank di session lalu ke halaman VA
        if ($request->payment_method === 'va') {
            session(['va_bank_' . $order->id => $request->va_bank]);
            return redirect()->route('order.pay.va', $order->id)
                ->with('success', 'Pesanan berhasil! Selesaikan pembayaran Virtual Account.');
        }

        // QRIS — arahkan ke halaman pembayaran QR
        return redirect()->route('order.pay', $order->id)
            ->with('success', 'Pesanan berhasil! Selesaikan pembayaran QRIS.');
    }

    /**
     * Halaman konfirmasi menunggu kasir (customer bayar di kasir).
     * GET /order/{order}/pending
     */
    public function pending(Order $order): View
    {
        $order->load([
            'restaurantTable',
            'orderItems.menuItem',
        ]);

        $seo = (new SeoService())->set(
            title: "Menunggu Konfirmasi — Pesanan #{$order->id}",
            description: 'Tunjukkan halaman ini ke kasir untuk konfirmasi pembayaran.',
        );

        return view('frontend.orders.pending', compact('order', 'seo'));
    }

    /**
     * Polling status order untuk halaman pending (JSON).
     * GET /order/{order}/poll
     */
    public function pollStatus(Order $order): JsonResponse
    {
        // Jika belum lunas, coba sync dengan Midtrans API (antisipasi webhook gagal di local)
        if ($order->payment_status?->value !== 'paid') {
            $this->midtransService->syncStatusViaApi($order);
            $order->refresh();
        }

        return response()->json([
            'status'         => $order->status?->value,
            'payment_status' => $order->payment_status?->value,
        ]);
    }

    /**
     * Halaman status order (customer polling).
     * GET /order/{order}/status
     */
    public function status(Order $order): View
    {
        $order->load([
            'restaurantTable',
            'orderItems.menuItem',
            'orderItems.rating',
        ]);

        $seo = (new SeoService())->set(
            title: "Status Pesanan #{$order->id}",
            description: "Pantau status pesanan #{$order->id} secara real-time.",
        );

        return view('frontend.orders.status', compact('order', 'seo'));
    }

    /**
     * Submit rating untuk item dalam order.
     * POST /order/{order}/rating
     */
    public function submitRating(StoreRatingRequest $request, Order $order): RedirectResponse
    {
        $this->ratingService->submitRating($request->validated());

        return redirect()->route('order.status', $order->id)
            ->with('success', 'Rating berhasil dikirim! Terima kasih.');
    }

    /**
     * Halaman riwayat pesanan customer — cari by order ID.
     *
     * Tidak pakai session/cookie — customer masukkan order ID.
     * GET /orders
     * GET /orders?ids=1,2,3
     */
    public function history(Request $request): View
    {
        $orders = collect();

        if ($request->filled('ids')) {
            $ids    = array_filter(array_map('intval', explode(',', $request->ids)));
            $orders = Order::with(['restaurantTable', 'orderItems.menuItem'])
                ->whereIn('id', $ids)
                ->orderByDesc('created_at')
                ->get();
        }

        $seo = (new SeoService())->set(
            title: 'Riwayat Pesanan',
            description: 'Cek status dan riwayat pesananmu di Ayam Bakarin!',
        );

        return view('frontend.orders.history', compact('orders', 'seo'));
    }

    /**
     * Update cart item quantity.
     * POST /order/cart/update
     * Supports both legacy integer item_id and new cart_key (string).
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'cart_key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = session('cart', []);
        $key  = $request->cart_key;

        if ((int) $request->quantity === 0) {
            unset($cart[$key]);
        } elseif (isset($cart[$key])) {
            $cart[$key]['qty'] = (int) $request->quantity;
        }

        session(['cart' => $cart]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->back();
    }

    /**
     * Remove item from cart.
     * POST /order/cart/remove
     */
    public function removeFromCart(Request $request): RedirectResponse
    {
        $request->validate([
            'cart_key' => ['required', 'string'],
        ]);

        $cart = session('cart', []);
        unset($cart[$request->cart_key]);
        session(['cart' => $cart]);

        return redirect()->back();
    }

    /**
     * Lookup order by ID — redirect ke status page.
     * POST /orders/lookup
     */
    public function lookup(Request $request): RedirectResponse
    {
        $request->validate([
            'order_id' => ['required', 'integer', 'min:1'],
        ], [
            'order_id.required' => 'Nomor pesanan wajib diisi.',
            'order_id.integer'  => 'Nomor pesanan harus berupa angka.',
        ]);

        $order = Order::find($request->order_id);

        if (! $order) {
            return redirect()->route('orders.history')
                ->withInput()
                ->with('error', "Pesanan #{$request->order_id} tidak ditemukan.");
        }

        return redirect()->route('order.status', $order->id);
    }
}
