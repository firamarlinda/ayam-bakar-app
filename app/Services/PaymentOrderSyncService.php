<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\TransactionStatus;
use App\Models\Order;
use App\Models\PaymentTransaction;

/**
 * Sinkronisasi status order dari transaksi pembayaran (admin & webhook Midtrans).
 */
class PaymentOrderSyncService
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function syncFromTransaction(PaymentTransaction $transaction): void
    {
        $transaction->loadMissing('order');

        if (! $transaction->order || ! $transaction->transaction_status) {
            return;
        }

        $this->applyTransactionStatus(
            $transaction->order,
            $transaction->transaction_status,
            $transaction->payment_method
        );
    }

    /**
     * Dipakai webhook Midtrans (string status + fraud capture).
     */
    public function syncFromMidtransWebhook(
        Order $order,
        string $transactionStatus,
        ?string $fraudStatus = null,
        ?PaymentMethod $paymentMethod = null
    ): void {
        $actualPaymentMethod = $paymentMethod ?? $order->payment_method;

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $this->applyTransactionStatus($order, TransactionStatus::Settlement, $actualPaymentMethod);
            }

            return;
        }

        $status = TransactionStatus::tryFrom($transactionStatus);

        if ($status) {
            $this->applyTransactionStatus($order, $status, $actualPaymentMethod);
        }
    }

    private function applyTransactionStatus(
        Order $order,
        TransactionStatus $status,
        ?PaymentMethod $paymentMethod = null,
    ): void {
        if ($paymentMethod) {
            $order->payment_method = $paymentMethod;
        }

        $oldStatus = $order->status;

        // Tentukan status baru
        $newStatus = match ($status) {
            TransactionStatus::Settlement => ($oldStatus === OrderStatus::Completed ? OrderStatus::Completed : OrderStatus::Confirmed),
            TransactionStatus::Cancel,
            TransactionStatus::Deny,
            TransactionStatus::Expire => OrderStatus::Cancelled,
            default => $oldStatus,
        };

        // Tentukan status pembayaran
        $newPaymentStatus = match ($status) {
            TransactionStatus::Settlement => PaymentStatus::Paid,
            TransactionStatus::Cancel,
            TransactionStatus::Deny,
            TransactionStatus::Expire => PaymentStatus::Unpaid,
            TransactionStatus::Refund => PaymentStatus::Refunded,
            default => $order->payment_status,
        };

        // Update status via OrderService jika berubah agar side effects (stok, meja) terpanggil
        if ($newStatus !== $oldStatus) {
            $this->orderService->updateStatus($order, $newStatus);
        }

        // Update payment status jika berubah
        if ($newPaymentStatus !== $order->payment_status || $paymentMethod) {
            $this->orderService->updatePaymentStatus($order, $newPaymentStatus, $paymentMethod);
        }
    }
}
