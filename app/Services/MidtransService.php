<?php

namespace App\Services;

use App\Enums\TransactionStatus;
use App\Models\Order;
use App\Models\PaymentTransaction;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Notification;
use Midtrans\Snap;
use Midtrans\Transaction;

/**
 * MidtransService - Integrasi Midtrans Snap payment gateway.
 *
 * Flow:
 *   1. Customer klik "Bayar" → createSnapToken() → dapat snap_token
 *   2. Frontend buka Midtrans Snap popup dengan snap_token
 *   3. Customer bayar → Midtrans kirim webhook ke /payment/notification
 *   4. handleNotification() proses webhook → update order & transaction
 *
 * Docs: https://docs.midtrans.com/docs/snap-overview
 */
class MidtransService
{
    public function __construct(
        private readonly PaymentOrderSyncService $paymentOrderSync,
    ) {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$clientKey    = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = config('midtrans.is_sanitized');
        Config::$is3ds        = config('midtrans.is_3ds');
    }

    /**
     * Buat transaksi VA (bank transfer) via Midtrans Core API.
     *
     * Bank yang didukung: bca, bni, bri, permata, cimb, danamon, bsi, seabank
     * Mandiri menggunakan payment_type 'echannel' (Mandiri Bill).
     *
     * @return array { va_number, bank, expiry_time, midtrans_order_id, transaction_id }
     * @throws \Exception jika Midtrans API error
     */
    public function createVaCharge(Order $order, string $bank): array
    {
        $order->load(['orderItems.menuItem', 'restaurantTable']);

        $midtransOrderId = $this->buildMidtransOrderId($order);

        $customerDetails = [
            'first_name' => $order->customer_name ?? 'Customer',
            'phone'      => $order->customer_phone ?? '',
            'email'      => $order->customer_email ?? 'customer@ayambakarin.local',
        ];

        // Mandiri pakai payment_type 'echannel' (Mandiri Bill)
        if ($bank === 'mandiri') {
            $params = [
                'payment_type' => 'echannel',
                'transaction_details' => [
                    'order_id'     => $midtransOrderId,
                    'gross_amount' => (int) $order->total_amount,
                ],
                'echannel' => [
                    'bill_info1' => 'Pembayaran',
                    'bill_info2' => 'Ayam Bakarin #' . $order->id,
                ],
                'customer_details' => $customerDetails,
                'item_details'     => $this->buildItemDetails($order),
            ];

            $response = CoreApi::charge($params);

            $vaNumber = $response->bill_key ?? ($response->va_numbers[0]->va_number ?? null);
            $billCode = $response->biller_code ?? null;

            if (! $vaNumber) {
                throw new \Exception('Midtrans tidak mengembalikan nomor VA Mandiri. Response: ' . json_encode($response));
            }

            $order->update(['payment_method' => 'va']);

            // Simpan transaksi awal
            PaymentTransaction::updateOrCreate(
                ['midtrans_order_id' => $midtransOrderId],
                [
                    'order_id'                => $order->id,
                    'midtrans_transaction_id' => $response->transaction_id ?? null,
                    'payment_method'          => \App\Enums\PaymentMethod::VA,
                    'gross_amount'            => $order->total_amount,
                    'transaction_status'      => TransactionStatus::Pending,
                    'payment_type'            => 'echannel',
                    'gateway_response'        => (array) $response,
                ]
            );

            return [
                'va_number'         => $vaNumber,
                'bill_code'         => $billCode,
                'bank'              => 'mandiri',
                'expiry_time'       => $response->expiry_time ?? null,
                'midtrans_order_id' => $midtransOrderId,
                'transaction_id'    => $response->transaction_id ?? null,
            ];
        }

        // Bank lain — pakai payment_type 'bank_transfer'
        $params = [
            'payment_type' => 'bank_transfer',
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => (int) $order->total_amount,
            ],
            'bank_transfer' => [
                'bank' => $bank,
            ],
            'customer_details' => $customerDetails,
            'item_details'     => $this->buildItemDetails($order),
        ];

        $response = CoreApi::charge($params);

        $vaNumber = $response->va_numbers[0]->va_number ?? null;

        if (! $vaNumber) {
            throw new \Exception('Midtrans tidak mengembalikan nomor VA. Response: ' . json_encode($response));
        }

        $order->update(['payment_method' => 'va']);

        // Simpan transaksi awal
        PaymentTransaction::updateOrCreate(
            ['midtrans_order_id' => $midtransOrderId],
            [
                'order_id'                => $order->id,
                'midtrans_transaction_id' => $response->transaction_id ?? null,
                'payment_method'          => \App\Enums\PaymentMethod::VA,
                'gross_amount'            => $order->total_amount,
                'transaction_status'      => TransactionStatus::Pending,
                'payment_type'            => 'bank_transfer',
                'gateway_response'        => (array) $response,
            ]
        );

