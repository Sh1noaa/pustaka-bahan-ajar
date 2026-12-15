<x-layouts.site title="Modul Saya">
    <section class="bg-warmcard/60 py-8 sm:py-14 flex-1">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-ink">
                        Modul Saya & Riwayat Pesanan
                    </h1>
                    <p class="mt-1.5 text-sm sm:text-base text-ink-muted">
                        Pantau status verifikasi pembayaran dan akses tautan penuh untuk modul yang sudah lunas.
                    </p>
                </div>
                <a href="{{ route('catalog.index') }}#katalog" class="btn-white self-start sm:self-auto">
                    <x-icon name="folder" class="w-4 h-4 text-periwinkle-dark" />
                    <span>Telusuri Modul Lain</span>
                </a>
            </div>

            @if ($orders->isEmpty())
                <div class="mt-8 bg-white border border-warmcard-border rounded-[24px] p-10 sm:p-12 text-center shadow-soft">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-periwinkle-soft text-periwinkle-dark flex items-center justify-center">
                        <x-icon name="book" class="w-7 h-7" />
                    </div>
                    <h2 class="mt-4 font-heading text-lg font-extrabold text-ink">Belum ada pesanan modul</h2>
                    <p class="mt-1.5 text-sm text-ink-muted max-w-md mx-auto">
                        Pilih modul ajar dari katalog, periksa pratinjau 1 sampai 2 halaman, lalu lanjutkan pembayaran untuk mengakses versi lengkap.
                    </p>
                    <a href="{{ route('catalog.index') }}#katalog" class="mt-6 btn-butter">
                        <span>Buka Katalog Modul</span>
                        <x-icon name="chevron-right" class="w-4 h-4 btn-icon-nudge" />
                    </a>
                </div>
            @else
                <div class="mt-8 space-y-4">
                    @foreach ($orders as $order)
                        @php
                            $secret = $unlockedSecrets[$order->id] ?? null;
                            $downloadUrl = $downloadUrls[$order->id] ?? null;
                        @endphp
                        <article class="bg-white border border-warmcard-border rounded-[24px] p-5 sm:p-6 shadow-soft">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                <div class="space-y-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($order->module)
                                            <x-format-badge :format="$order->module->format" />
                                        @endif
                                        <span class="text-xs font-bold text-ink-muted tabular-nums">{{ $order->order_code }}</span>
                                        <span class="text-xs text-ink-subtle">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                    </div>

                                    <h2 class="font-heading text-lg font-bold text-ink">
                                        @if ($order->module)
                                            <a href="{{ route('modules.show', $order->module->slug) }}" class="hover:text-periwinkle-dark transition-colors">
                                                {{ $order->module->title }}
                                            </a>
                                        @else
                                            Modul tidak lagi tersedia
                                        @endif
                                    </h2>

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-ink-muted">
                                        <span class="font-bold text-ink tabular-nums">{{ $order->formattedAmount() }}</span>
                                        <span>Metode: {{ $order->paymentMethodLabel() }}</span>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-3">
                                    @if ($order->isPaid())
                                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-freshlime text-ink text-xs font-bold">
                                            <x-icon name="check-circle" class="w-4 h-4" />
                                            <span>Lunas</span>
                                        </span>
                                    @elseif ($order->isRejected())
                                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-red-50 text-red-900 text-xs font-bold">
                                            <x-icon name="x-circle" class="w-4 h-4 text-red-700" />
                                            <span>Ditolak</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-butter-soft text-[#926200] text-xs font-bold border border-butter">
                                            <x-icon name="clock" class="w-4 h-4" />
                                            <span>Menunggu Konfirmasi</span>
                                        </span>
                                    @endif

                                    <a href="{{ route('orders.show', $order) }}" class="btn-white !min-h-[42px] !px-4 !text-xs">
                                        <span>Detail Pesanan</span>
                                    </a>
                                </div>
                            </div>

                            @if ($order->isPaid())
                                <div class="mt-4 pt-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-periwinkle-soft/75 -mx-5 sm:-mx-6 -mb-5 sm:-mb-6 px-5 sm:px-6 py-4 rounded-b-[24px]">
                                    <div class="text-xs sm:text-sm text-ink">
                                        <span class="font-bold text-periwinkle-dark">Akses penuh aktif.</span>
                                        @if ($secret?->delivery_notes)
                                            <span>{{ $secret->delivery_notes }}</span>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap gap-2.5 shrink-0">
                                        @if ($secret?->hasSafeExternalLink())
                                            <a
                                                href="{{ $secret->full_link_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="btn-periwinkle !min-h-[40px] !px-4 !text-xs"
                                            >
                                                <x-icon name="external-link" class="w-3.5 h-3.5" />
                                                <span>Buka Tautan Penuh</span>
                                            </a>
                                        @endif
                                        @if ($downloadUrl)
                                            <a href="{{ $downloadUrl }}" class="btn-dark !min-h-[40px] !px-4 !text-xs">
                                                <x-icon name="download" class="w-3.5 h-3.5" />
                                                <span>Unduh File (5 Menit)</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @elseif ($order->isPending())
                                <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
                                    <p class="text-xs text-ink-muted">Belum mengirim bukti pembayaran? Hubungi Admin agar akses segera dibuka.</p>
                                    <a
                                        href="{{ $order->whatsappConfirmationUrl($paymentSetting) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-whatsapp !min-h-[40px] !px-4 !text-xs"
                                    >
                                        <x-icon name="whatsapp" class="w-3.5 h-3.5" />
                                        <span>Konfirmasi via WhatsApp</span>
                                    </a>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.site>
