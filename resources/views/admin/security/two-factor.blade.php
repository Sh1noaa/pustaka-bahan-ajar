<x-layouts.site title="Keamanan 2FA - Admin">
    <section class="bg-warmcard/60 py-8 sm:py-14 flex-1">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-ink">
                Keamanan 2FA Authenticator (Admin)
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                Tambahkan lapisan verifikasi kode OTP 6 digit (Google Authenticator / Authy) agar akun Admin tetap terkunci meski kata sandi bocor.
            </p>

            <div class="mt-6">
                <x-admin-nav />
            </div>

            <div class="mt-6 bg-white border border-warmcard-border rounded-[24px] p-6 sm:p-8 shadow-soft">
                @if ($enabled)
                    <div class="flex items-start gap-4">
                        <span class="w-12 h-12 rounded-2xl bg-freshlime text-ink inline-flex items-center justify-center shrink-0">
                            <x-icon name="shield-lock" class="w-6 h-6" />
                        </span>
                        <div class="flex-1">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-extrabold">
                                2FA Aktif & Melindungi Panel Admin
                            </span>
                            <h2 class="mt-3 font-heading text-xl font-extrabold text-ink">
                                Verifikasi Dua Langkah Aktif
                            </h2>
                            <p class="mt-1 text-sm text-ink-muted">
                                Diaktifkan pada {{ $confirmedAt?->format('d M Y, H:i') }}. Setiap sesi login Admin wajib memasukkan kode 6 digit dari aplikasi Authenticator.
                            </p>

                            <form method="POST" action="{{ route('admin.security.2fa.disable') }}" class="mt-6 pt-6 border-t border-gray-100 space-y-4 max-w-md">
                                @csrf
                                @method('DELETE')
                                <p class="text-xs font-bold text-red-800">Nonaktifkan 2FA (Memerlukan Kata Sandi + Kode OTP)</p>
                                <div>
                                    <label for="current_password" class="block text-xs font-semibold text-ink">Kata Sandi Saat Ini</label>
                                    <input id="current_password" name="current_password" type="password" required class="mt-1 field-input">
                                </div>
                                <div>
                                    <label for="disable_code" class="block text-xs font-semibold text-ink">Kode OTP 6 Digit Saat Ini</label>
                                    <input id="disable_code" name="code" type="text" inputmode="numeric" maxlength="6" required placeholder="123456" class="mt-1 field-input tabular-nums tracking-widest">
                                </div>
                                <button type="submit" class="inline-flex items-center justify-center min-h-[42px] px-5 rounded-full border border-red-200 bg-red-50 text-red-800 text-xs font-bold hover:bg-red-100 transition-colors">
                                    Nonaktifkan 2FA
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-butter text-ink inline-flex items-center justify-center shrink-0">
                                <x-icon name="shield-lock" class="w-6 h-6" />
                            </span>
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-butter-soft text-[#926200] border border-butter text-xs font-extrabold">
                                    Disarankan untuk Produksi
                                </span>
                                <h2 class="mt-2 font-heading text-xl font-extrabold text-ink">Aktifkan 2FA Authenticator</h2>
                                <p class="mt-1 text-sm text-ink-muted">
                                    Buka aplikasi <strong>Google Authenticator</strong>, <strong>Authy</strong>, atau <strong>Microsoft Authenticator</strong> di HP Anda, pilih <em>Tambah akun -> Masukkan kunci penyiapan (Setup Key)</em>, lalu masukkan kode rahasia di bawah ini.
                                </p>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-warmcard-border bg-warmcard/60 p-5 space-y-3" x-data="{ copied: false }">
                            <div class="text-xs font-bold text-ink-muted">Kunci Rahasia (Setup Key / Base32)</div>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <code class="px-3.5 py-2 rounded-xl bg-white border border-gray-200 font-mono text-sm sm:text-base font-bold text-ink tracking-wider break-all">{{ $pendingSecret }}</code>
                                <button
                                    type="button"
                                    @click="navigator.clipboard.writeText(@js($pendingSecret)); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="btn-white !min-h-[40px] !px-4 !text-xs"
                                >
                                    <x-icon name="copy" class="w-3.5 h-3.5" />
                                    <span x-text="copied ? 'Kunci tersalin!' : 'Salin Kunci Rahasia'"></span>
                                </button>
                            </div>
                            <p class="text-[11px] text-ink-muted">Jenis kunci: <strong>Berdasarkan waktu (Time-based / TOTP, 30 detik, 6 digit)</strong>. Simpan cadangan kunci ini di tempat aman.</p>
                        </div>

                        <form method="POST" action="{{ route('admin.security.2fa.enable') }}" class="space-y-4 max-w-sm">
                            @csrf
                            <div>
                                <label for="code" class="block text-sm font-bold text-ink">Masukkan Kode OTP 6 Digit untuk Konfirmasi</label>
                                <input
                                    id="code"
                                    name="code"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="one-time-code"
                                    maxlength="6"
                                    required
                                    placeholder="000000"
                                    class="mt-1.5 field-input text-center text-lg font-extrabold tracking-[0.35em] tabular-nums"
                                >
                            </div>
                            <button type="submit" class="btn-dark w-full">
                                <x-icon name="check-circle" class="w-4 h-4 text-freshlime" />
                                <span>Verifikasi & Aktifkan 2FA</span>
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.site>