        return [
            'va_number'         => $vaNumber,
            'bill_code'         => null,
            'bank'              => $bank,
            'expiry_time'       => $response->expiry_time ?? null,
            'midtrans_order_id' => $midtransOrderId,
            'transaction_id'    => $response->transaction_id ?? null,
        ];
    }

    /**
     * Buat transaksi QRIS via Midtrans Core API.
     *
     * Berbeda dengan Snap, Core API mengembalikan qr_string yang bisa
     * dirender menjadi QR image di UI kita sendiri.
     *
     * @return array { qr_string, transaction_id, midtrans_order_id, gross_amount }
     * @throws \Exception jika Midtrans API error
     */
    public function createQrisCharge(Order $order): array
    {
        $order->load(['orderItems.menuItem', 'restaurantTable']);

        $midtransOrderId = $this->buildMidtransOrderId($order);

        $params = [
            'payment_type' => 'qris',
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name ?? 'Customer',
                'phone'      => $order->customer_phone ?? '',
                'email'      => $order->customer_email ?? 'customer@ayambakarin.local',
            ],
            'item_details' => $this->buildItemDetails($order),
            'qris' => [
                'acquirer' => 'gopay',
            ],
        ];

        $response = CoreApi::charge($params);

        if (!isset($response->qr_string)) {
            throw new \Exception('Midtrans tidak mengembalikan QR string. Response: ' . json_encode($response));
        }

        // Simpan midtrans_order_id ke order agar webhook bisa match
        $order->update(['payment_method' => 'qris']);

        // Simpan transaksi awal
        PaymentTransaction::updateOrCreate(
            ['midtrans_order_id' => $midtransOrderId],
            [
                'order_id'                => $order->id,
                'midtrans_transaction_id' => $response->transaction_id ?? null,
                'payment_method'          => \App\Enums\PaymentMethod::QRIS,
                'gross_amount'            => $order->total_amount,
                'transaction_status'      => TransactionStatus::Pending,
                'payment_type'            => 'qris',
                'gateway_response'        => (array) $response,
            ]
        );

        return [
            'qr_string'        => $response->qr_string,
            'transaction_id'   => $response->transaction_id ?? null,
            'midtrans_order_id'=> $midtransOrderId,
            'gross_amount'     => $response->gross_amount ?? $order->total_amount,
            'expiry_time'      => $response->expiry_time ?? null,
        ];
    }

    /**
     * Buat Snap token untuk order.
     *
     * Snap token digunakan frontend untuk membuka popup pembayaran Midtrans.
     * Token berlaku 24 jam.
     *
     * @throws \Exception jika Midtrans API error
     */
    public function createSnapToken(Order $order): string
    {
        $order->load(['orderItems.menuItem', 'restaurantTable']);

        $params = [
            'transaction_details' => [
                'order_id'     => $this->buildMidtransOrderId($order),
                'gross_amount' => (int) $order->total_amount,
            ],

            'customer_details' => [
                'first_name' => $order->customer_name ?? 'Customer',
                'phone'      => $order->customer_phone ?? '',
                'email'      => $order->customer_email ?? 'customer@ayambakarin.local',
            ],

            'item_details' => $this->buildItemDetails($order),

            'callbacks' => [
                'finish' => route('order.status', $order->id),
            ],
        ];

        return Snap::getSnapToken($params);
    }

    /**
     * Proses notifikasi webhook dari Midtrans.
     *
     * Midtrans mengirim POST ke /payment/notification setiap kali
     * status transaksi berubah. Method ini:
     *   1. Verifikasi signature key
     *   2. Simpan/update PaymentTransaction
     *   3. Update Order status & payment_status
     *
     * @throws \Exception jika signature tidak valid
     */
    public function handleNotification(): array
    {
        $notification = new Notification();

        $midtransOrderId   = $notification->order_id;
        $transactionStatus = $notification->transaction_status;
        $fraudStatus       = $notification->fraud_status;
        $grossAmount       = $notification->gross_amount;
        $paymentType       = $notification->payment_type;
        $transactionId     = $notification->transaction_id;
        $merchantId        = $notification->merchant_id;
        $statusCode        = $notification->status_code;
        $signatureKey      = $notification->signature_key;

        // 1. Verifikasi Signature Key (Keamanan)
        $validSignatureKey = hash("sha512",
            $midtransOrderId .
            $statusCode .
            $grossAmount .
            config('midtrans.server_key')
        );

        if ($signatureKey !== $validSignatureKey) {
            \Log::error('Midtrans Signature Mismatch', [
                'expected' => $validSignatureKey,
                'received' => $signatureKey,
                'order_id' => $midtransOrderId
            ]);
            throw new \Exception('Invalid signature key');
        }

        // Ambil order dari midtrans_order_id (format: "AYAM-{order_id}-{timestamp}")
        $orderId = $this->extractOrderId($midtransOrderId);
        $order   = Order::findOrFail($orderId);

        \Log::info('Midtrans Notification Received', [
            'order_id' => $order->id,
            'status'   => $transactionStatus,
            'amount'   => $grossAmount
        ]);

        // Deteksi payment method jika belum ada di order (misal dari Snap)
        $detectedMethod = $order->payment_method;
        if (! $detectedMethod) {
            $detectedMethod = match ($paymentType) {
                'qris', 'gopay', 'shopeepay' => \App\Enums\PaymentMethod::QRIS,
                'bank_transfer', 'echannel'  => \App\Enums\PaymentMethod::VA,
                default                      => null,
            };
        }

        // Simpan atau update PaymentTransaction
        $transaction = PaymentTransaction::updateOrCreate(
            ['midtrans_order_id' => $midtransOrderId],
            [
                'order_id'                  => $order->id,
                'midtrans_transaction_id'   => $transactionId,
                'payment_method'            => $detectedMethod,
                'gross_amount'              => $grossAmount,
                'transaction_status'        => TransactionStatus::tryFrom($transactionStatus),
                'fraud_status'              => $fraudStatus
                    ? \App\Enums\FraudStatus::tryFrom($fraudStatus)
                    : null,
                'payment_type'              => $paymentType,
                'merchant_id'               => $merchantId,
                'gateway_response'          => (array) $notification,
            ]
        );

        // Update order berdasarkan status Midtrans
        $this->paymentOrderSync->syncFromMidtransWebhook($order, $transactionStatus, $fraudStatus, $detectedMethod);

        return [
            'order_id'           => $order->id,
            'transaction_status' => $transactionStatus,
            'fraud_status'       => $fraudStatus,
        ];
    }

    /**
     * Cek status transaksi ke API Midtrans dan update database.
     * Berguna jika webhook tidak sampai (misal: local development).
     */
    public function syncStatusViaApi(Order $order): void
    {
        // Ambil transaksi terakhir yang belum sukses
        $transaction = PaymentTransaction::where('order_id', $order->id)
            ->where('transaction_status', '!=', TransactionStatus::Settlement)
            ->orderByDesc('created_at')
            ->first();

        if (! $transaction || ! $transaction->midtrans_order_id) {
            return;
        }

        try {
            // Panggil API Midtrans untuk get status
            $response = Transaction::status($transaction->midtrans_order_id);

            if (! isset($response->transaction_status)) {
                return;
            }

            // Sync ke order & update transaction record
            $this->paymentOrderSync->syncFromMidtransWebhook(
                $order,
                $response->transaction_status,
                $response->fraud_status ?? null,
                $transaction->payment_method
            );

            $transaction->update([
                'transaction_status' => TransactionStatus::tryFrom($response->transaction_status),
                'gateway_response'   => (array) $response,
            ]);

            \Log::info("Manual sync success for order #{$order->id}", [
                'status' => $response->transaction_status
            ]);

        } catch (\Exception $e) {
            // Jika 404 (not found), abaikan saja mungkin belum di-charge
            if (str_contains($e->getMessage(), '404')) {
                return;
            }
            \Log::warning("Manual sync failed for order #{$order->id}: " . $e->getMessage());
        }
    }

    /**
     * Build item_details untuk Midtrans dari order items.
     * Midtrans memvalidasi bahwa sum(item_details) === gross_amount.
     */
    private function buildItemDetails(Order $order): array
    {
        $items = $order->orderItems->map(fn ($item) => [
            'id'       => (string) $item->menu_id,
            'price'    => (int) $item->price_at_order,
            'quantity' => $item->quantity,
            'name'     => substr($item->menuItem?->name ?? 'Menu', 0, 50),
        ])->toArray();

        // Validasi: total item_details harus sama dengan gross_amount
        $itemTotal = collect($items)->sum(fn ($i) => $i['price'] * $i['quantity']);
        $diff      = (int) $order->total_amount - $itemTotal;

        // Tambahkan adjustment jika ada selisih (misal: diskon, biaya layanan)
        if ($diff !== 0) {
            $items[] = [
                'id'       => 'ADJUSTMENT',
                'price'    => $diff,
                'quantity' => 1,
                'name'     => 'Penyesuaian',
            ];
        }

        return $items;
    }

    /**
     * Format order_id untuk Midtrans.
     * Harus unik — pakai prefix + order_id + timestamp.
     */
    private function buildMidtransOrderId(Order $order): string
    {
        return 'AYAM-' . $order->id . '-' . time();
    }

    /**
     * Ekstrak order_id dari midtrans_order_id.
     * Format: "AYAM-{order_id}-{timestamp}"
     */
    private function extractOrderId(string $midtransOrderId): int
    {
        // AYAM-123-1234567890 → 123
        $parts = explode('-', $midtransOrderId);

        return (int) ($parts[1] ?? 0);
    }
}
