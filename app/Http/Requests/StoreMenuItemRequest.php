<?php

namespace App\Http\Requests;

use App\Enums\MenuCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

/**
 * StoreMenuItemRequest - Validasi untuk membuat menu item baru.
 */
class StoreMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:255'],
            'slug'           => ['nullable', 'string', 'max:255', 'unique:menu_items,slug'],
            'short_desc'     => ['nullable', 'string'],
            'full_desc'      => ['nullable', 'string'],
            'tagline'        => ['nullable', 'string'],
            'price'          => ['required', 'numeric', 'min:0'],
            'category'       => ['required', new Enum(MenuCategory::class)],
            'image'          => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'ingredients'    => ['nullable', 'array'],
            'ingredients.*'  => ['string'],
            'stock'          => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Nama menu wajib diisi.',
            'price.required'    => 'Harga wajib diisi.',
            'price.min'         => 'Harga tidak boleh negatif.',
            'category.required' => 'Kategori wajib dipilih.',
            'image.image'       => 'File harus berupa gambar.',
            'image.max'         => 'Ukuran gambar maksimal 5MB.',
        ];
    }
}
