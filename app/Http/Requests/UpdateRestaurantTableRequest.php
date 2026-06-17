<?php

namespace App\Http\Requests;

use App\Enums\TableStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

/**
 * UpdateRestaurantTableRequest - Validasi untuk update meja.
 */
class UpdateRestaurantTableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $tableId = $this->route('restaurant_table')?->id;

        return [
            'table_number' => ['sometimes', 'integer', 'min:1', "unique:restaurant_tables,table_number,{$tableId}"],
            'status'       => ['sometimes', new Enum(TableStatus::class)],
        ];
    }
}
