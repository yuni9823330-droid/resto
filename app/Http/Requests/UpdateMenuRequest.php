<?php

namespace App\Http\Requests;

use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:'.implode(',', [
                Menu::STATUS_ACTIVE,
                Menu::STATUS_OUT_OF_STOCK,
                Menu::STATUS_INACTIVE,
            ])],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama Menu',
            'price' => 'Harga',
            'stock' => 'Stok',
            'status' => 'Status',
        ];
    }
}
