<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isGuest = $this->user() === null;

        return [
            'payment_method' => ['required', 'string', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'buyer_name' => $isGuest
                ? ['required', 'string', 'min:2', 'max:120']
                : ['nullable', 'string', 'max:120'],
            'buyer_whatsapp' => $isGuest
                ? ['required', 'string', 'min:8', 'max:30', 'regex:/^[0-9+\-\s()]+$/']
                : ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'buyer_name.required' => 'Masukkan nama lengkap Anda agar Admin mudah memverifikasi pesanan.',
            'buyer_whatsapp.required' => 'Masukkan nomor WhatsApp aktif untuk konfirmasi pembayaran.',
            'buyer_whatsapp.regex' => 'Format nomor WhatsApp hanya boleh berisi angka, spasi, +, atau -.',
        ];
    }
}
