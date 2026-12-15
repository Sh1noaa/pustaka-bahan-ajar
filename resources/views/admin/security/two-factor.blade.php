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

            {{-- SOC / SIEM & SOAR ADAPTIVE IPS PANEL --}}
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white border border-warmcard-border rounded-[22px] p-5 shadow-soft">
                    <div class="text-xs font-semibold text-ink-muted">Alarm Keamanan (24 Jam)</div>
                    <div class="mt-2 font-heading text-2xl font-extrabold text-ink tabular-nums">{{ $alertsLast24h }}</div>
                    <div class="mt-1 text-xs text-ink-muted">Tercatat otomatis oleh SIEM</div>
                </div>

                <div class="bg-white border border-warmcard-border rounded-[22px] p-5 shadow-soft">
                    <div class="text-xs font-semibold text-ink-muted">IP Diisolasi Otomatis (IPS)</div>
                    <div class="mt-2 font-heading text-2xl font-extrabold text-ink tabular-nums">{{ $blockedIps->count() }}</div>
                    <div class="mt-1 text-xs text-ink-muted">Auto-ban 60 menit setelah 5 probe</div>
                </div>

                <div class="bg-white border border-warmcard-border rounded-[22px] p-5 shadow-soft flex flex-col justify-between gap-3">
                    <div>
                        <div class="text-xs font-semibold text-ink-muted">Kontrol Identitas & Sesi</div>
                        <div class="mt-1 text-xs text-ink-muted">Keluarkan paksa seluruh perangkat lain yang login ke akun Admin ini.</div>
                    </div>
                    <form method="POST" action="{{ route('admin.security.revoke-sessions') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center gap-1.5 min-h-[38px] px-4 rounded-full border border-red-200 bg-red-50 text-red-800 text-xs font-bold hover:bg-red-100 transition-colors w-full">
                            <x-icon name="shield-lock" class="w-3.5 h-3.5" />
                            <span>Cabut Semua Sesi Lain</span>
                        </button>
                    </form>
                </div>
            </div>

            @if ($blockedIps->isNotEmpty())
                <div class="mt-6 bg-white border border-red-200 rounded-[24px] p-6 shadow-soft">
                    <h2 class="font-heading text-base font-extrabold text-ink">IP Terblokir Aktif (Adaptive IPS / SOAR)</h2>
                    <div class="mt-4 space-y-2.5">
                        @foreach ($blockedIps as $blocked)
                            <div class="rounded-2xl bg-red-50/70 border border-red-100 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                                <div class="text-xs">
                                    <span class="font-mono font-bold text-red-900">{{ $blocked->ip }}</span>
                                    <span class="ml-2 text-red-800">{{ $blocked->reason }}</span>
                                    <span class="block text-[11px] text-red-700/80 mt-0.5">Hingga: {{ $blocked->blocked_until?->format('d M Y, H:i') }}</span>
                                </div>
                                <form method="POST" action="{{ route('admin.security.unblock-ip') }}">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="ip" value="{{ $blocked->ip }}">
                                    <button type="submit" class="btn-white !min-h-[34px] !px-3.5 !text-xs">Cabut Blokir</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-6 bg-white border border-warmcard-border rounded-[24px] shadow-soft overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-heading text-base font-extrabold text-ink">Ringkasan Log Insiden Keamanan (SIEM)</h2>
                    <span class="text-xs text-ink-muted">15 peristiwa terbaru</span>
                </div>

                @if ($recentEvents->isEmpty())
                    <div class="p-8 text-center text-sm text-ink-muted">
                        Belum ada insiden mencurigakan tercatat. Sistem dalam kondisi aman.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead class="bg-warmcard/70 text-xs text-ink-muted border-b border-gray-100">
                                <tr>
                                    <th class="px-5 py-3 font-bold">Waktu</th>
                                    <th class="px-5 py-3 font-bold">Tingkat</th>
                                    <th class="px-5 py-3 font-bold">Jenis Insiden</th>
                                    <th class="px-5 py-3 font-bold">IP</th>
                                    <th class="px-5 py-3 font-bold">Path</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($recentEvents as $ev)
                                    <tr>
                                        <td class="px-5 py-3 whitespace-nowrap tabular-nums text-ink-muted">{{ $ev->created_at?->format('d M H:i:s') }}</td>
                                        <td class="px-5 py-3 whitespace-nowrap">
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ in_array($ev->severity, ['high', 'critical'], true) ? 'bg-red-50 text-red-800 border border-red-200' : 'bg-periwinkle-soft text-periwinkle-dark' }}">
                                                {{ strtoupper($ev->severity) }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3 font-mono text-xs text-ink">{{ $ev->type }}</td>
                                        <td class="px-5 py-3 font-mono text-xs text-ink-muted">{{ $ev->ip ?? '-' }}</td>
                                        <td class="px-5 py-3 text-xs text-ink-muted max-w-[200px] truncate">{{ $ev->path ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.site>
