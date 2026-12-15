<x-layouts.site title="Pengaturan Pembayaran - Admin">
    @php
        $initialBanks = old('bank_accounts', $setting->bank_accounts ?: [
            ['bank' => '', 'account_number' => '', 'account_name' => ''],
        ]);
    @endphp

    <section class="bg-warmcard/60 py-8 sm:py-14 flex-1">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-ink">
                Pengaturan QRIS, Rekening & WhatsApp
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                Data ini ditampilkan pada halaman pembayaran pengguna saat menyelesaikan pesanan modul.
            </p>

            <div class="mt-6">
                <x-admin-nav />
            </div>

            <form
                method="POST"
                action="{{ route('admin.settings.update') }}"
                enctype="multipart/form-data"
                x-data="{
                    banks: @js(array_values($initialBanks)),
                    submitting: false,
                    addBank() { this.banks.push({ bank: '', account_number: '', account_name: '' }); },
                    removeBank(i) { this.banks.splice(i, 1); }
                }"
                @submit="submitting = true"
                class="mt-6 space-y-6"
            >
                @csrf
                @method('PUT')

                <div class="bg-white border border-warmcard-border rounded-[24px] p-6 shadow-soft space-y-5">
                    <div>
                        <label for="whatsapp_number" class="block text-sm font-semibold text-ink">Nomor WhatsApp Admin (Format Internasional, misal 6281234567890)</label>
                        <input id="whatsapp_number" name="whatsapp_number" type="text" required value="{{ old('whatsapp_number', $setting->whatsapp_number) }}" class="mt-1.5 field-input tabular-nums" placeholder="6281234567890">
                        <p class="mt-1 text-xs text-ink-muted">Tombol Konfirmasi via WhatsApp pada halaman pesanan pengguna akan langsung mengarah ke nomor ini.</p>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <label for="qris_image" class="block text-sm font-semibold text-ink">Gambar QRIS (PNG/JPG/WEBP, maks 4MB)</label>
                        <input id="qris_image" name="qris_image" type="file" accept=".png,.jpg,.jpeg,.webp" class="mt-1.5 block w-full text-sm text-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border file:border-gray-200 file:bg-warmcard file:text-xs file:font-semibold file:text-ink hover:file:bg-periwinkle-soft">

                        @if ($setting->hasQrisImage())
                            <div class="mt-4 flex flex-col sm:flex-row sm:items-center gap-4">
                                <img src="{{ route('assets.qris') }}" alt="QRIS aktif saat ini" width="140" height="140" class="w-36 h-36 object-contain rounded-xl border border-gray-200 bg-white p-2">
                                <label for="remove_qris" class="inline-flex items-center gap-2 text-xs font-bold text-red-800">
                                    <input id="remove_qris" type="checkbox" name="remove_qris" value="1" class="rounded border-gray-300 text-red-700">
                                    <span>Hapus gambar QRIS saat ini</span>
                                </label>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-gray-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <h2 class="font-heading text-sm font-extrabold text-ink">Daftar Rekening Transfer Bank</h2>
                            <button type="button" @click="addBank()" class="btn-white !min-h-[38px] !px-3.5 !text-xs">
                                <x-icon name="plus" class="w-3.5 h-3.5" />
                                <span>Tambah Rekening</span>
                            </button>
                        </div>

                        <template x-for="(row, idx) in banks" :key="idx">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3.5 rounded-2xl bg-warmcard/70 border border-warmcard-border items-end">
                                <div class="sm:col-span-3">
                                    <label :for="'bank-' + idx" class="block text-xs font-semibold text-ink">Nama Bank</label>
                                    <input :id="'bank-' + idx" type="text" :name="`bank_accounts[${idx}][bank]`" x-model="row.bank" placeholder="BCA / BRI" class="mt-1 field-input !min-h-[40px]">
                                </div>
                                <div class="sm:col-span-4">
                                    <label :for="'acc-' + idx" class="block text-xs font-semibold text-ink">Nomor Rekening</label>
                                    <input :id="'acc-' + idx" type="text" :name="`bank_accounts[${idx}][account_number]`" x-model="row.account_number" placeholder="1234567890" class="mt-1 field-input !min-h-[40px] tabular-nums">
                                </div>
                                <div class="sm:col-span-4">
                                    <label :for="'name-' + idx" class="block text-xs font-semibold text-ink">Atas Nama</label>
                                    <input :id="'name-' + idx" type="text" :name="`bank_accounts[${idx}][account_name]`" x-model="row.account_name" placeholder="Nama pemilik rekening" class="mt-1 field-input !min-h-[40px]">
                                </div>
                                <div class="sm:col-span-1 flex justify-end">
                                    <button type="button" @click="removeBank(idx)" aria-label="Hapus rekening" class="w-10 h-10 rounded-xl border border-red-200 bg-white text-red-700 hover:bg-red-50 inline-flex items-center justify-center">
                                        <x-icon name="trash" class="w-4 h-4" />
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <label for="other_instructions" class="block text-sm font-semibold text-ink">Instruksi Tambahan Pembayaran</label>
                        <textarea id="other_instructions" name="other_instructions" rows="3" class="mt-1.5 field-input">{{ old('other_instructions', $setting->other_instructions) }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" :disabled="submitting" class="btn-dark">
                        <span x-show="!submitting" class="inline-flex items-center gap-2">
                            <x-icon name="check-circle" class="w-4 h-4 text-freshlime" />
                            <span>Simpan Pengaturan</span>
                        </span>
                        <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                            <x-icon name="spinner" class="w-4 h-4" />
                            <span>Menyimpan...</span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.site>
