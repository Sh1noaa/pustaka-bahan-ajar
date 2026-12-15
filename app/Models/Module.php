<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Module extends Model
{
    use HasFactory, HasUuids;

    public const FORMATS = ['pdf', 'pptx', 'video', 'audio'];

    protected $fillable = [
        'slug',
        'title',
        'subject',
        'description',
        'format',
        'price',
        'preview_pages_info',
        'thumbnail_path',
        'preview_path',
        'preview_mime',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function secret(): HasOne
    {
        return $this->hasOne(ModuleSecret::class, 'module_id', 'id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function formatLabel(): string
    {
        return match ($this->format) {
            'pdf' => 'PDF',
            'pptx' => 'PPTX',
            'video' => 'Video',
            'audio' => 'Audio',
            default => strtoupper($this->format),
        };
    }

    public function hasPreviewFile(): bool
    {
        return filled($this->preview_path) && Storage::disk('local')->exists($this->preview_path);
    }

    public function hasThumbnailFile(): bool
    {
        return filled($this->thumbnail_path) && Storage::disk('local')->exists($this->thumbnail_path);
    }
}
