<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\TransactionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentTransactionRequest;
use App\Http\Requests\UpdatePaymentTransactionRequest;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\PaymentOrderSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PaymentController (Admin) — CRUD transaksi pembayaran.
 */
class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentOrderSyncService $paymentOrderSync,
    ) {}

    public function index(Request $request): View
    {
        $trash = $request->boolean('trash');

        $transactions = $trash
            ? PaymentTransaction::onlyTrashed()->with('order')->orderByDesc('deleted_at')->get()
            : PaymentTransaction::with('order')->orderByDesc('created_at')->get();

        $stats = [
            'total_settled' => PaymentTransaction::where('transaction_status', TransactionStatus::Settlement)->sum('gross_amount'),
            'total_pending' => PaymentTransaction::where('transaction_status', TransactionStatus::Pending)->count(),
            'total_failed'  => PaymentTransaction::whereIn('transaction_status', [
                TransactionStatus::Cancel,
                TransactionStatus::Deny,
                TransactionStatus::Expire,
            ])->count(),
            'unpaid_orders' => Order::where('payment_status', PaymentStatus::Unpaid)
                ->whereNotIn('status', ['cancelled'])
                ->count(),
        ];

        return view('admin.payments.index', compact('transactions', 'stats', 'trash'));
    }

    public function create(): View
    {
        return view('admin.payments.create', [
            'orders'              => Order::orderByDesc('id')->limit(100)->get(),
            'paymentMethods'      => PaymentMethod::cases(),
            'transactionStatuses' => TransactionStatus::cases(),
        ]);
    }

    public function store(StorePaymentTransactionRequest $request): RedirectResponse
    {
        $transaction = PaymentTransaction::create($request->validated());

        $this->paymentOrderSync->syncFromTransaction($transaction);

        return redirect()
            ->route('admin.payments.show', $transaction)
            ->with('success', 'Transaksi berhasil ditambahkan. Status order disesuaikan.');
    }

    public function show(PaymentTransaction $paymentTransaction): View
    {
        $paymentTransaction->load(['order.orderItems.menuItem']);

        return view('admin.payments.show', compact('paymentTransaction'));
    }

    public function edit(PaymentTransaction $paymentTransaction): View
    {
        return view('admin.payments.edit', [
            'paymentTransaction'  => $paymentTransaction,
            'orders'              => Order::orderByDesc('id')->limit(100)->get(),
            'paymentMethods'      => PaymentMethod::cases(),
            'transactionStatuses' => TransactionStatus::cases(),
        ]);
    }

    public function update(UpdatePaymentTransactionRequest $request, PaymentTransaction $paymentTransaction): RedirectResponse
    {
        $paymentTransaction->update($request->validated());
        $paymentTransaction->refresh();

        $this->paymentOrderSync->syncFromTransaction($paymentTransaction);

        $message = $request->isStatusOnlyPatch()
            ? 'Status transaksi berhasil diperbarui. Status order disesuaikan.'
            : 'Transaksi berhasil diperbarui. Status order disesuaikan.';

        return redirect()
            ->route('admin.payments.show', $paymentTransaction)
            ->with('success', $message);
    }

    public function destroy(PaymentTransaction $paymentTransaction): RedirectResponse
    {
        $paymentTransaction->delete();

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function restore(int $id): RedirectResponse
    {
        PaymentTransaction::withTrashed()->findOrFail($id)->restore();

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Transaksi berhasil dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        PaymentTransaction::withTrashed()->findOrFail($id)->forceDelete();

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Transaksi berhasil dihapus permanen.');
    }
}
