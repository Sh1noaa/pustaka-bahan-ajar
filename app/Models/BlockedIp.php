<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockedIp extends Model
{
    protected $primaryKey = 'ip';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ip',
        'reason',
        'strike_count',
        'blocked_until',
    ];

    protected function casts(): array
    {
        return [
            'strike_count' => 'integer',
            'blocked_until' => 'datetime',
        ];
    }

    public function isActive(): bool
    {
        return $this->blocked_until !== null && $this->blocked_until->isFuture();
    }
}
