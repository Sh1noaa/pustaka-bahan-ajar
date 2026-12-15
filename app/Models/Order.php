<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory, HasUuids;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_REJECTED = 'rejected';

    public const PAYMENT_METHODS = [
        'qris' => 'QRIS',
        'bank_transfer' => 'Transfer Bank',
        'other' => 'Metode Lainnya',
    ];

    /**
     * amount, status, admin_note, verified_at, and guest_token are intentionally excluded
     * from $fillable to prevent mass-assignment tampering.
     */
    protected $fillable = [
        'order_code',
        'user_id',
        'buyer_name',
        'buyer_whatsapp',
        'module_id',
        'payment_method',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public static function generateOrderCode(): string
    {
        return 'MOD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
    }

    public static function generateGuestToken(): string
    {
        return Str::random(64);
    }

    public function buyerDisplayName(): string
    {
        return $this->buyer_name ?: ($this->user?->name ?? 'Pembeli Tamu');
    }

    public function isGuestOrder(): bool
    {
        return $this->user_id === null;
    }

    /**
     * Constant-time verification of the guest access token (via query param or encrypted session).
     *
     * @param  array<int, string>  $sessionTokens
     */
    public function hasValidGuestToken(?string $token, array $sessionTokens = []): bool
    {
        if (blank($this->guest_token)) {
            return false;
        }

        if (is_string($token) && $token !== '' && hash_equals($this->guest_token, $token)) {
            return true;
        }

        foreach ($sessionTokens as $candidate) {
            if (is_string($candidate) && $candidate !== '' && hash_equals($this->guest_token, $candidate)) {
                return true;
            }
        }

        return false;
    }

    public function accessUrl(): string
    {
        if ($this->isGuestOrder() && filled($this->guest_token)) {
            return route('orders.show', ['order' => $this, 'token' => $this->guest_token]);
        }

        return route('orders.show', $this);
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function formattedAmount(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function paymentMethodLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function markAsPaid(?string $adminNote = null): void
    {
        $this->status = self::STATUS_PAID;
        $this->admin_note = $adminNote;
        $this->verified_at = now();
        $this->save();
    }

    public function markAsRejected(?string $adminNote = null): void
    {
        $this->status = self::STATUS_REJECTED;
        $this->admin_note = $adminNote;
        $this->verified_at = null;
        $this->save();
    }

    public function whatsappConfirmationUrl(PaymentSetting $setting): string
    {
        $sanitizedNumber = preg_replace('/[^0-9]/', '', $setting->whatsapp_number) ?: '6281234567890';
        $moduleTitle = $this->module?->title ?? 'Bahan Ajar';
        $moduleFormat = $this->module?->formatLabel() ?? '-';
        $buyerContact = $this->buyer_whatsapp ?: ($this->user?->email ?? '-');
        $buyerName = $this->buyerDisplayName();

        $message = implode("\n", [
            'Halo Admin Pustaka Bahan Ajar, saya ingin mengonfirmasi pembayaran pesanan:',
            'Kode Pesanan: ' . $this->order_code,
            'Bahan Ajar: ' . $moduleTitle . ' (' . $moduleFormat . ')',
            'Nominal: ' . $this->formattedAmount(),
            'Metode: ' . $this->paymentMethodLabel(),
            'Nama / Kontak: ' . $buyerName . ' (' . $buyerContact . ')',
            'Bukti transfer saya lampirkan di bawah ini. Terima kasih.',
        ]);

        return 'https://wa.me/' . $sanitizedNumber . '?text=' . rawurlencode($message);
    }
}
