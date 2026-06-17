<?php

namespace App\Http\Requests;

use App\Enums\MenuCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

/**
 * UpdateMenuItemRequest - Validasi untuk update menu item.
 */
class UpdateMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $menuItemId = $this->route('menu_item')?->id;

        return [
            'name'           => ['sometimes', 'string', 'max:255'],
            'slug'           => ['nullable', 'string', 'max:255', "unique:menu_items,slug,{$menuItemId}"],
            'short_desc'     => ['nullable', 'string'],
            'full_desc'      => ['nullable', 'string'],
            'tagline'        => ['nullable', 'string'],
            'price'          => ['sometimes', 'numeric', 'min:0'],
            'category'       => ['sometimes', new Enum(MenuCategory::class)],
            'image'          => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'ingredients'    => ['nullable', 'array'],
            'ingredients.*'  => ['string'],
            'stock'          => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'price.min'  => 'Harga tidak boleh negatif.',
            'image.image' => 'File harus berupa gambar.',
            'image.max'   => 'Ukuran gambar maksimal 5MB.',
        ];
    }
}
