<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'whatsapp_number' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'qris_image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'mimetypes:image/png,image/jpeg,image/webp', 'max:4096'],
            'remove_qris' => ['nullable', 'boolean'],
            'bank_accounts' => ['nullable', 'array', 'max:10'],
            'bank_accounts.*.bank' => ['nullable', 'string', 'max:60'],
            'bank_accounts.*.account_number' => ['nullable', 'string', 'max:60'],
            'bank_accounts.*.account_name' => ['nullable', 'string', 'max:120'],
            'other_instructions' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
