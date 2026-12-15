<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ModuleSecret extends Model
{
    protected $primaryKey = 'module_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'module_id',
        'full_link_url',
        'full_storage_path',
        'full_original_extension',
        'delivery_notes',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'module_id', 'id');
    }

    public function hasFullFile(): bool
    {
        return filled($this->full_storage_path) && Storage::disk('local')->exists($this->full_storage_path);
    }

    public function hasSafeExternalLink(): bool
    {
        return filled($this->full_link_url)
            && parse_url($this->full_link_url, PHP_URL_SCHEME) === 'https';
    }
}
