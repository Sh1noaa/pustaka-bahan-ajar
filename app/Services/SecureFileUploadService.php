<?php

namespace App\Services;

use App\Models\StoredFile;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
            'extensions' => ['pdf', 'pptx', 'png', 'jpg', 'jpeg', 'webp', 'mp4', 'mp3'],
            'mimes' => [
                'application/pdf',
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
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

    public static function useDatabaseStorage(): bool
    {
        return (bool) (isset($_ENV['VERCEL']) || getenv('VERCEL'));
    }

    /**
     * Validate extension + magic bytes via finfo and store outside public/ with UUID filename.
     * On Vercel serverless, persists file contents into Postgres `stored_files` so uploads never vanish.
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
            Log::warning('security.upload_blocked_extension', [
                'field' => $fieldName,
                'extension' => $clientExt,
                'ip' => request()?->ip(),
            ]);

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
        if (in_array($presetKey, ['full', 'preview'], true) && $clientExt === 'pptx') {
            $allowedMimes[] = 'application/zip';
        }

        if (! in_array($detectedMime, $allowedMimes, true)) {
            Log::warning('security.upload_mime_mismatch', [
                'field' => $fieldName,
                'extension' => $clientExt,
                'detected_mime' => $detectedMime,
                'ip' => request()?->ip(),
            ]);

            throw ValidationException::withMessages([
                $fieldName => 'Isi file tidak cocok dengan tipe yang diizinkan (terdeteksi: ' . ($detectedMime ?: 'tidak dikenal') . ').',
            ]);
        }

        $safeFileName = Str::uuid()->toString() . '.' . $clientExt;
        $storedPath = $preset['directory'] . '/' . $safeFileName;

        if (self::useDatabaseStorage()) {
            $rawBytes = $realPath ? @file_get_contents($realPath) : false;
            if ($rawBytes === false) {
                throw ValidationException::withMessages([
                    $fieldName => 'Gagal membaca berkas unggahan.',
                ]);
            }

            StoredFile::query()->updateOrCreate(
                ['path' => $storedPath],
                [
                    'mime' => $detectedMime,
                    'size' => strlen($rawBytes),
                    'content_base64' => base64_encode($rawBytes),
                ]
            );
        } else {
            $saved = $file->storeAs($preset['directory'], $safeFileName, 'local');
            if (! $saved) {
                throw ValidationException::withMessages([
                    $fieldName => 'Gagal menyimpan file di penyimpanan privat.',
                ]);
            }
            $storedPath = $saved;
        }

        return [
            'path' => $storedPath,
            'mime' => $detectedMime,
            'extension' => $clientExt,
        ];
    }

    public static function exists(?string $path): bool
    {
        if (! filled($path)) {
            return false;
        }

        if (Storage::disk('local')->exists($path)) {
            return true;
        }

        return StoredFile::query()->where('path', $path)->exists();
    }

    public function deleteIfExists(?string $path): void
    {
        if (! filled($path)) {
            return;
        }

        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }

        StoredFile::query()->where('path', $path)->delete();
    }

    /**
     * Stream an inline or downloadable response from local disk or persistent DB storage.
     *
     * @param  array<string, string>  $headers
     */
    public static function streamResponse(string $path, array $headers = [], ?string $downloadName = null): Response|StreamedResponse
    {
        if (Storage::disk('local')->exists($path)) {
            return $downloadName !== null
                ? Storage::disk('local')->download($path, $downloadName, $headers)
                : Storage::disk('local')->response($path, null, $headers);
        }

        $record = StoredFile::query()->find($path);
        if (! $record) {
            abort(404);
        }

        $binary = base64_decode($record->content_base64, true);
        if ($binary === false) {
            abort(404);
        }

        if (! isset($headers['Content-Type']) && filled($record->mime)) {
            $headers['Content-Type'] = $record->mime;
        }

        if ($downloadName !== null) {
            $headers['Content-Disposition'] = 'attachment; filename="' . str_replace('"', '', $downloadName) . '"';
        }

        $headers['Content-Length'] = (string) strlen($binary);

        return response($binary, 200, $headers);
    }
}
