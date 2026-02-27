<?php

namespace App\Http\Requests;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(['kasir', 'admin']) ?? false;
    }

    public function rules(): array
    {
        return [
            'method' => ['required', 'string', 'in:'.implode(',', Payment::METHODS)],
            'amount_paid' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'method.required' => 'Metode pembayaran wajib dipilih.',
            'method.in' => 'Metode pembayaran tidak valid.',
            'amount_paid.required' => 'Jumlah uang yang dibayarkan wajib diisi.',
            'amount_paid.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'amount_paid.min' => 'Jumlah pembayaran tidak boleh negatif.',
        ];
    }
}
