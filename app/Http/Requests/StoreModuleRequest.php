<?php

namespace App\Http\Requests;

use App\Models\Module;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'subject' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'format' => ['required', 'string', Rule::in(Module::FORMATS)],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'preview_pages_info' => ['nullable', 'string', 'max:100'],
            'is_published' => ['nullable', 'boolean'],
            'thumbnail' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'mimetypes:image/png,image/jpeg,image/webp', 'max:4096'],
            'preview_file' => [
                'nullable',
                'file',
                'mimes:pdf,png,jpg,jpeg,webp,mp4,mp3',
                'mimetypes:application/pdf,image/png,image/jpeg,image/webp,video/mp4,audio/mpeg',
                'max:25600',
            ],
            'preview_file_2' => [
                'nullable',
                'file',
                'mimes:pdf,png,jpg,jpeg,webp,mp4,mp3',
                'mimetypes:application/pdf,image/png,image/jpeg,image/webp,video/mp4,audio/mpeg',
                'max:25600',
            ],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'remove_preview_file' => ['nullable', 'boolean'],
            'remove_preview_file_2' => ['nullable', 'boolean'],
            'remove_full_file' => ['nullable', 'boolean'],
            'full_file' => [
                'nullable',
                'file',
                'mimes:pdf,pptx,mp4,mp3,zip',
                'max:102400',
            ],
            'full_link_url' => [
                'nullable',
                'string',
                'max:2000',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! filled($value)) {
                        return;
                    }
                    $url = (string) $value;
                    if (! filter_var($url, FILTER_VALIDATE_URL) || parse_url($url, PHP_URL_SCHEME) !== 'https') {
                        $fail('Tautan modul penuh wajib menggunakan protokol https:// yang valid.');
                    }
                },
            ],
            'delivery_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
