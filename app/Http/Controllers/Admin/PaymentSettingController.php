<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePaymentSettingRequest;
use App\Models\PaymentSetting;
use App\Services\SecureFileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentSettingController extends Controller
{
    public function __construct(
        private readonly SecureFileUploadService $uploadService
    ) {}

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'setting' => PaymentSetting::current(),
        ]);
    }

    public function update(UpdatePaymentSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $setting = PaymentSetting::query()->first() ?? new PaymentSetting();

        $oldQris = $setting->qris_image_path;

        if ($request->boolean('remove_qris')) {
            $setting->qris_image_path = null;
            $this->uploadService->deleteIfExists($oldQris);
        }

        if ($request->hasFile('qris_image')) {
            $uploaded = $this->uploadService->store($request->file('qris_image'), 'qris', 'qris_image');
            $setting->qris_image_path = $uploaded['path'];
            $this->uploadService->deleteIfExists($oldQris);
        }

        $banks = collect($validated['bank_accounts'] ?? [])
            ->map(fn ($row) => [
                'bank' => trim((string) ($row['bank'] ?? '')),
                'account_number' => trim((string) ($row['account_number'] ?? '')),
                'account_name' => trim((string) ($row['account_name'] ?? '')),
            ])
            ->filter(fn ($row) => $row['bank'] !== '' && $row['account_number'] !== '')
            ->values()
            ->all();

        $setting->whatsapp_number = preg_replace('/[^0-9]/', '', $validated['whatsapp_number']);
        $setting->bank_accounts = $banks;
        $setting->other_instructions = $validated['other_instructions'] ?? null;
        $setting->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan pembayaran (WhatsApp, QRIS, dan rekening) berhasil diperbarui.');
    }
}
