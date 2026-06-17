<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreOrderRequest - Validasi untuk membuat order baru.
 */
class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Public — customer tidak perlu login
    }

    public function rules(): array
    {
        return [
            'table_id'               => ['required', 'integer', 'exists:restaurant_tables,id'],
            'customer_name'          => ['nullable', 'string', 'max:255'],
            'customer_phone'         => ['nullable', 'string', 'max:20'],
            'customer_email'         => ['nullable', 'email', 'max:255'],
            'notes'                  => ['nullable', 'string', 'max:1000'],
            'items'                  => ['required', 'array', 'min:1'],
            'items.*.menu_id'        => ['required', 'integer', 'exists:menu_items,id'],
            'items.*.quantity'       => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.special_notes'  => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'table_id.required'      => 'Meja wajib dipilih.',
            'table_id.exists'        => 'Meja tidak ditemukan.',
            'items.required'         => 'Pesanan tidak boleh kosong.',
            'items.min'              => 'Minimal 1 item harus dipesan.',
            'items.*.menu_id.exists' => 'Menu tidak ditemukan.',
            'items.*.quantity.min'   => 'Jumlah minimal 1.',
        ];
    }
}
