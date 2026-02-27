<?php

namespace App\Http\Requests;

use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole(['pelayan', 'admin']);
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', Rule::exists('menus', 'id')->where('status', Menu::STATUS_ACTIVE)],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Pesanan harus memiliki minimal 1 item.',
            'items.*.menu_id.exists' => 'Salah satu menu tidak tersedia atau sudah tidak aktif.',
            'items.*.quantity.min' => 'Jumlah item harus minimal 1.',
        ];
    }
}
