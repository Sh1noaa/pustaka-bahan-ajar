<x-layouts.site :title="$module->title">
    <section class="bg-warmcard/60 py-8 sm:py-14 flex-1">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('catalog.index') }}#katalog" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-ink-muted hover:text-ink transition-colors">
                <x-icon name="chevron-left" class="w-4 h-4" />
                <span>Kembali ke Katalog Modul</span>
            </a>

            <div class="mt-4 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- LEFT: SHOWCASE PREVIEW STAGE --}}
                <div class="lg:col-span-7 space-y-6">
                    <div
                        class="bg-white border border-warmcard-border rounded-[24px] overflow-hidden shadow-soft"
                        x-data="{ loaded: false, init() { setTimeout(() => { this.loaded = true; }, 3200); } }"
                    >
                        <div class="px-5 py-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 bg-warmcard/55">
                            <div class="flex items-center gap-2.5">
                                <x-format-badge :format="$module->format" />
                                <span class="text-sm font-semibold text-ink">
                                    {{ $module->preview_pages_info ?: 'Pratinjau Showcase Modul' }}
                                </span>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-periwinkle-dark">
                                <x-icon name="eye" class="w-4 h-4" />
                                <span>Mode Pratinjau Terbatas</span>
                            </span>
                        </div>

                        <div
                            class="relative min-h-[380px] sm:min-h-[480px] bg-warmcard/45 flex items-center justify-center"
                            x-data="{ zoomSrc: null, zoomLabel: '' }"
                            @keydown.escape.window="zoomSrc = null"
                        >
                            @php
                                $hasP1 = $module->hasPreviewFile();
                                $hasP2 = $module->hasPreviewFile2();
                                $previewUrl1 = $hasP1 ? route('assets.preview', $module) : null;
                                $previewUrl2 = $hasP2 ? route('assets.preview2', $module) : null;
                                $mime1 = (string) $module->preview_mime;
                                $mime2 = (string) $module->preview_mime_2;
                                $bothImages = $hasP1 && $hasP2 && str_starts_with($mime1, 'image/') && str_starts_with($mime2, 'image/');
                            @endphp

                            @if ($bothImages)
                                <div class="w-full p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <button
                                        type="button"
                                        @click="zoomSrc = @js($previewUrl1); zoomLabel = 'Halaman 1'"
                                        class="group relative rounded-2xl overflow-hidden border border-gray-200 bg-white shadow-sm hover:shadow-md transition-all text-left"
                                    >
                                        <span class="absolute top-2.5 left-2.5 z-10 px-2.5 py-1 rounded-full bg-ink/80 text-white text-[11px] font-bold">Halaman 1</span>
                                        <img
                                            src="{{ $previewUrl1 }}"
                                            alt="Showcase Halaman 1 {{ $module->title }}"
                                            @load="loaded = true"
                                            class="w-full h-[320px] sm:h-[380px] object-contain p-2 bg-white group-hover:scale-[1.02] transition-transform duration-300"
                                        >
                                    </button>

                                    <button
                                        type="button"
                                        @click="zoomSrc = @js($previewUrl2); zoomLabel = 'Halaman 2'"
                                        class="group relative rounded-2xl overflow-hidden border border-gray-200 bg-white shadow-sm hover:shadow-md transition-all text-left"
                                    >
                                        <span class="absolute top-2.5 left-2.5 z-10 px-2.5 py-1 rounded-full bg-periwinkle text-white text-[11px] font-bold">Halaman 2</span>
                                        <img
                                            src="{{ $previewUrl2 }}"
                                            alt="Showcase Halaman 2 {{ $module->title }}"
                                            @load="loaded = true"
                                            class="w-full h-[320px] sm:h-[380px] object-contain p-2 bg-white group-hover:scale-[1.02] transition-transform duration-300"
                                        >
                                    </button>
                                </div>
                            @elseif ($hasP1 || $hasP2)
                                @php
                                    $activeUrl = $hasP1 ? $previewUrl1 : $previewUrl2;
                                    $activeMime = $hasP1 ? $mime1 : $mime2;
                                @endphp
                                <div class="w-full space-y-4">
                                    <div
                                        x-show="!loaded"
                                        role="status"
                                        aria-busy="true"
                                        aria-label="Memuat pratinjau bahan ajar"
                                        class="absolute inset-0 z-10 p-6 sm:p-8 flex flex-col gap-4 bg-warmcard/60"
                                    >
                                        <div class="skeleton-box h-8 w-2/5 rounded-lg"></div>
                                        <div class="skeleton-box flex-1 w-full rounded-xl"></div>
                                    </div>

                                    @if ($pptxPreview && count($pptxPreview['slides'] ?? []) > 0)
                                        <div
                                            class="p-5 sm:p-6 space-y-4"
                                            x-data="{ slideIdx: 0, totalShown: {{ count($pptxPreview['slides']) }} }"
                                            x-init="loaded = true"
                                        >
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-butter text-ink text-xs font-bold">
                                                    <x-icon name="pptx" class="w-3.5 h-3.5" />
                                                    <span>Showcase 1-{{ count($pptxPreview['slides']) }} Slide (dari {{ $pptxPreview['total_slides'] }} slide)</span>
                                                </span>
                                                <div class="inline-flex items-center gap-1.5">
                                                    <button
                                                        type="button"
                                                        @click="slideIdx = Math.max(0, slideIdx - 1)"
                                                        :disabled="slideIdx === 0"
                                                        class="w-8 h-8 rounded-full border border-gray-200 bg-white inline-flex items-center justify-center text-ink disabled:opacity-40 hover:bg-warmcard transition-colors"
                                                        aria-label="Slide sebelumnya"
                                                    >
                                                        <x-icon name="chevron-left" class="w-4 h-4" />
                                                    </button>
                                                    <span class="text-xs font-bold text-ink tabular-nums px-1.5" x-text="(slideIdx + 1) + ' / ' + totalShown"></span>
                                                    <button
                                                        type="button"
                                                        @click="slideIdx = Math.min(totalShown - 1, slideIdx + 1)"
                                                        :disabled="slideIdx >= totalShown - 1"
                                                        class="w-8 h-8 rounded-full border border-gray-200 bg-white inline-flex items-center justify-center text-ink disabled:opacity-40 hover:bg-warmcard transition-colors"
                                                        aria-label="Slide berikutnya"
                                                    >
                                                        <x-icon name="chevron-right" class="w-4 h-4" />
                                                    </button>
                                                </div>
                                            </div>

                                            @foreach ($pptxPreview['slides'] as $sIdx => $slide)
                                                <div
                                                    x-show="slideIdx === {{ $sIdx }}"
                                                    @if ($sIdx > 0) x-cloak @endif
                                                    class="rounded-2xl border border-gray-200 bg-gradient-to-br from-white via-[#FCFBFF] to-periwinkle-soft/35 p-6 sm:p-8 min-h-[300px] flex flex-col justify-between shadow-sm"
                                                >
                                                    <div>
                                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-periwinkle-soft text-periwinkle-dark text-[11px] font-bold">
                                                            Slide {{ $slide['number'] }}
                                                        </div>
                                                        <h3 class="mt-3 font-heading text-xl sm:text-2xl font-extrabold text-ink leading-snug">
                                                            {{ $slide['title'] }}
                                                        </h3>
                                                        @if (count($slide['lines']) > 0)
                                                            <ul class="mt-4 space-y-2 text-sm text-ink-muted leading-relaxed">
                                                                @foreach ($slide['lines'] as $line)
                                                                    <li class="flex items-start gap-2">
                                                                        <span class="w-1.5 h-1.5 rounded-full bg-periwinkle mt-2 shrink-0"></span>
                                                                        <span>{{ $line }}</span>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </div>
                                                    @if ($pptxPreview['total_slides'] > count($pptxPreview['slides']))
                                                        <div class="mt-6 pt-3 border-t border-gray-200/70 flex items-center justify-between text-xs text-ink-muted">
                                                            <span>Slide {{ count($pptxPreview['slides']) + 1 }} sampai {{ $pptxPreview['total_slides'] }} terkunci pada mode showcase.</span>
                                                            <span class="font-bold text-periwinkle-dark">Beli untuk akses penuh</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @elseif ($activeMime === 'application/pdf')
                                        <div class="relative">
                                            <div class="px-4 py-2 bg-periwinkle-soft/55 border-b border-periwinkle/15 flex items-center justify-between text-xs font-semibold text-periwinkle-dark">
                                                <span>Pratinjau otomatis dibatasi 1-2 halaman pertama</span>
                                                <span>Mode Baca Terbatas</span>
                                            </div>
                                            <iframe
                                                src="{{ $activeUrl }}#toolbar=0&navpanes=0"
                                                title="Showcase PDF {{ $module->title }}"
                                                width="100%"
                                                height="540"
                                                @load="loaded = true"
                                                class="w-full h-[460px] sm:h-[560px] border-0 bg-white"
                                            ></iframe>
                                        </div>
                                    @elseif (str_starts_with($activeMime, 'image/'))
                                        <button type="button" @click="zoomSrc = @js($activeUrl); zoomLabel = 'Pratinjau'" class="block w-full">
                                            <img
                                                src="{{ $activeUrl }}"
                                                alt="Showcase {{ $module->title }}"
                                                @load="loaded = true"
                                                class="w-full h-auto max-h-[560px] object-contain p-4 mx-auto"
                                            >
                                        </button>
                                    @elseif ($activeMime === 'video/mp4')
                                        <div
                                            class="relative bg-ink"
                                            x-data="{
                                                maxSec: 20,
                                                current: 0,
                                                reachedCap: false,
                                                enforce(el) {
                                                    if (el.currentTime >= this.maxSec) {
                                                        el.pause();
                                                        el.currentTime = this.maxSec;
                                                        this.current = this.maxSec;
                                                        this.reachedCap = true;
                                                    } else {
                                                        this.current = Math.floor(el.currentTime);
                                                        this.reachedCap = false;
                                                    }
                                                },
                                                replay() {
                                                    this.reachedCap = false;
                                                    this.$refs.vid.currentTime = 0;
                                                    this.$refs.vid.play();
                                                }
                                            }"
                                        >
                                            <div class="px-4 py-2 bg-ink text-white/90 flex items-center justify-between text-xs font-semibold border-b border-white/10">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <x-icon name="video" class="w-3.5 h-3.5 text-freshlime" />
                                                    <span>Pratinjau Video Otomatis (Maks. 20 Detik)</span>
                                                </span>
                                                <span class="tabular-nums text-butter" x-text="'00:' + String(current).padStart(2, '0') + ' / 00:20'">00:00 / 00:20</span>
                                            </div>
                                            <video
                                                x-ref="vid"
                                                controls
                                                controlsList="nodownload"
                                                preload="metadata"
                                                width="800"
                                                height="450"
                                                @loadeddata="loaded = true"
                                                @timeupdate="enforce($event.target)"
                                                @seeking="enforce($event.target)"
                                                class="w-full max-h-[500px] bg-ink"
                                            >
                                                <source src="{{ $activeUrl }}" type="video/mp4">
                                                Browser Anda belum mendukung pemutar video HTML5.
                                            </video>
                                            <div
                                                x-show="reachedCap"
                                                x-cloak
                                                class="absolute inset-0 bg-ink/85 backdrop-blur-sm flex flex-col items-center justify-center text-center p-6 text-white"
                                            >
                                                <span class="w-12 h-12 rounded-2xl bg-butter text-ink inline-flex items-center justify-center mb-3">
                                                    <x-icon name="shield-lock" class="w-6 h-6" />
                                                </span>
                                                <p class="font-heading text-lg font-extrabold">Pratinjau 20 Detik Selesai</p>
                                                <p class="mt-1 text-xs sm:text-sm text-white/80 max-w-sm">
                                                    Beli bahan ajar ini untuk mengunduh video lengkap tanpa batas durasi.
                                                </p>
                                                <button type="button" @click="replay()" class="mt-4 btn-butter !min-h-[40px] !text-xs">
                                                    <span>Putar Ulang 20 Detik</span>
                                                </button>
                                            </div>
                                        </div>
                                    @elseif ($activeMime === 'audio/mpeg')
                                        <div
                                            class="w-full max-w-md mx-auto p-8 text-center"
                                            x-data="{
                                                maxSec: 20,
                                                current: 0,
                                                reachedCap: false,
                                                enforce(el) {
                                                    if (el.currentTime >= this.maxSec) {
                                                        el.pause();
                                                        el.currentTime = this.maxSec;
                                                        this.current = this.maxSec;
                                                        this.reachedCap = true;
                                                    } else {
                                                        this.current = Math.floor(el.currentTime);
                                                        this.reachedCap = false;
                                                    }
                                                },
                                                replay() {
                                                    this.reachedCap = false;
                                                    this.$refs.aud.currentTime = 0;
                                                    this.$refs.aud.play();
                                                }
                                            }"
                                        >
                                            <div class="w-16 h-16 mx-auto rounded-2xl bg-white border border-gray-200 text-periwinkle-dark flex items-center justify-center shadow-sm">
                                                <x-icon name="audio" class="w-8 h-8" />
                                            </div>
                                            <p class="mt-4 text-sm font-bold text-ink">Cuplikan Audio Pratinjau (Maks. 20 Detik)</p>
                                            <p class="mt-1 text-xs font-semibold text-periwinkle-dark tabular-nums" x-text="'Durasi diputar: 00:' + String(current).padStart(2, '0') + ' / 00:20'"></p>
                                            <audio
                                                x-ref="aud"
                                                controls
                                                controlsList="nodownload"
                                                @loadeddata="loaded = true"
                                                @timeupdate="enforce($event.target)"
                                                @seeking="enforce($event.target)"
                                                class="mt-4 w-full"
                                            >
                                                <source src="{{ $activeUrl }}" type="audio/mpeg">
                                                Browser Anda belum mendukung pemutar audio HTML5.
                                            </audio>
                                            <div x-show="reachedCap" x-cloak class="mt-4 rounded-2xl bg-butter-soft border border-butter p-3.5 text-xs text-ink space-y-2">
                                                <p class="font-bold">Batas pratinjau 20 detik selesai.</p>
                                                <p class="text-ink-muted">Beli bahan ajar ini untuk mendapatkan audio penuh.</p>
                                                <button type="button" @click="replay()" class="btn-dark !min-h-[36px] !px-4 !text-xs">Putar Ulang 20 Detik</button>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($hasP1 && $hasP2 && ! $bothImages)
                                        <div class="px-4 pb-4">
                                            @if (str_starts_with($mime2, 'image/'))
                                                <button type="button" @click="zoomSrc = @js($previewUrl2); zoomLabel = 'Halaman 2'" class="block w-full rounded-2xl border border-gray-200 bg-white overflow-hidden">
                                                    <img src="{{ $previewUrl2 }}" alt="Showcase 2 {{ $module->title }}" class="w-full max-h-[420px] object-contain p-3 mx-auto">
                                                </button>
                                            @elseif ($mime2 === 'application/pdf')
                                                <iframe src="{{ $previewUrl2 }}#toolbar=0&navpanes=0" title="Showcase 2 {{ $module->title }}" class="w-full h-[460px] border-0 rounded-2xl bg-white"></iframe>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="p-8 sm:p-12 text-center max-w-md mx-auto">
                                    <div class="w-16 h-16 mx-auto rounded-2xl bg-white border border-warmcard-border text-periwinkle-dark flex items-center justify-center shadow-sm">
                                        <x-icon :name="$module->format" class="w-8 h-8" />
                                    </div>
                                    <h2 class="mt-5 font-heading text-lg font-extrabold text-ink">
                                        Area Showcase 1 sampai 2 Halaman
                                    </h2>
                                    <p class="mt-2 text-sm text-ink-muted leading-relaxed">
                                        Berkas pratinjau untuk bahan ajar ini belum diunggah oleh Admin. Setelah Admin mengunggah gambar 1 sampai 2 halaman atau cuplikan media, pratinjau akan langsung tampil di sini.
                                    </p>

                                    @if (auth()->user()?->isAdmin())
                                        <a href="{{ route('admin.modules.edit', $module) }}" class="mt-5 btn-white">
                                            <x-icon name="upload" class="w-4 h-4 text-periwinkle-dark" />
                                            <span>Unggah File Showcase</span>
                                        </a>
                                    @endif
                                </div>
                            @endif

                            {{-- Lightbox Zoom Modal for Showcase Images --}}
                            <div
                                x-show="zoomSrc"
                                x-cloak
                                @click="zoomSrc = null"
                                class="fixed inset-0 z-50 bg-ink/80 backdrop-blur-sm p-4 sm:p-8 flex items-center justify-center"
                            >
                                <div class="relative max-w-4xl w-full max-h-[90vh] bg-white rounded-3xl p-3 shadow-2xl" @click.stop>
                                    <div class="flex items-center justify-between px-3 pb-2">
                                        <span class="text-xs font-bold text-ink" x-text="zoomLabel"></span>
                                        <button type="button" @click="zoomSrc = null" class="px-3 py-1 rounded-full bg-warmcard text-xs font-bold text-ink hover:bg-gray-200">Tutup</button>
                                    </div>
                                    <img :src="zoomSrc" alt="Perbesar showcase" class="w-full max-h-[78vh] object-contain rounded-2xl">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-warmcard-border rounded-[24px] p-6 sm:p-7 shadow-soft">
                        <h2 class="font-heading text-lg font-extrabold text-ink">Ringkasan Materi Modul</h2>
                        <p class="mt-3 text-sm sm:text-base text-ink-muted leading-relaxed whitespace-pre-line">{{ $module->description }}</p>
                    </div>
                </div>

                {{-- RIGHT: PURCHASE & PAYMENT PANEL --}}
                <aside class="lg:col-span-5 lg:sticky lg:top-24">
                    <div class="bg-white border border-warmcard-border rounded-[24px] p-6 sm:p-7 shadow-soft">
                        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold leading-snug text-ink">
                            {{ $module->title }}
                        </h1>

                        <div class="mt-3 flex flex-wrap items-center gap-2.5 text-sm text-ink-muted">
                            <x-format-badge :format="$module->format" />
                            @if ($module->subject)
                                <span class="px-3 py-1 rounded-full bg-warmcard border border-warmcard-border text-xs font-semibold text-ink-muted">
                                    {{ $module->subject }}
                                </span>
                            @endif
                        </div>

                        <div class="mt-6 pt-5 border-t border-gray-100">
                            <div class="text-xs font-medium text-ink-muted">Harga Akses Penuh</div>
                            <div class="mt-1 font-heading text-3xl font-extrabold text-ink tabular-nums">
                                {{ $module->formattedPrice() }}
                            </div>
                        </div>

                        <div class="mt-6">
                            @if ($existingPaidOrder)
                                <div class="rounded-2xl bg-freshlime-soft border border-freshlime p-4">
                                    <div class="flex items-start gap-3">
                                        <x-icon name="check-circle" class="w-5 h-5 text-[#2B6600] shrink-0 mt-0.5" />
                                        <div>
                                            <p class="text-sm font-bold text-ink">Anda sudah memiliki modul ini</p>
                                            <p class="mt-1 text-xs text-ink-muted">
                                                Akses tautan penuh dan unduhan file lengkap Anda sudah terbuka dan siap diunduh.
                                            </p>
                                        </div>
                                    </div>
                                    <a href="{{ auth()->check() ? route('orders.my-modules') : $existingPaidOrder->accessUrl() }}" class="mt-4 btn-dark w-full">
                                        <span>{{ auth()->check() ? 'Buka di Modul Saya' : 'Unduh Modul Sekarang' }}</span>
                                        <x-icon name="chevron-right" class="w-4 h-4 btn-icon-nudge" />
                                    </a>
                                </div>
                            @elseif ($existingPendingOrder)
                                <div class="rounded-2xl bg-butter-soft border border-butter p-4">
                                    <div class="flex items-start gap-3">
                                        <x-icon name="clock" class="w-5 h-5 text-[#926200] shrink-0 mt-0.5" />
                                        <div>
                                            <p class="text-sm font-bold text-ink">Pesanan menunggu konfirmasi</p>
                                            <p class="mt-1 text-xs text-ink-muted">
                                                Kode pesanan <span class="font-bold text-ink tabular-nums">{{ $existingPendingOrder->order_code }}</span> sudah dibuat. Lanjutkan pembayaran atau konfirmasi ke WhatsApp Admin.
                                            </p>
                                        </div>
                                    </div>
                                    <a href="{{ $existingPendingOrder->accessUrl() }}" class="mt-4 btn-dark w-full">
                                        <span>Lihat Instruksi Pembayaran</span>
                                        <x-icon name="chevron-right" class="w-4 h-4 btn-icon-nudge" />
                                    </a>
                                </div>
                            @else
                                <form
                                    method="POST"
                                    action="{{ route('orders.store', $module) }}"
                                    x-data="{ method: @js(old('payment_method', 'qris')), submitting: false }"
                                    @submit="submitting = true"
                                    class="space-y-4"
                                >
                                    @csrf

                                    @guest
                                        <div class="rounded-2xl bg-periwinkle-soft/55 border border-periwinkle/20 p-3.5 text-xs text-ink leading-relaxed flex items-start gap-2.5">
                                            <x-icon name="check-circle" class="w-4 h-4 text-periwinkle-dark shrink-0 mt-0.5" />
                                            <span><strong>Beli langsung tanpa login.</strong> Setelah pembayaran diverifikasi Admin, file modul otomatis terunduh.</span>
                                        </div>

                                        <div class="space-y-3">
                                            <div>
                                                <label for="buyer_name" class="block text-xs font-bold text-ink mb-1">Nama Lengkap</label>
                                                <input
                                                    id="buyer_name"
                                                    name="buyer_name"
                                                    type="text"
                                                    required
                                                    value="{{ old('buyer_name') }}"
                                                    placeholder="Contoh: Ibu Rina / Budi Santoso"
                                                    class="field-input"
                                                >
                                                @error('buyer_name')
                                                    <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label for="buyer_whatsapp" class="block text-xs font-bold text-ink mb-1">Nomor WhatsApp Aktif</label>
                                                <input
                                                    id="buyer_whatsapp"
                                                    name="buyer_whatsapp"
                                                    type="tel"
                                                    required
                                                    value="{{ old('buyer_whatsapp') }}"
                                                    placeholder="Contoh: 081234567890"
                                                    class="field-input"
                                                >
                                                @error('buyer_whatsapp')
                                                    <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                    @endguest

                                    <fieldset>
                                        <legend class="text-sm font-bold text-ink">Pilih Metode Pembayaran</legend>
                                        <div class="mt-3 space-y-2.5">
                                            <label
                                                for="pay-qris"
                                                :class="method === 'qris' ? 'border-periwinkle bg-periwinkle-soft/70 ring-1 ring-periwinkle' : 'border-gray-200 bg-warmcard/45 hover:border-gray-300'"
                                                class="flex items-center gap-3.5 p-3.5 rounded-2xl border transition-all"
                                            >
                                                <input id="pay-qris" type="radio" name="payment_method" value="qris" x-model="method" class="text-periwinkle focus:ring-periwinkle">
                                                <span class="w-9 h-9 rounded-xl bg-white border border-gray-200 text-periwinkle-dark inline-flex items-center justify-center">
                                                    <x-icon name="qris" class="w-5 h-5" />
                                                </span>
                                                <span class="flex-1">
                                                    <span class="block text-sm font-bold text-ink">QRIS</span>
                                                    <span class="block text-xs text-ink-muted">Scan kode QRIS dari e-wallet atau mobile banking</span>
                                                </span>
                                            </label>

                                            <label
                                                for="pay-bank"
                                                :class="method === 'bank_transfer' ? 'border-periwinkle bg-periwinkle-soft/70 ring-1 ring-periwinkle' : 'border-gray-200 bg-warmcard/45 hover:border-gray-300'"
                                                class="flex items-center gap-3.5 p-3.5 rounded-2xl border transition-all"
                                            >
                                                <input id="pay-bank" type="radio" name="payment_method" value="bank_transfer" x-model="method" class="text-periwinkle focus:ring-periwinkle">
                                                <span class="w-9 h-9 rounded-xl bg-white border border-gray-200 text-ink inline-flex items-center justify-center">
                                                    <x-icon name="bank" class="w-5 h-5" />
                                                </span>
                                                <span class="flex-1">
                                                    <span class="block text-sm font-bold text-ink">Transfer Bank</span>
                                                    <span class="block text-xs text-ink-muted">Transfer ke rekening bank tujuan yang aktif</span>
                                                </span>
                                            </label>

                                            <label
                                                for="pay-other"
                                                :class="method === 'other' ? 'border-periwinkle bg-periwinkle-soft/70 ring-1 ring-periwinkle' : 'border-gray-200 bg-warmcard/45 hover:border-gray-300'"
                                                class="flex items-center gap-3.5 p-3.5 rounded-2xl border transition-all"
                                            >
                                                <input id="pay-other" type="radio" name="payment_method" value="other" x-model="method" class="text-periwinkle focus:ring-periwinkle">
                                                <span class="w-9 h-9 rounded-xl bg-white border border-gray-200 text-[#15803D] inline-flex items-center justify-center">
                                                    <x-icon name="whatsapp" class="w-5 h-5" />
                                                </span>
                                                <span class="flex-1">
                                                    <span class="block text-sm font-bold text-ink">Metode Lainnya</span>
                                                    <span class="block text-xs text-ink-muted">Koordinasi metode transfer lain via WhatsApp</span>
                                                </span>
                                            </label>
                                        </div>
                                    </fieldset>

                                    <button type="submit" :disabled="submitting" class="btn-butter w-full">
                                        <span x-show="!submitting" class="inline-flex items-center gap-2">
                                            <span>Beli Modul & Lanjut Bayar</span>
                                            <x-icon name="chevron-right" class="w-4 h-4 btn-icon-nudge" />
                                        </span>
                                        <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                                            <x-icon name="spinner" class="w-4 h-4" />
                                            <span>Membuat Pesanan...</span>
                                        </span>
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="mt-6 pt-5 border-t border-gray-100 flex items-start gap-3 text-xs text-ink-muted leading-relaxed">
                            <x-icon name="shield-lock" class="w-4 h-4 text-periwinkle-dark shrink-0 mt-0.5" />
                            <p>
                                Tidak perlu membuat akun untuk membeli. Setelah Anda mengirim bukti pembayaran lewat WhatsApp dan diverifikasi Admin, berkas modul langsung otomatis terunduh ke perangkat Anda.
                            </p>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.site>
