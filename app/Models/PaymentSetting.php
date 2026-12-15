<?php

namespace App\Models;

use App\Services\SecureFileUploadService;
use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $fillable = [
        'whatsapp_number',
        'qris_image_path',
        'bank_accounts',
        'other_instructions',
    ];

    protected function casts(): array
    {
        return [
            'bank_accounts' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'whatsapp_number' => '6281234567890',
            'bank_accounts' => [],
            'other_instructions' => 'Silakan hubungi admin melalui tombol Konfirmasi WhatsApp setelah menyelesaikan pembayaran.',
        ]);
    }

    public function hasQrisImage(): bool
    {
        return SecureFileUploadService::exists($this->qris_image_path);
    }
}
