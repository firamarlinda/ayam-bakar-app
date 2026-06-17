<?php

namespace App\Http\Requests;

use App\Enums\TableStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

/**
 * StoreRestaurantTableRequest - Validasi untuk membuat meja baru.
 */
class StoreRestaurantTableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'table_number' => ['required', 'integer', 'min:1', 'unique:restaurant_tables,table_number'],
            'status'       => ['sometimes', new Enum(TableStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique'   => 'Nomor meja sudah digunakan.',
        ];
    }
}
