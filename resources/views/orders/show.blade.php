<x-layouts.site :title="'Pembayaran ' . $order->order_code">
    <section
        class="bg-warmcard/60 py-8 sm:py-14 flex-1"
        x-data="orderLiveDownload({
            orderCode: @js($order->order_code),
            moduleTitle: @js($order->module?->title ?? 'Bahan Ajar'),
            initialStatus: @js($order->status),
            verifiedAt: @js($order->verified_at?->format('d M Y, H:i')),
            adminNote: @js($order->admin_note),
            signedDownloadUrl: @js($signedDownloadUrl),
            fullLinkUrl: @js($secret?->hasSafeExternalLink() ? $secret->full_link_url : null),
            deliveryNotes: @js($secret?->delivery_notes),
            statusEndpoint: @js($statusEndpoint),
        })"
    >
        {{-- =====================================================================
             INSTANT "PEMBAYARAN LUNAS!" CELEBRATION NOTIFICATION MODAL
             Pops up immediately regardless of scroll position the moment status becomes PAID
             ===================================================================== --}}
        <div
            x-show="showPaidModal"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @keydown.escape.window="showPaidModal = false"
            class="fixed inset-0 z-50 bg-ink/60 backdrop-blur-sm p-4 flex items-center justify-center"
            role="dialog"
            aria-modal="true"
            aria-labelledby="paid-modal-title"
        >
            <div
                x-show="showPaidModal"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                @click.stop
                class="w-full max-w-md rounded-[28px] bg-white border border-warmcard-border shadow-2xl p-6 sm:p-7 text-center"
            >
                <div class="w-16 h-16 mx-auto rounded-2xl bg-freshlime text-ink inline-flex items-center justify-center shadow-sm">
                    <x-icon name="check-circle" class="w-9 h-9" />
                </div>

                <span class="mt-4 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-extrabold">
                    Pembayaran Lunas & Terverifikasi
                </span>

                <h2 id="paid-modal-title" class="mt-3 font-heading text-2xl font-extrabold text-ink">
                    Pembayaran Anda Telah Lunas!
                </h2>

                <p class="mt-2 text-sm text-ink-muted leading-relaxed">
                    Dana untuk <strong class="text-ink" x-text="moduleTitle"></strong> (<span class="tabular-nums font-semibold" x-text="orderCode"></span>) sudah terverifikasi.
                    <span x-show="autoDownloaded" class="block mt-1 font-semibold text-periwinkle-dark">
                        Berkas bahan ajar sedang diunduh otomatis ke perangkat Anda.
                    </span>
                </p>

                <div class="mt-6 space-y-2.5">
                    <a
                        x-show="signedDownloadUrl"
                        :href="signedDownloadUrl || '#'"
                        class="btn-dark w-full"
                    >
                        <x-icon name="download" class="w-4 h-4" />
                        <span x-text="autoDownloaded ? 'Unduh Ulang File Penuh' : 'Unduh File Penuh Sekarang'"></span>
                    </a>

                    <a
                        x-show="fullLinkUrl"
                        :href="fullLinkUrl || '#'"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-butter w-full"
                    >
                        <x-icon name="external-link" class="w-4 h-4" />
                        <span>Buka Tautan Bahan Ajar Penuh</span>
                    </a>

                    <button
                        type="button"
                        @click="showPaidModal = false"
                        class="btn-white w-full !min-h-[40px] !text-xs"
                    >
                        Lihat Detail Pesanan
                    </button>
                </div>
            </div>
        </div>

        {{-- FLOATING STATUS TOAST --}}
        <div
            x-show="toast.show"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-3"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            role="status"
            aria-live="polite"
            class="fixed bottom-5 right-5 z-40 max-w-sm w-[calc(100vw-2.5rem)] rounded-2xl bg-ink text-white border border-ink shadow-xl p-4 flex items-start gap-3"
        >
            <span class="w-8 h-8 rounded-xl bg-freshlime text-ink inline-flex items-center justify-center shrink-0">
                <x-icon name="check-circle" class="w-4 h-4" />
            </span>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-extrabold" x-text="toast.title"></p>
                <p class="mt-0.5 text-xs text-white/80 leading-relaxed" x-text="toast.message"></p>
            </div>
            <button type="button" @click="toast.show = false" class="text-xs text-white/60 hover:text-white px-1" aria-label="Tutup">✕</button>
        </div>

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
                    <span x-show="status === 'paid'" x-cloak class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-freshlime text-ink text-xs font-bold shadow-xs">
                        <x-icon name="check-circle" class="w-4 h-4" />
                        <span>Pembayaran Lunas</span>
                    </span>
                    <span x-show="status === 'rejected'" x-cloak class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-50 text-red-900 text-xs font-bold border border-red-200">
                        <x-icon name="x-circle" class="w-4 h-4 text-red-700" />
                        <span>Pesanan Ditolak</span>
                    </span>
                    <span x-show="status === 'pending'" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-butter-soft text-[#926200] text-xs font-bold border border-butter">
                        <x-icon name="clock" class="w-4 h-4" />
                        <span>Menunggu Verifikasi Pembayaran</span>
                    </span>
                </div>
            </div>

            {{-- 3-STEP LIVE PAYMENT PROGRESS STEPPER --}}
            <div class="mt-5 bg-white border border-warmcard-border rounded-2xl p-4 sm:p-5 shadow-soft">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-freshlime text-ink text-xs font-extrabold inline-flex items-center justify-center shrink-0">
                            <x-icon name="check-circle" class="w-4 h-4" />
                        </span>
                        <div>
                            <div class="text-xs font-extrabold text-ink">1. Pesanan Dibuat</div>
                            <div class="text-[11px] text-ink-muted">Scan QRIS atau transfer nominal</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span
                            class="w-8 h-8 rounded-full text-xs font-extrabold inline-flex items-center justify-center shrink-0 transition-colors"
                            :class="status === 'paid' ? 'bg-freshlime text-ink' : (status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-butter text-ink')"
                        >
                            <span x-show="status === 'paid'"><x-icon name="check-circle" class="w-4 h-4" /></span>
                            <span x-show="status !== 'paid'">2</span>
                        </span>
                        <div>
                            <div class="text-xs font-extrabold text-ink">2. Konfirmasi & Cek Mutasi</div>
                            <div class="text-[11px] text-ink-muted" x-text="status === 'paid' ? 'Dana masuk telah diverifikasi' : 'Kirim bukti ke WhatsApp Admin'"></div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span
                            class="w-8 h-8 rounded-full text-xs font-extrabold inline-flex items-center justify-center shrink-0 transition-colors"
                            :class="status === 'paid' ? 'bg-periwinkle text-white' : 'bg-warmcard text-ink-muted border border-gray-200'"
                        >
                            <span x-show="status === 'paid'"><x-icon name="download" class="w-4 h-4" /></span>
                            <span x-show="status !== 'paid'">3</span>
                        </span>
                        <div>
                            <div class="text-xs font-extrabold text-ink">3. Lunas & Unduh Otomatis</div>
                            <div class="text-[11px] text-ink-muted" x-text="status === 'paid' ? 'Akses terbuka & siap diunduh' : 'Notifikasi Lunas muncul otomatis'"></div>
                        </div>
                    </div>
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
                        <h2 class="font-heading text-xl font-extrabold text-white">Pembayaran Terverifikasi, Akses Bahan Ajar Terbuka!</h2>
                        <p class="mt-1.5 text-sm text-white/85">
                            <span x-show="autoDownloaded" class="font-semibold text-butter">Berkas sedang diunduh otomatis ke perangkat Anda. </span>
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

            <div x-show="status === 'rejected'" x-cloak class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-900">
                <p class="font-bold">Pembayaran belum dapat diverifikasi.</p>
                <p x-show="adminNote" class="mt-1">Catatan Admin: <span x-text="adminNote"></span></p>
                <p class="mt-1 text-xs text-red-800/80">Silakan hubungi Admin lewat tombol WhatsApp di bawah untuk pengecekan ulang mutasi.</p>
            </div>

            {{-- LIVE AUTO-CHECK BAR WITH MANUAL "CEK STATUS SEKARANG" BUTTON --}}
            <div x-show="status === 'pending'" class="mt-5 rounded-2xl bg-white border border-periwinkle/25 px-4 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs sm:text-sm text-ink-muted shadow-sm">
                <div class="flex items-start sm:items-center gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-periwinkle animate-pulse shrink-0 mt-1 sm:mt-0" aria-hidden="true"></span>
                    <div>
                        <span>Memantau status pembayaran otomatis setiap 3 detik. Begitu dana terverifikasi masuk, notifikasi <strong>Lunas</strong> langsung muncul dan file <strong>otomatis terunduh</strong>.</span>
                        <span x-show="lastCheckedAt" class="block text-[11px] text-ink-subtle mt-0.5">
                            Terakhir dicek: <span class="tabular-nums font-semibold" x-text="lastCheckedAt"></span>
                        </span>
                    </div>
                </div>
                <button
                    type="button"
                    @click="checkStatus(true)"
                    :disabled="checkingNow"
                    class="btn-white !min-h-[38px] !px-4 !text-xs shrink-0 self-start sm:self-center"
                >
                    <span x-show="!checkingNow">Cek Status Sekarang</span>
                    <span x-show="checkingNow" x-cloak class="inline-flex items-center gap-1.5">
                        <x-icon name="spinner" class="w-3.5 h-3.5" />
                        <span>Mengecek...</span>
                    </span>
                </button>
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
                                        alt="Kode QRIS Pembayaran Pustaka Bahan Ajar"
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
                                <dt class="text-ink-muted">Bahan Ajar</dt>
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
                                Setelah scan QRIS atau transfer, kirim bukti pembayaran via tombol WhatsApp di atas. Begitu Admin mencocokkan dana masuk, notifikasi Lunas langsung muncul di halaman ini.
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
                moduleTitle: config.moduleTitle,
                status: config.initialStatus,
                verifiedAt: config.verifiedAt,
                adminNote: config.adminNote,
                signedDownloadUrl: config.signedDownloadUrl,
                fullLinkUrl: config.fullLinkUrl,
                deliveryNotes: config.deliveryNotes,
                statusEndpoint: config.statusEndpoint,
                autoDownloaded: false,
                showPaidModal: false,
                checkingNow: false,
                lastCheckedAt: '',
                pollTimer: null,
                toast: { show: false, title: '', message: '', timer: null },

                init() {
                    if (this.status === 'paid') {
                        document.title = '[LUNAS] Pembayaran ' + this.orderCode + ' - Pustaka Bahan Ajar';
                        if (this.signedDownloadUrl) {
                            this.triggerAutoDownloadOnce();
                        }
                    } else if (this.status === 'pending') {
                        this.startPolling();
                        // Immediately re-check when user returns from WhatsApp tab
                        document.addEventListener('visibilitychange', () => {
                            if (document.visibilityState === 'visible' && this.status === 'pending') {
                                this.checkStatus(false);
                            }
                        });
                    }
                },

                startPolling() {
                    this.pollTimer = window.setInterval(() => {
                        if (this.status !== 'pending') {
                            this.stopPolling();
                            return;
                        }
                        this.checkStatus(false);
                    }, 3000);
                },

                stopPolling() {
                    if (this.pollTimer) {
                        window.clearInterval(this.pollTimer);
                        this.pollTimer = null;
                    }
                },

                notifyToast(title, message) {
                    if (this.toast.timer) clearTimeout(this.toast.timer);
                    this.toast = { show: true, title, message, timer: null };
                    this.toast.timer = setTimeout(() => { this.toast.show = false; }, 5500);
                },

                async checkStatus(isManual = false) {
                    if (this.checkingNow) return;
                    this.checkingNow = isManual;

                    try {
                        const res = await fetch(this.statusEndpoint, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            credentials: 'same-origin',
                            cache: 'no-store',
                        });
                        if (!res.ok) return;

                        const now = new Date();
                        this.lastCheckedAt = now.toLocaleTimeString('id-ID', { hour12: false });

                        const data = await res.json();
                        if (data.status && data.status !== this.status) {
                            this.status = data.status;
                            this.verifiedAt = data.verified_at || this.verifiedAt;
                            this.adminNote = data.admin_note || this.adminNote;
                            this.signedDownloadUrl = data.signed_download_url || null;
                            this.fullLinkUrl = data.full_link_url || null;
                            this.deliveryNotes = data.delivery_notes || null;
                            this.stopPolling();

                            if (this.status === 'paid') {
                                document.title = '[LUNAS] Pembayaran ' + this.orderCode + ' - Pustaka Bahan Ajar';
                                this.showPaidModal = true;
                                window.scrollTo({ top: 0, behavior: 'smooth' });
                                this.notifyToast(
                                    'Pembayaran Lunas!',
                                    'Dana sudah terverifikasi. Akses bahan ajar Anda kini terbuka.'
                                );
                                if (this.signedDownloadUrl) {
                                    this.triggerAutoDownloadOnce();
                                }
                            } else if (this.status === 'rejected') {
                                window.scrollTo({ top: 0, behavior: 'smooth' });
                                this.notifyToast(
                                    'Status Pesanan Diperbarui',
                                    'Pembayaran belum dapat diverifikasi. Lihat catatan Admin di halaman ini.'
                                );
                            }
                        } else if (isManual && this.status === 'pending') {
                            this.notifyToast(
                                'Masih Menunggu Verifikasi',
                                'Dana belum ditandai Lunas oleh Admin. Pastikan bukti bayar sudah dikirim via WhatsApp.'
                            );
                        }
                    } catch (e) {
                        // Ignore transient network hiccup; next poll will retry.
                    } finally {
                        this.checkingNow = false;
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
