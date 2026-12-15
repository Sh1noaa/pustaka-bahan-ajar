<?php

namespace App\Models;

use App\Services\SecureFileUploadService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        return SecureFileUploadService::exists($this->full_storage_path);
    }

    public function hasSafeExternalLink(): bool
    {
        return filled($this->full_link_url)
            && parse_url($this->full_link_url, PHP_URL_SCHEME) === 'https';
    }
}
