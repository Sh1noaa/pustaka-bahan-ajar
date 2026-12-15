<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Order;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssetStreamController extends Controller
{
    public function thumbnail(Request $request, Module $module): StreamedResponse
    {
        if (! $module->is_published && ! $request->user()?->isAdmin()) {
            abort(404);
        }

        if (! $module->hasThumbnailFile()) {
            abort(404);
        }

        return Storage::disk('local')->response($module->thumbnail_path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function preview(Request $request, Module $module): StreamedResponse
    {
        if (! $module->is_published && ! $request->user()?->isAdmin()) {
            abort(404);
        }

        if (! $module->hasPreviewFile()) {
            abort(404);
        }

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline; filename="preview-' . Str::slug($module->title) . '"',
            'Cache-Control' => 'private, max-age=1800',
        ];

        if (filled($module->preview_mime)) {
            $headers['Content-Type'] = $module->preview_mime;
        }

        return Storage::disk('local')->response($module->preview_path, null, $headers);
    }

    public function qris(): StreamedResponse
    {
        $setting = PaymentSetting::current();

        if (! $setting->hasQrisImage()) {
            abort(404);
        }

        return Storage::disk('local')->response($setting->qris_image_path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function downloadFull(Request $request, Module $module): StreamedResponse
    {
        // Double verification: signed URL middleware AND server-side paid order authorization (user or guest token).
        $authorized = $request->user() !== null && Gate::forUser($request->user())->allows('accessSecret', $module);

        if (! $authorized) {
            $orderId = $request->query('order');
            $token = $request->query('token');
            $sessionTokens = $request->session()->get('guest_order_tokens', []);
            $sessionTokens = is_array($sessionTokens) ? array_values(array_filter($sessionTokens, 'is_string')) : [];

            if (is_string($orderId) && $orderId !== '') {
                $paidGuestOrder = Order::query()
                    ->where('id', $orderId)
                    ->where('module_id', $module->id)
                    ->where('status', Order::STATUS_PAID)
                    ->first();

                if ($paidGuestOrder && $paidGuestOrder->hasValidGuestToken(is_string($token) ? $token : null, $sessionTokens)) {
                    $authorized = true;
                }
            }
        }

        if (! $authorized) {
            abort(403, 'Akses unduhan ditolak. Pastikan pesanan Anda sudah berstatus Lunas.');
        }

        $secret = $module->secret;

        if (! $secret || ! $secret->hasFullFile()) {
            abort(404, 'File modul penuh belum tersedia di server.');
        }

        $ext = $secret->full_original_extension ?: pathinfo($secret->full_storage_path, PATHINFO_EXTENSION) ?: 'bin';
        $downloadName = Str::slug($module->title) . '-full.' . $ext;

        return Storage::disk('local')->download($secret->full_storage_path, $downloadName, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
