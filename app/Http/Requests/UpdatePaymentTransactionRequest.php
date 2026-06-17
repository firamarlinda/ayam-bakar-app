<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use App\Enums\TransactionStatus;
use App\Http\Requests\Concerns\ValidatesPaymentTransactionAmount;
use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Validator;

/**
 * Validasi update transaksi pembayaran (admin) — form penuh atau patch status saja.
 */
class UpdatePaymentTransactionRequest extends FormRequest
{
    use ValidatesPaymentTransactionAmount;

    public function authorize(): bool
    {
        return auth()->check();
    }

    public function isStatusOnlyPatch(): bool
    {
        return $this->isMethod('patch')
            && $this->has('transaction_status')
            && ! $this->has('order_id');
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('midtrans_order_id') && trim((string) $this->midtrans_order_id) === '') {
            $this->merge(['midtrans_order_id' => null]);
        }

        if (! $this->isStatusOnlyPatch()) {
            $this->mergeGrossAmountFromOrder();
        }
    }

    public function rules(): array
    {
        if ($this->isStatusOnlyPatch()) {
            return [
                'transaction_status' => ['required', new Enum(TransactionStatus::class)],
            ];
        }

        /** @var PaymentTransaction|null $transaction */
        $transaction = $this->route('paymentTransaction');

        return [
            'order_id'           => ['required', 'integer', 'exists:orders,id'],
            'midtrans_order_id'  => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('payment_transactions', 'midtrans_order_id')->ignore($transaction?->id),
            ],
            'payment_method'     => ['required', new Enum(PaymentMethod::class)],
            'gross_amount'       => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'transaction_status' => ['required', new Enum(TransactionStatus::class)],
        ];
    }

    public function messages(): array
    {
        if ($this->isStatusOnlyPatch()) {
            return [
                'transaction_status.required' => 'Status transaksi wajib dipilih.',
            ];
        }

        return [
            'order_id.required'           => 'Order wajib dipilih.',
            'order_id.exists'             => 'Order tidak ditemukan.',
            'midtrans_order_id.unique'    => 'Midtrans Order ID sudah digunakan transaksi lain.',
            'midtrans_order_id.max'       => 'Midtrans Order ID maksimal 255 karakter.',
            'payment_method.required'     => 'Metode pembayaran wajib dipilih.',
            'gross_amount.required'       => 'Jumlah pembayaran wajib diisi.',
            'gross_amount.min'            => 'Jumlah pembayaran tidak boleh negatif.',
            'gross_amount.max'            => 'Jumlah pembayaran terlalu besar.',
            'transaction_status.required' => 'Status transaksi wajib dipilih.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        if ($this->isStatusOnlyPatch()) {
            return;
        }

        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty() || ! $this->filled('order_id')) {
                return;
            }

            $order = Order::find($this->integer('order_id'));

            if ($order?->trashed()) {
                $validator->errors()->add('order_id', 'Order sudah dihapus dan tidak bisa dipakai.');
            }

            $this->validateGrossAmountMatchesOrder($validator);
        });
    }
}
