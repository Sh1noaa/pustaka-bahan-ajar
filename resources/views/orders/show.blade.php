<x-layouts.site :title="'Pembayaran ' . $order->order_code">
    <section
        class="bg-warmcard/60 py-8 sm:py-14 flex-1"
        x-data="orderLiveDownload({
            orderCode: @js($order->order_code),
            initialStatus: @js($order->status),
            verifiedAt: @js($order->verified_at?->format('d M Y, H:i')),
            adminNote: @js($order->admin_note),
            signedDownloadUrl: @js($signedDownloadUrl),
            fullLinkUrl: @js($secret?->hasSafeExternalLink() ? $secret->full_link_url : null),
            deliveryNotes: @js($secret?->delivery_notes),
            statusEndpoint: @js($statusEndpoint),
        })"
    >
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ auth()->check() ? route('orders.my-modules') : route('catalog.index') }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-ink-muted hover:text-ink transition-colors">
                    <x-icon name="chevron-left" class="w-4 h-4" />
                    <span>{{ auth()->check() ? 'Kembali ke Modul Saya' : 'Kembali ke Katalog' }}</span>
                </a>

                @if ($order->isGuestOrder())
                    <button
                        type="button"
                        x-data="{ copiedLink: false }"
                        @click="navigator.clipboard.writeText(window.location.href); copiedLink = true; setTimeout(() => copiedLink = false, 2200)"
                        class="btn-white !min-h-[38px] !px-4 !text-xs"
                    >
                        <x-icon name="copy" class="w-3.5 h-3.5" />
                        <span x-text="copiedLink ? 'Link pesanan tersalin!' : 'Salin Link Pesanan Ini'"></span>
                    </button>
                @endif
            </div>

            <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-ink">
                        Instruksi Pembayaran
                    </h1>
                    <p class="mt-1 text-sm text-ink-muted">
                        Kode Pesanan: <span class="font-bold text-ink tabular-nums">{{ $order->order_code }}</span>
                    </p>
                </div>

                <div>
                    <span x-show="status === 'paid'" x-cloak class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-freshlime text-ink text-xs font-bold">
                        <x-icon name="check-circle" class="w-4 h-4" />
                        <span>Pembayaran Lunas</span>
                    </span>
                    <span x-show="status === 'rejected'" x-cloak class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-50 text-red-900 text-xs font-bold border border-red-200">
                        <x-icon name="x-circle" class="w-4 h-4 text-red-700" />
                        <span>Pesanan Ditolak</span>
                    </span>
                    <span x-show="status === 'pending'" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-butter-soft text-[#926200] text-xs font-bold border border-butter">
                        <x-icon name="clock" class="w-4 h-4" />
                        <span>Menunggu Verifikasi Admin</span>
                    </span>
                </div>
            </div>

            {{-- LIVE UNLOCKED BANNER + AUTO-DOWNLOAD --}}
            <div
                x-show="status === 'paid'"
                x-cloak
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="mt-6 rounded-[24px] bg-periwinkle text-white p-6 sm:p-8 shadow-soft"
            >
                <div class="flex items-start gap-4">
                    <span class="w-12 h-12 rounded-2xl bg-freshlime text-ink inline-flex items-center justify-center shrink-0">
                        <x-icon name="check-circle" class="w-6 h-6" />
                    </span>
                    <div class="flex-1">
                        <h2 class="font-heading text-xl font-extrabold text-white">Pembayaran Terverifikasi, Akses Modul Terbuka!</h2>
                        <p class="mt-1.5 text-sm text-white/85">
                            <span x-show="autoDownloaded" class="font-semibold text-butter">Berkas modul sedang diunduh otomatis ke perangkat Anda. </span>
                            <span x-show="verifiedAt">Diverifikasi pada <span x-text="verifiedAt"></span>.</span>
                            Gunakan tombol di bawah jika ingin mengunduh ulang atau membuka tautan lengkap.
                        </p>

                        <template x-if="adminNote">
                            <div class="mt-3 rounded-xl bg-white/15 px-4 py-3 text-sm text-white">
                                <span class="font-bold text-butter">Catatan Admin:</span> <span x-text="adminNote"></span>
                            </div>
                        </template>

                        <template x-if="deliveryNotes">
                            <p class="mt-3 text-sm text-white/90 whitespace-pre-line" x-text="deliveryNotes"></p>
                        </template>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <a
                                x-show="signedDownloadUrl"
                                @if (! $signedDownloadUrl) x-cloak @endif
                                href="{{ $signedDownloadUrl ?: '#' }}"
                                :href="signedDownloadUrl || '#'"
                                class="btn-dark"
                            >
                                <x-icon name="download" class="w-4 h-4" />
                                <span x-text="autoDownloaded ? 'Unduh Ulang File Penuh' : 'Unduh File Penuh (5 Menit)'">Unduh File Penuh (5 Menit)</span>
                            </a>

                            <a
                                x-show="fullLinkUrl"
                                @if (! ($order->isPaid() && $secret?->hasSafeExternalLink())) x-cloak @endif
                                href="{{ $order->isPaid() && $secret?->hasSafeExternalLink() ? $secret->full_link_url : '#' }}"
                                :href="fullLinkUrl || '#'"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-butter"
                            >
                                <x-icon name="external-link" class="w-4 h-4" />
                                <span>Buka Tautan Penuh</span>
                            </a>

                            <p x-show="!signedDownloadUrl && !fullLinkUrl" x-cloak class="text-sm text-white/85">
                                Tautan penuh dikirim langsung oleh Admin melalui percakapan WhatsApp Anda.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="status === 'rejected' && adminNote" x-cloak class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-900">
                <span class="font-bold">Catatan Admin:</span> <span x-text="adminNote"></span>
            </div>

            {{-- LIVE AUTO-CHECK INDICATOR WHILE PENDING --}}
            <div x-show="status === 'pending'" class="mt-5 rounded-2xl bg-white border border-periwinkle/25 px-4 py-3 flex items-center gap-3 text-xs sm:text-sm text-ink-muted shadow-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-periwinkle animate-pulse shrink-0" aria-hidden="true"></span>
                <span>Biarkan halaman ini terbuka setelah konfirmasi WhatsApp. Begitu Admin menandai <strong>Lunas</strong>, file modul akan <strong>otomatis terunduh</strong>.</span>
            </div>

            <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-7 space-y-6">
                    <div class="bg-white border border-warmcard-border rounded-[24px] p-6 shadow-soft">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-periwinkle-soft text-periwinkle-dark inline-flex items-center justify-center">
                                <x-icon name="qris" class="w-5 h-5" />
                            </span>
                            <div>
                                <h2 class="font-heading text-base font-extrabold text-ink">Pembayaran QRIS</h2>
                                <p class="text-xs text-ink-muted">Pindai kode QRIS berikut menggunakan aplikasi pembayaran Anda.</p>
                            </div>
                        </div>

                        <div class="mt-5" x-data="{ qrisLoaded: false }">
                            @if ($paymentSetting->hasQrisImage())
                                <div class="relative w-full max-w-[280px] aspect-square mx-auto rounded-2xl border border-gray-200 bg-warmcard/50 overflow-hidden flex items-center justify-center">
                                    <div x-show="!qrisLoaded" class="skeleton-box absolute inset-0" role="status" aria-label="Memuat kode QRIS"></div>
                                    <img
                                        src="{{ route('assets.qris') }}"
                                        alt="Kode QRIS Pembayaran Modul Ajar"
                                        width="280"
                                        height="280"
                                        @load="qrisLoaded = true"
                                        class="w-full h-full object-contain p-3 bg-white"
                                    >
                                </div>
                            @else
                                <div class="rounded-2xl border border-dashed border-gray-300 bg-warmcard/55 p-6 text-center">
                                    <x-icon name="qris" class="w-8 h-8 mx-auto text-periwinkle-dark" />
                                    <p class="mt-2 text-sm font-bold text-ink">Gambar QRIS belum diunggah Admin</p>
                                    <p class="mt-1 text-xs text-ink-muted">Gunakan rekening transfer bank di bawah atau hubungi Admin melalui tombol WhatsApp.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white border border-warmcard-border rounded-[24px] p-6 shadow-soft">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-butter text-ink inline-flex items-center justify-center">
                                <x-icon name="bank" class="w-5 h-5" />
                            </span>
                            <div>
                                <h2 class="font-heading text-base font-extrabold text-ink">Transfer Bank</h2>
                                <p class="text-xs text-ink-muted">Pilih salah satu rekening aktif berikut dan simpan bukti transfer.</p>
                            </div>
                        </div>

                        @php
                            $accounts = is_array($paymentSetting->bank_accounts) ? $paymentSetting->bank_accounts : [];
                        @endphp

                        @if (count($accounts) > 0)
                            <div class="mt-5 space-y-3" x-data="{ copiedIdx: null }">
                                @foreach ($accounts as $idx => $bank)
                                    <div class="rounded-2xl border border-warmcard-border bg-warmcard/60 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div>
                                            <div class="text-xs font-bold text-periwinkle-dark">{{ $bank['bank'] ?? '-' }}</div>
                                            <div class="mt-0.5 font-heading text-lg font-extrabold text-ink tabular-nums">{{ $bank['account_number'] ?? '-' }}</div>
                                            <div class="text-xs text-ink-muted">a.n. {{ $bank['account_name'] ?? '-' }}</div>
                                        </div>
                                        <button
                                            type="button"
                                            @click="navigator.clipboard.writeText(@js($bank['account_number'] ?? '')); copiedIdx = {{ $idx }}; setTimeout(() => { if (copiedIdx === {{ $idx }}) copiedIdx = null; }, 2000);"
                                            class="btn-white !min-h-[40px] !px-4 !text-xs self-start sm:self-center"
                                        >
                                            <span x-show="copiedIdx !== {{ $idx }}" class="inline-flex items-center gap-1.5">
                                                <x-icon name="copy" class="w-3.5 h-3.5" />
                                                <span>Salin Nomor</span>
                                            </span>
                                            <span x-show="copiedIdx === {{ $idx }}" x-cloak class="inline-flex items-center gap-1.5 text-[#15803D]">
                                                <x-icon name="check-circle" class="w-3.5 h-3.5" />
                                                <span>Tersalin</span>
                                            </span>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="mt-4 text-sm text-ink-muted">Belum ada rekening bank yang dikonfigurasi Admin.</p>
                        @endif

                        @if ($paymentSetting->other_instructions)
                            <div class="mt-5 pt-4 border-t border-gray-100 text-xs sm:text-sm text-ink-muted leading-relaxed whitespace-pre-line">{{ $paymentSetting->other_instructions }}</div>
                        @endif
                    </div>
                </div>

                <aside class="lg:col-span-5 space-y-6">
                    <div class="bg-white border border-warmcard-border rounded-[24px] p-6 shadow-soft">
                        <h2 class="font-heading text-base font-extrabold text-ink">Ringkasan Pesanan</h2>

                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="text-ink-muted">Pembeli</dt>
                                <dd class="font-semibold text-ink text-right">{{ $order->buyerDisplayName() }}</dd>
                            </div>
                            @if ($order->buyer_whatsapp)
                                <div class="flex justify-between gap-4">
                                    <dt class="text-ink-muted">WhatsApp</dt>
                                    <dd class="font-semibold text-ink tabular-nums text-right">{{ $order->buyer_whatsapp }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between gap-4">
                                <dt class="text-ink-muted">Modul</dt>
                                <dd class="font-semibold text-ink text-right">{{ $order->module?->title }}</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-ink-muted">Format</dt>
                                <dd><x-format-badge :format="$order->module?->format ?? 'pdf'" /></dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-ink-muted">Metode dipilih</dt>
                                <dd class="font-semibold text-ink">{{ $order->paymentMethodLabel() }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 pt-3 border-t border-gray-100">
                                <dt class="font-bold text-ink">Total Bayar</dt>
                                <dd class="font-heading text-xl font-extrabold text-ink tabular-nums">{{ $order->formattedAmount() }}</dd>
                            </div>
                        </dl>

                        <div class="mt-6 pt-5 border-t border-gray-100 space-y-3">
                            <a
                                href="{{ $whatsappUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-whatsapp w-full"
                            >
                                <x-icon name="whatsapp" class="w-5 h-5" />
                                <span>Konfirmasi via WhatsApp</span>
                            </a>
                            <p class="text-xs text-ink-muted leading-relaxed text-center">
                                Pesan kode pesanan, judul modul, dan nominal otomatis terisi. Lampirkan bukti pembayaran di WhatsApp agar Admin segera memverifikasi pesanan Anda.
                            </p>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <script>
        function orderLiveDownload(config) {
            return {
                orderCode: config.orderCode,
                status: config.initialStatus,
                verifiedAt: config.verifiedAt,
                adminNote: config.adminNote,
                signedDownloadUrl: config.signedDownloadUrl,
                fullLinkUrl: config.fullLinkUrl,
                deliveryNotes: config.deliveryNotes,
                statusEndpoint: config.statusEndpoint,
                autoDownloaded: false,
                pollTimer: null,

                init() {
                    if (this.status === 'paid' && this.signedDownloadUrl) {
                        this.triggerAutoDownloadOnce();
                    } else if (this.status === 'pending') {
                        this.startPolling();
                    }
                },

                startPolling() {
                    this.pollTimer = window.setInterval(async () => {
                        if (this.status !== 'pending') {
                            this.stopPolling();
                            return;
                        }
                        try {
                            const res = await fetch(this.statusEndpoint, {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                                credentials: 'same-origin',
                            });
                            if (!res.ok) return;
                            const data = await res.json();
                            if (data.status && data.status !== this.status) {
                                this.status = data.status;
                                this.verifiedAt = data.verified_at || this.verifiedAt;
                                this.adminNote = data.admin_note || this.adminNote;
                                this.signedDownloadUrl = data.signed_download_url || null;
                                this.fullLinkUrl = data.full_link_url || null;
                                this.deliveryNotes = data.delivery_notes || null;
                                this.stopPolling();

                                if (this.status === 'paid' && this.signedDownloadUrl) {
                                    this.triggerAutoDownloadOnce();
                                }
                            }
                        } catch (e) {
                            // Ignore transient network hiccup; next poll will retry.
                        }
                    }, 4000);
                },

                stopPolling() {
                    if (this.pollTimer) {
                        window.clearInterval(this.pollTimer);
                        this.pollTimer = null;
                    }
                },

                triggerAutoDownloadOnce() {
                    const storageKey = 'modul_ajar_autodl_' + this.orderCode;
                    try {
                        if (window.sessionStorage.getItem(storageKey)) {
                            return;
                        }
                        window.sessionStorage.setItem(storageKey, '1');
                    } catch (e) {
                        // Continue if sessionStorage is unavailable.
                    }

                    this.autoDownloaded = true;
                    const link = document.createElement('a');
                    link.href = this.signedDownloadUrl;
                    link.setAttribute('download', '');
                    link.style.display = 'none';
                    document.body.appendChild(link);
                    link.click();
                    window.setTimeout(() => link.remove(), 1500);
                },
            };
        }
    </script>
</x-layouts.site>
