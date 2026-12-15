<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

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
        return filled($this->qris_image_path) && Storage::disk('local')->exists($this->qris_image_path);
    }
}
