<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SecureFileUploadService
{
    private const BLOCKED_EXTENSIONS = [
        'php', 'phtml', 'php3', 'php4', 'php5', 'phar',
        'svg', 'svgz', 'html', 'htm', 'xhtml',
        'js', 'mjs', 'cjs', 'xml', 'exe', 'bat', 'cmd', 'sh', 'ps1',
    ];

    /**
     * @var array<string, array{extensions: list<string>, mimes: list<string>, directory: string}>
     */
    private const PRESETS = [
        'image' => [
            'extensions' => ['png', 'jpg', 'jpeg', 'webp'],
            'mimes' => ['image/png', 'image/jpeg', 'image/webp'],
            'directory' => 'module-thumbnails',
        ],
        'qris' => [
            'extensions' => ['png', 'jpg', 'jpeg', 'webp'],
            'mimes' => ['image/png', 'image/jpeg', 'image/webp'],
            'directory' => 'qris',
        ],
        'preview' => [
            'extensions' => ['pdf', 'png', 'jpg', 'jpeg', 'webp', 'mp4', 'mp3'],
            'mimes' => [
                'application/pdf',
                'image/png',
                'image/jpeg',
                'image/webp',
                'video/mp4',
                'audio/mpeg',
            ],
            'directory' => 'module-previews',
        ],
        'full' => [
            'extensions' => ['pdf', 'pptx', 'mp4', 'mp3', 'zip'],
            'mimes' => [
                'application/pdf',
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'video/mp4',
                'audio/mpeg',
                'application/zip',
            ],
            'directory' => 'module-full',
        ],
    ];

    /**
     * Validate extension + magic bytes via finfo and store outside public/ with UUID filename.
     *
     * @return array{path: string, mime: string, extension: string}
     */
    public function store(UploadedFile $file, string $presetKey, string $fieldName): array
    {
        $preset = self::PRESETS[$presetKey] ?? null;

        if (! $preset) {
            throw ValidationException::withMessages([
                $fieldName => 'Konfigurasi upload tidak valid.',
            ]);
        }

        $clientExt = strtolower($file->getClientOriginalExtension());
        if ($clientExt === '' || in_array($clientExt, self::BLOCKED_EXTENSIONS, true)) {
            throw ValidationException::withMessages([
                $fieldName => 'Jenis file ditolak demi keamanan (ekstensi tidak diizinkan).',
            ]);
        }

        if (! in_array($clientExt, $preset['extensions'], true)) {
            throw ValidationException::withMessages([
                $fieldName => 'Format file tidak sesuai. Ekstensi yang diizinkan: ' . implode(', ', $preset['extensions']) . '.',
            ]);
        }

        $realPath = $file->getRealPath();
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $realPath ? (string) $finfo->file($realPath) : '';

        // PPTX files are ZIP archives at magic-byte level on some PHP finfo databases.
        $allowedMimes = $preset['mimes'];
        if ($presetKey === 'full' && $clientExt === 'pptx') {
            $allowedMimes[] = 'application/zip';
        }

        if (! in_array($detectedMime, $allowedMimes, true)) {
            throw ValidationException::withMessages([
                $fieldName => 'Isi file tidak cocok dengan tipe yang diizinkan (terdeteksi: ' . ($detectedMime ?: 'tidak dikenal') . ').',
            ]);
        }

        $safeFileName = Str::uuid()->toString() . '.' . $clientExt;
        $storedPath = $file->storeAs($preset['directory'], $safeFileName, 'local');

        if (! $storedPath) {
            throw ValidationException::withMessages([
                $fieldName => 'Gagal menyimpan file di penyimpanan privat.',
            ]);
        }

        return [
            'path' => $storedPath,
            'mime' => $detectedMime,
            'extension' => $clientExt,
        ];
    }

    public function deleteIfExists(?string $path): void
    {
        if (filled($path) && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }
}
