<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreRatingRequest - Validasi untuk submit rating.
 */
class StoreRatingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Public — customer tidak perlu login
    }

    public function rules(): array
    {
        return [
            'order_item_id' => ['required', 'integer', 'exists:order_items,id'],
            'menu_id'       => ['required', 'integer', 'exists:menu_items,id'],
            'order_id'      => ['required', 'integer', 'exists:orders,id'],
            'rating'        => ['required', 'integer', 'min:1', 'max:5'],
            'comment'       => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Rating wajib dipilih.',
            'rating.min'      => 'Rating minimal 1 bintang.',
            'rating.max'      => 'Rating maksimal 5 bintang.',
        ];
    }
}
