<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * PaymentController - Handle Midtrans payment flow.
 *
 * Flow customer:
 *   1. GET  /order/{order}/pay         → halaman konfirmasi pembayaran
 *   2. POST /order/{order}/pay/token   → dapat snap_token (AJAX)
 *   3. [Midtrans Snap popup]           → customer bayar
 *   4. POST /payment/notification      → webhook dari Midtrans (server-to-server)
 *   5. GET  /order/{order}/status      → customer lihat status akhir
 */
class PaymentController extends Controller
{
    public function __construct(
        private readonly MidtransService $midtransService
    ) {}

    /**
     * Halaman pembayaran Virtual Account.
     * GET /order/{order}/pay/va
     */
    public function showVa(Order $order): View|RedirectResponse
    {
        if ($order->payment_status?->value === 'paid') {
            return redirect()->route('order.status', $order->id)
                ->with('success', 'Pesanan ini sudah dibayar.');
        }

        $order->load(['orderItems.menuItem', 'restaurantTable']);

        $vaBank = session('va_bank_' . $order->id);

        if (! $vaBank) {
            return redirect()->route('order.create')
                ->with('error', 'Sesi pembayaran tidak valid. Silakan ulangi pesanan.');
        }

        // Ambil dari session jika sudah pernah di-charge (hindari duplicate charge)
        $vaData = session('va_data_' . $order->id);

        if (! $vaData) {
            try {
                $vaData = $this->midtransService->createVaCharge($order, $vaBank);
                session(['va_data_' . $order->id => $vaData]);
            } catch (\Exception $e) {
                report($e);
                return redirect()->route('order.create')
                    ->with('error', 'Gagal membuat Virtual Account. Silakan coba lagi.');
            }
        }

        return view('frontend.payment.va', compact('order', 'vaBank', 'vaData'));
    }

    /**
     * Halaman konfirmasi pembayaran sebelum buka Snap.
     * GET /order/{order}/pay
     */
    public function show(Order $order): View|RedirectResponse
    {
        // Jika sudah dibayar, langsung ke status
        if ($order->payment_status?->value === 'paid') {
            return redirect()->route('order.status', $order->id)
                ->with('success', 'Pesanan ini sudah dibayar.');
        }

        $order->load(['orderItems.menuItem', 'restaurantTable']);

        $clientKey = config('midtrans.client_key');
        $snapUrl   = config('midtrans.snap_url');

        return view('frontend.payment.show', compact('order', 'clientKey', 'snapUrl'));
    }

    /**
     * Generate QRIS via Midtrans Core API (UI kita sendiri).
     * Mengembalikan qr_string untuk dirender sebagai QR image di frontend.
     *
     * POST /order/{order}/pay/qris
     */
    public function getQris(Order $order): JsonResponse
    {
        if ($order->payment_status?->value === 'paid') {
            return response()->json(['error' => 'Pesanan ini sudah dibayar.'], 422);
        }

        try {
            $result = $this->midtransService->createQrisCharge($order);

            return response()->json($result);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'error' => 'Gagal membuat QR Code. Silakan coba lagi.',
            ], 500);
        }
    }

    /**
     * Generate Snap token via AJAX.
     * Dipanggil oleh JavaScript di halaman payment.
     *
     * POST /order/{order}/pay/token
     */
    public function getToken(Order $order): JsonResponse
    {
        try {
            $snapToken = $this->midtransService->createSnapToken($order);

            return response()->json([
                'snap_token' => $snapToken,
                'order_id'   => $order->id,
            ]);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'error' => 'Gagal membuat token pembayaran. Silakan coba lagi.',
            ], 500);
        }
    }

    /**
     * Handle webhook notifikasi dari Midtrans (server-to-server).
     *
     * Midtrans mengirim POST ke endpoint ini setiap kali status transaksi
     * berubah. Endpoint ini HARUS:
     *   - Tidak memerlukan CSRF (dikecualikan di middleware)
     *   - Dapat diakses publik oleh server Midtrans
     *   - Selalu return HTTP 200 agar Midtrans tidak retry
     *
     * POST /payment/notification
     */
    public function notification(Request $request): Response
    {
        try {
            $result = $this->midtransService->handleNotification();

            \Log::info('Midtrans notification processed', $result);

            return response('OK', 200);
        } catch (\Exception $e) {
            \Log::error('Midtrans notification error: ' . $e->getMessage(), [
                'payload' => $request->all(),
            ]);

            // Tetap return 200 agar Midtrans tidak retry terus-menerus
            return response('Error logged', 200);
        }
    }

    /**
     * Halaman sukses setelah pembayaran (callback dari Midtrans Snap).
     * GET /payment/finish
     */
    public function finish(Request $request): RedirectResponse
    {
        $orderId = $request->query('order_id');

        if ($orderId) {
            // Ekstrak order ID dari midtrans_order_id (format: AYAM-{id}-{ts})
            $parts   = explode('-', $orderId);
            $localId = $parts[1] ?? null;

            if ($localId) {
                return redirect()->route('order.status', $localId)
                    ->with('success', 'Pembayaran berhasil diproses!');
            }
        }

        return redirect()->route('home');
    }

    /**
     * Halaman unfinish (customer tutup Snap sebelum selesai).
     * GET /payment/unfinish
     */
    public function unfinish(Request $request): RedirectResponse
    {
        $orderId = $request->query('order_id');
        $parts   = explode('-', $orderId ?? '');
        $localId = $parts[1] ?? null;

        if ($localId) {
            return redirect()->route('order.pay', $localId)
                ->with('error', 'Pembayaran belum selesai. Silakan coba lagi.');
        }

        return redirect()->route('home');
    }

    /**
     * Halaman error pembayaran.
     * GET /payment/error
     */
    public function error(Request $request): RedirectResponse
    {
        $orderId = $request->query('order_id');
        $parts   = explode('-', $orderId ?? '');
        $localId = $parts[1] ?? null;

        if ($localId) {
            return redirect()->route('order.pay', $localId)
                ->with('error', 'Pembayaran gagal. Silakan coba metode lain.');
        }

        return redirect()->route('home');
    }
}
