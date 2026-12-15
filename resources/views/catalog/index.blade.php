<x-layouts.site title="Beranda & Katalog">
    @php
        $initialItems = $modules->map(fn ($module) => [
            'id' => $module->id,
            'slug' => $module->slug,
            'title' => $module->title,
            'subject' => $module->subject,
            'description' => $module->description,
            'format' => $module->format,
            'format_label' => $module->formatLabel(),
            'price' => $module->price,
            'formatted_price' => $module->formattedPrice(),
            'preview_pages_info' => $module->preview_pages_info,
            'has_preview' => $module->hasPreviewFile(),
            'thumbnail_url' => $module->hasThumbnailFile() ? route('assets.thumbnail', $module) : null,
            'detail_url' => route('modules.show', $module->slug),
        ])->values();

        $totalPublished = $modules->count();
        $heroModules = $featuredModules->take(3)->values();
    @endphp

    <div
        x-data="catalogBrowser({
            endpoint: @js(route('catalog.items')),
            initialItems: @js($initialItems),
            initialFormat: @js($selectedFormat),
            initialQuery: @js($search),
        })"
    >
        {{-- =====================================================================
             SECTION 1: TASKHUB HERO + STUDIO 3D FROSTED DOCUMENT FOLDER PANEL (Ref Image 2)
             ===================================================================== --}}
        <section id="beranda" class="hero-warm-wash pt-12 sm:pt-16 pb-16 sm:pb-24">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative max-w-3xl mx-auto text-center">
                    {{-- 4 Static Leaping 3D Document Icons (2 Left facing/leaping left, 2 Right facing/leaping right + short wind lines) --}}
                    {{-- Top-Left: Red PDF leaping upper-left --}}
                    <div class="hidden md:flex items-center pointer-events-none select-none absolute md:-left-8 lg:-left-24 xl:-left-32 -top-4 lg:-top-6" aria-hidden="true">
                        <img
                            src="{{ asset('images/art/burst-pdf.png') }}"
                            alt=""
                            width="249"
                            height="360"
                            class="hero-burst-icon w-16 lg:w-20 xl:w-[88px] h-auto -rotate-[22deg]"
                        >
                        {{-- Short wind speed lines trailing behind (inner-right) --}}
                        <svg class="w-8 h-8 -ml-1 mt-5 text-ink/30 -rotate-[18deg]" viewBox="0 0 36 32" fill="none">
                            <path d="M4 10 C 12 8, 22 8, 30 11" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M8 18 C 16 17, 25 18, 33 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M12 26 C 18 25, 24 26, 28 28" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </div>

                    {{-- Bottom-Left: Green CSV leaping lower-left --}}
                    <div class="hidden md:flex items-center pointer-events-none select-none absolute md:-left-4 lg:-left-16 xl:-left-28 bottom-0 lg:-bottom-3" aria-hidden="true">
                        <img
                            src="{{ asset('images/art/burst-csv.png') }}"
                            alt=""
                            width="325"
                            height="360"
                            class="hero-burst-icon w-14 lg:w-[74px] xl:w-[82px] h-auto -rotate-[16deg]"
                        >
                        <svg class="w-8 h-7 -ml-1 -mt-5 text-[#16A34A]/45 rotate-[16deg]" viewBox="0 0 36 28" fill="none">
                            <path d="M4 18 C 13 15, 22 14, 31 15" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M9 10 C 16 8, 23 8, 29 9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>

                    {{-- Top-Right: Blue Checked Docs leaping upper-right --}}
                    <div class="hidden md:flex items-center pointer-events-none select-none absolute md:-right-8 lg:-right-24 xl:-right-32 -top-3 lg:-top-5" aria-hidden="true">
                        {{-- Short wind speed lines trailing behind (inner-left) --}}
                        <svg class="w-8 h-8 -mr-1 mt-5 text-periwinkle/55 rotate-[18deg]" viewBox="0 0 36 32" fill="none">
                            <path d="M32 10 C 24 8, 14 8, 6 11" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M28 18 C 20 17, 11 18, 3 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M24 26 C 18 25, 12 26, 8 28" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <img
                            src="{{ asset('images/art/burst-check.png') }}"
                            alt=""
                            width="347"
                            height="360"
                            class="hero-burst-icon w-16 lg:w-20 xl:w-[92px] h-auto rotate-[20deg]"
                        >
                    </div>

                    {{-- Bottom-Right: Blue DOC leaping lower-right --}}
                    <div class="hidden md:flex items-center pointer-events-none select-none absolute md:-right-4 lg:-right-16 xl:-right-28 bottom-0 lg:-bottom-3" aria-hidden="true">
                        <svg class="w-8 h-7 -mr-1 -mt-5 text-[#2563EB]/45 -rotate-[16deg]" viewBox="0 0 36 28" fill="none">
                            <path d="M32 18 C 23 15, 14 14, 5 15" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M27 10 C 20 8, 13 8, 7 9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <img
                            src="{{ asset('images/art/burst-doc.png') }}"
                            alt=""
                            width="308"
                            height="360"
                            class="hero-burst-icon w-14 lg:w-[74px] xl:w-[82px] h-auto rotate-[16deg]"
                        >
                    </div>

                    {{-- Mobile Compact Burst Fan (zero text overlap on narrow screens) --}}
                    <div class="flex md:hidden items-center justify-center gap-3 mb-5" aria-hidden="true">
                        <img src="{{ asset('images/art/burst-pdf.png') }}" alt="" width="249" height="360" class="w-11 h-auto -rotate-12 drop-shadow-md">
                        <img src="{{ asset('images/art/burst-csv.png') }}" alt="" width="325" height="360" class="w-11 h-auto -rotate-6 -translate-y-1 drop-shadow-md">
                        <img src="{{ asset('images/art/burst-doc.png') }}" alt="" width="308" height="360" class="w-11 h-auto rotate-6 -translate-y-1 drop-shadow-md">
                        <img src="{{ asset('images/art/burst-check.png') }}" alt="" width="347" height="360" class="w-11 h-auto rotate-12 drop-shadow-md">
                    </div>

                    <h1 class="relative z-10 font-heading text-3xl sm:text-5xl lg:text-[54px] font-extrabold leading-[1.12] text-ink">
                        Pustaka bahan ajar siap pakai
                        <span class="block">untuk kelas yang lebih hidup</span>
                    </h1>

                    <p class="relative z-10 mt-5 text-sm sm:text-base text-ink-muted leading-relaxed max-w-xl mx-auto">
                        Temukan koleksi bahan ajar pilihan dalam format PDF, PPTX, Video, dan Audio. Lihat dulu cuplikan 1 sampai 2 halaman sebelum membeli, bayar praktis tanpa perlu login, dan file langsung otomatis terunduh setelah terverifikasi.
                    </p>

                    <div class="relative z-10 mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <a href="#katalog" class="btn-butter w-full sm:w-auto">
                            <span>Cari Bahan Ajar</span>
                        </a>
                        <a href="#cara-beli" class="btn-white w-full sm:w-auto">
                            <span>Cara Membeli</span>
                        </a>
                    </div>
                </div>

                {{-- Elevated White Workspace Window featuring Studio 3D Frosted Glass Folder --}}
                <div class="relative mt-12 sm:mt-16 max-w-4xl mx-auto">
                    <div class="rounded-[24px] bg-white border border-gray-200/85 shadow-mockup overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 bg-[#FCFCFB]">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-md bg-periwinkle-soft inline-grid grid-cols-2 gap-0.5 p-1" aria-hidden="true">
                                    <span class="rounded-[1px] bg-periwinkle"></span>
                                    <span class="rounded-[1px] bg-periwinkle/50"></span>
                                    <span class="rounded-[1px] bg-periwinkle/50"></span>
                                    <span class="rounded-[1px] bg-periwinkle"></span>
                                </span>
                                <span class="font-heading text-xs font-extrabold text-ink">Pustaka Bahan Ajar</span>
                            </div>

                            <div class="hidden sm:flex items-center gap-1.5 text-xs font-medium text-ink-muted">
                                <button type="button" @click="jumpToFormat('pdf')" class="px-2.5 py-1 rounded-full bg-periwinkle-soft text-[#5B4BD6] font-semibold">PDF</button>
                                <button type="button" @click="jumpToFormat('pptx')" class="px-2.5 py-1 rounded-full hover:bg-warmcard">PPTX</button>
                                <button type="button" @click="jumpToFormat('video')" class="px-2.5 py-1 rounded-full hover:bg-warmcard">Video</button>
                                <button type="button" @click="jumpToFormat('audio')" class="px-2.5 py-1 rounded-full hover:bg-warmcard">Audio</button>
                            </div>

                            <a href="#katalog" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-ink text-white text-[11px] font-semibold hover:bg-gray-800 transition-colors">
                                <x-icon name="eye" class="w-3.5 h-3.5" />
                                <span>{{ $totalPublished }} Modul Aktif</span>
                            </a>
                        </div>

                        <div class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-12 gap-5 bg-white items-center">
                            {{-- Left: Real Studio 3D Frosted Document Folder (Image 2 Recreation) --}}
                            <div class="md:col-span-5 rounded-2xl bg-white border border-gray-100 p-4 flex flex-col items-center justify-center text-center">
                                <x-doc-folder-visual
                                    label="Pustaka Bahan Ajar"
                                    :count-text="$totalPublished . ' item aktif'"
                                />
                                <p class="mt-2 text-xs text-ink-muted leading-relaxed max-w-[230px]">
                                    Koleksi bahan ajar pilihan siap unduh, lengkap dengan pratinjau 1-2 halaman.
                                </p>
                            </div>

                            {{-- Right: Live Clickable Module Preview Rows --}}
                            <div class="md:col-span-7 space-y-2.5">
                                <div class="flex items-center justify-between px-1">
                                    <span class="text-xs font-bold text-ink">Bahan Ajar Terbaru di Katalog</span>
                                    <a href="#katalog" class="text-xs font-semibold text-periwinkle-dark hover:underline">Lihat semua</a>
                                </div>

                                @forelse ($heroModules as $item)
                                    <a href="{{ route('modules.show', $item->slug) }}" class="group flex items-center justify-between gap-3 rounded-2xl border border-gray-100 bg-[#FCFCFB] hover:bg-warmcard/70 hover:border-gray-200 p-3.5 transition-all">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <x-format-badge :format="$item->format" class="shrink-0" />
                                            <div class="min-w-0">
                                                <div class="text-sm font-bold text-ink truncate group-hover:text-periwinkle-dark transition-colors">
                                                    {{ $item->title }}
                                                </div>
                                                <div class="text-xs text-ink-muted truncate">
                                                    {{ $item->preview_pages_info ?: 'Pratinjau showcase tersedia' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="text-xs font-extrabold text-ink tabular-nums">{{ $item->formattedPrice() }}</span>
                                            <x-icon name="chevron-right" class="w-4 h-4 text-ink-subtle group-hover:text-ink btn-icon-nudge" />
                                        </div>
                                    </a>
                                @empty
                                    <div class="rounded-2xl border border-dashed border-gray-200 p-6 text-center text-xs text-ink-muted">
                                        Belum ada modul yang dipublikasikan.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- =====================================================================
             SECTION 2: INTERACTIVE CATALOG IN TASKHUB WARM 3-COLUMN CARDS (#F7F5F0)
             ===================================================================== --}}
        <section id="katalog" class="bg-white py-14 sm:py-20">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto" data-reveal>
                    <h2 class="font-heading text-2xl sm:text-4xl font-extrabold text-ink">
                        Katalog modul ajar siap pakai
                    </h2>
                    <p class="mt-2.5 text-sm sm:text-base text-ink-muted">
                        Saring berdasarkan format media atau cari topik pelajaran untuk membuka showcase pratinjau.
                    </p>
                </div>

                {{-- Filter Pills + Live Search Toolbar --}}
                <div class="mt-8 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4" data-reveal data-reveal-delay="70">
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2" role="tablist" aria-label="Filter format modul">
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(format === 'all').toString()"
                            @click="selectFormat('all')"
                            :class="format === 'all' ? 'filter-pill filter-pill-active' : 'filter-pill filter-pill-idle'"
                        >
                            <x-icon name="folder" class="w-4 h-4" />
                            <span>Semua Format</span>
                        </button>
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(format === 'pdf').toString()"
                            @click="selectFormat('pdf')"
                            :class="format === 'pdf' ? 'filter-pill filter-pill-active' : 'filter-pill filter-pill-idle'"
                        >
                            <x-icon name="pdf" class="w-4 h-4" />
                            <span>PDF</span>
                        </button>
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(format === 'pptx').toString()"
                            @click="selectFormat('pptx')"
                            :class="format === 'pptx' ? 'filter-pill filter-pill-active' : 'filter-pill filter-pill-idle'"
                        >
                            <x-icon name="pptx" class="w-4 h-4" />
                            <span>PPTX</span>
                        </button>
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(format === 'video').toString()"
                            @click="selectFormat('video')"
                            :class="format === 'video' ? 'filter-pill filter-pill-active' : 'filter-pill filter-pill-idle'"
                        >
                            <x-icon name="video" class="w-4 h-4" />
                            <span>Video</span>
                        </button>
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(format === 'audio').toString()"
                            @click="selectFormat('audio')"
                            :class="format === 'audio' ? 'filter-pill filter-pill-active' : 'filter-pill filter-pill-idle'"
                        >
                            <x-icon name="audio" class="w-4 h-4" />
                            <span>Audio</span>
                        </button>
                    </div>

                    <div class="w-full lg:w-[310px]">
                        <label for="catalog-search" class="sr-only">Cari judul atau mata pelajaran modul</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-ink-subtle">
                                <x-icon name="search" class="w-4 h-4" />
                            </span>
                            <input
                                id="catalog-search"
                                type="search"
                                x-model="query"
                                @input.debounce.300ms="fetchCatalog()"
                                placeholder="Cari judul atau mata pelajaran..."
                                class="field-input !pl-10 !pr-10 !rounded-full !bg-warmcard/70"
                            >
                            <button
                                type="button"
                                x-show="query.length > 0"
                                x-cloak
                                @click="query = ''; fetchCatalog()"
                                aria-label="Hapus kata pencarian"
                                class="absolute inset-y-0 right-2 inline-flex items-center justify-center w-8 h-8 my-auto rounded-full text-ink-subtle hover:text-ink hover:bg-gray-200/70"
                            >
                                <x-icon name="close" class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Skeleton Loading State --}}
                <div
                    x-show="loading"
                    x-cloak
                    role="status"
                    aria-busy="true"
                    aria-label="Memuat daftar modul ajar"
                    class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
                >
                    @for ($i = 0; $i < 3; $i++)
                        <div class="rounded-[24px] bg-warmcard border border-warmcard-border p-5 space-y-4">
                            <div class="skeleton-box h-9 w-9 rounded-xl"></div>
                            <div class="space-y-2">
                                <div class="skeleton-box h-5 w-11/12 rounded"></div>
                                <div class="skeleton-box h-3.5 w-4/5 rounded"></div>
                            </div>
                            <div class="rounded-[18px] bg-white p-4 space-y-3 border border-gray-100">
                                <div class="skeleton-box aspect-[16/9] w-full rounded-xl"></div>
                                <div class="flex justify-between items-center">
                                    <div class="skeleton-box h-5 w-20 rounded"></div>
                                    <div class="skeleton-box h-9 w-28 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>

                {{-- Error State --}}
                <div x-show="!loading && error" x-cloak role="alert" class="mt-8 rounded-[24px] border border-red-200 bg-red-50/70 p-8 text-center">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-white text-red-700 border border-red-200 flex items-center justify-center">
                        <x-icon name="alert" class="w-6 h-6" />
                    </div>
                    <h3 class="mt-4 font-heading text-base font-bold text-ink">Gagal memuat katalog modul</h3>
                    <p class="mt-1 text-sm text-ink-muted" x-text="error"></p>
                    <button type="button" @click="fetchCatalog()" class="mt-5 btn-dark">
                        <span>Coba Muat Ulang</span>
                    </button>
                </div>

                {{-- Empty State --}}
                <div x-show="!loading && !error && items.length === 0" x-cloak role="status" class="mt-8 rounded-[24px] bg-warmcard border border-warmcard-border p-10 text-center">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-white border border-gray-200 text-periwinkle-dark flex items-center justify-center shadow-sm">
                        <x-icon name="folder" class="w-6 h-6" />
                    </div>
                    <h3 class="mt-4 font-heading text-base font-bold text-ink">Belum ada modul yang cocok</h3>
                    <p class="mt-1.5 text-sm text-ink-muted max-w-md mx-auto">
                        Ubah kata kunci pencarian atau pilih format media lain untuk melihat modul ajar yang tersedia.
                    </p>
                    <button type="button" @click="resetFilters()" class="mt-5 btn-white">
                        <span>Tampilkan Semua Format</span>
                    </button>
                </div>

                {{-- Populated TaskHub 3-Col Warm Cards Grid --}}
                <div x-show="!loading && !error && items.length > 0" class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <template x-for="item in items" :key="item.id">
                        <article class="taskhub-card flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span
                                        class="w-10 h-10 rounded-xl inline-flex items-center justify-center shadow-sm"
                                        :class="formatIconTileClass(item.format)"
                                    >
                                        <template x-if="item.format === 'pdf'"><x-icon name="pdf" class="w-5 h-5" /></template>
                                        <template x-if="item.format === 'pptx'"><x-icon name="pptx" class="w-5 h-5" /></template>
                                        <template x-if="item.format === 'video'"><x-icon name="video" class="w-5 h-5" /></template>
                                        <template x-if="item.format === 'audio'"><x-icon name="audio" class="w-5 h-5" /></template>
                                    </span>

                                    <span x-show="item.subject" class="px-2.5 py-1 rounded-full bg-white border border-gray-200/80 text-xs font-medium text-ink-muted truncate" x-text="item.subject"></span>
                                </div>

                                <a :href="item.detail_url" class="block mt-4">
                                    <h3 class="font-heading text-base sm:text-lg font-bold text-ink leading-snug group-hover:text-periwinkle-dark transition-colors line-clamp-2" x-text="item.title"></h3>
                                    <p class="mt-2 text-xs sm:text-sm text-ink-muted line-clamp-2 leading-relaxed" x-text="item.description"></p>
                                </a>
                            </div>

                            <div class="mt-5 rounded-[18px] bg-white border border-gray-100 p-3.5 shadow-sm">
                                <a :href="item.detail_url" class="block">
                                    <div
                                        class="aspect-[16/9] w-full rounded-xl overflow-hidden flex flex-col items-center justify-center relative"
                                        :class="formatPreviewTintClass(item.format)"
                                    >
                                        <template x-if="item.thumbnail_url">
                                            <img
                                                :src="item.thumbnail_url"
                                                :alt="'Sampul ' + item.title"
                                                width="480"
                                                height="270"
                                                loading="lazy"
                                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                            >
                                        </template>
                                        <template x-if="!item.thumbnail_url">
                                            <div class="text-center px-4">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white text-xs font-bold shadow-sm">
                                                    <span x-text="item.format_label"></span>
                                                </span>
                                                <p class="mt-2 text-xs font-semibold opacity-90 line-clamp-1" x-text="item.preview_pages_info || ('Pratinjau ' + item.format_label)"></p>
                                            </div>
                                        </template>
                                    </div>
                                </a>

                                <div class="mt-3.5 pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                                    <div>
                                        <div class="text-[11px] text-ink-muted">Akses penuh</div>
                                        <div class="font-heading text-base font-extrabold text-ink tabular-nums" x-text="item.formatted_price"></div>
                                    </div>
                                    <a :href="item.detail_url" class="btn-dark !min-h-[38px] !px-4 !text-xs">
                                        <span>Showcase</span>
                                        <x-icon name="chevron-right" class="w-3.5 h-3.5 btn-icon-nudge" />
                                    </a>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>
            </div>
        </section>

        {{-- =====================================================================
             SECTION 3 (REF IMAGE 4): 3D ORBITAL STUDY OBJECTS RING — "PILIH FORMAT BELAJARMU!"
             ===================================================================== --}}
        <section class="bg-white py-12 sm:py-16">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div data-reveal class="relative flex flex-col items-center justify-center">
                    {{-- 16:9 Studio 3D Orbital Objects Ring (Image 4 Recreation) --}}
                    <img
                        src="{{ asset('images/art/orbit-study-3d.jpg') }}"
                        alt="Ilustrasi 3D ragam media dokumen modul ajar PDF, PPTX, Video, dan Audio"
                        width="1344"
                        height="756"
                        loading="lazy"
                        class="w-full h-auto rounded-3xl select-none"
                    >

                    {{-- Centered Headline & Interactive Format Picker Sitting Cleanly Inside the Pure-White Ring Center --}}
                    <div class="mt-4 md:mt-0 md:absolute md:inset-0 flex flex-col items-center justify-center text-center px-4">
                        <h2 class="font-heading text-3xl sm:text-4xl lg:text-[46px] font-extrabold tracking-[-0.03em] leading-[1.08] text-ink">
                            Pilih Format
                            <span class="block text-[#1565E8]">Belajarmu!</span>
                        </h2>
                        <p class="mt-2.5 text-xs sm:text-sm text-ink-muted max-w-xs">
                            Satu ruang untuk dokumen PDF, slide PPTX, video ajar, dan audio materi.
                        </p>
                        <div class="mt-4 flex flex-wrap items-center justify-center gap-2 max-w-sm">
                            <button type="button" @click="jumpToFormat('pdf')" class="px-3.5 py-1.5 rounded-full bg-periwinkle text-white text-xs font-bold shadow-sm hover:-translate-y-0.5 transition-transform">PDF</button>
                            <button type="button" @click="jumpToFormat('pptx')" class="px-3.5 py-1.5 rounded-full bg-butter text-ink text-xs font-bold shadow-sm hover:-translate-y-0.5 transition-transform">PPTX</button>
                            <button type="button" @click="jumpToFormat('video')" class="px-3.5 py-1.5 rounded-full bg-freshlime text-ink text-xs font-bold shadow-sm hover:-translate-y-0.5 transition-transform">Video</button>
                            <button type="button" @click="jumpToFormat('audio')" class="px-3.5 py-1.5 rounded-full bg-ink text-white text-xs font-bold shadow-sm hover:-translate-y-0.5 transition-transform">Audio</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- =====================================================================
             SECTION 4 (REF IMAGE 1): INTERACTIVE PINNED COBALT-BLUE SHOWCASE BOARD (#fitur)
             ===================================================================== --}}
        <section id="fitur" class="studio-grid-fade py-16 sm:py-24">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto" data-reveal>
                    <h2 class="font-heading text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-ink leading-tight">
                        Apa yang Bisa <span class="text-[#1565E8] italic font-extrabold">Anda</span> Temukan:
                    </h2>
                    <p class="mt-2.5 text-sm sm:text-base text-ink-muted">
                        Setiap kartu papan showcase terhubung langsung ke fitur katalog, pratinjau, dan pembayaran aman.
                    </p>
                </div>

                {{-- Staggered 5-Card Cobalt Board Connected by Sweeping Curved Ink String (Direct Ref Image 1) --}}
                <div class="relative mt-14">
                    {{-- Sweeping Curved String Connecting the 5 Blue Pushpins on Desktop --}}
                    <svg class="pointer-events-none hidden lg:block absolute inset-0 w-full h-full text-ink/75 z-10" viewBox="0 0 1120 620" preserveAspectRatio="none" fill="none" aria-hidden="true">
                        <path d="M185 32 C 320 -18, 460 -12, 560 72 C 670 6, 815 -14, 935 34" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M560 72 C 585 180, 665 275, 765 342 C 605 318, 460 310, 345 346" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>

                    {{-- Top Row: 3 Pinned Cobalt Cards --}}
                    <div class="relative z-20 grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10 items-start">
                        {{-- Pin Card 1: Modul PDF --}}
                        <button type="button" @click="jumpToFormat('pdf')" style="--pin-rot: -4deg;" class="pinned-card relative text-left w-full pt-4">
                            <x-pushpin class="w-10 h-10 absolute -top-5 left-1/2 -translate-x-1/2 z-30" />
                            <div class="rounded-[16px] bg-white text-ink p-4 space-y-2.5 shadow-inner">
                                <div class="flex items-center justify-between">
                                    <span class="px-2 py-0.5 rounded-md bg-periwinkle-soft text-[#5B4BD6] text-[10px] font-bold">PDF 1-2 HAL</span>
                                    <x-icon name="pdf" class="w-4 h-4 text-[#1565E8]" />
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="rounded-lg bg-warmcard p-2.5 space-y-1.5">
                                        <div class="h-1.5 w-10 rounded bg-[#1565E8]/40"></div>
                                        <div class="h-1.5 w-full rounded bg-gray-300"></div>
                                        <div class="h-1.5 w-4/5 rounded bg-gray-200"></div>
                                    </div>
                                    <div class="rounded-lg bg-butter-soft p-2.5 space-y-1.5">
                                        <div class="h-1.5 w-8 rounded bg-[#926200]/45"></div>
                                        <div class="h-1.5 w-full rounded bg-butter"></div>
                                        <div class="h-1.5 w-3/4 rounded bg-butter/60"></div>
                                    </div>
                                </div>
                                <p class="text-[11px] text-ink-muted leading-relaxed">
                                    LKPD, rubrik asesmen, dan panduan ajar dengan pratinjau langsung di browser.
                                </p>
                            </div>
                            <div class="px-2 pt-3 pb-1 flex items-center justify-between">
                                <span class="font-heading text-base font-extrabold text-white">Modul PDF</span>
                                <x-icon name="chevron-right" class="w-4 h-4 text-white/90" />
                            </div>
                        </button>

                        {{-- Pin Card 2: Slide PPTX (slightly dropped middle card like Image 1!) --}}
                        <button type="button" @click="jumpToFormat('pptx')" style="--pin-rot: 2deg;" class="pinned-card relative text-left w-full pt-4 md:mt-8">
                            <x-pushpin class="w-10 h-10 absolute -top-5 left-1/2 -translate-x-1/2 z-30" />
                            <div class="rounded-[16px] bg-white text-ink p-4 space-y-2.5 shadow-inner">
                                <div class="flex items-center justify-between">
                                    <span class="px-2 py-0.5 rounded-md bg-butter-soft text-[#926200] text-[10px] font-bold">SLIDE DECK</span>
                                    <x-icon name="pptx" class="w-4 h-4 text-[#B45309]" />
                                </div>
                                <div class="rounded-xl bg-gradient-to-br from-butter-soft to-warmcard p-3 border border-butter/60">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-md bg-butter text-ink inline-flex items-center justify-center"><x-icon name="pptx" class="w-3.5 h-3.5" /></span>
                                        <div class="space-y-1 flex-1">
                                            <div class="h-1.5 w-20 rounded bg-ink/70"></div>
                                            <div class="h-1.5 w-14 rounded bg-ink/25"></div>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-[11px] text-ink-muted leading-relaxed">
                                    Slide presentasi kelas siap ubah untuk sesi tatap muka maupun pembelajaran daring.
                                </p>
                            </div>
                            <div class="px-2 pt-3 pb-1 flex items-center justify-between">
                                <span class="font-heading text-base font-extrabold text-white">Slide PPTX</span>
                                <x-icon name="chevron-right" class="w-4 h-4 text-white/90" />
                            </div>
                        </button>

                        {{-- Pin Card 3: Video Ajar --}}
                        <button type="button" @click="jumpToFormat('video')" style="--pin-rot: 4deg;" class="pinned-card relative text-left w-full pt-4">
                            <x-pushpin class="w-10 h-10 absolute -top-5 left-1/2 -translate-x-1/2 z-30" />
                            <div class="rounded-[16px] bg-white text-ink p-4 space-y-2.5 shadow-inner">
                                <div class="flex items-center justify-between">
                                    <span class="px-2 py-0.5 rounded-md bg-freshlime-soft text-[#2B6600] text-[10px] font-bold">TEASER VIDEO</span>
                                    <x-icon name="video" class="w-4 h-4 text-[#15803D]" />
                                </div>
                                <div class="rounded-xl bg-ink text-white p-3 flex items-center justify-between">
                                    <span class="text-[11px] font-semibold">Cuplikan Demonstrasi</span>
                                    <span class="w-7 h-7 rounded-full bg-freshlime text-ink inline-flex items-center justify-center"><x-icon name="video" class="w-3.5 h-3.5" /></span>
                                </div>
                                <p class="text-[11px] text-ink-muted leading-relaxed">
                                    Rekaman simulasi dan pembahasan soal dengan pemutar teaser terkontrol.
                                </p>
                            </div>
                            <div class="px-2 pt-3 pb-1 flex items-center justify-between">
                                <span class="font-heading text-base font-extrabold text-white">Video Ajar</span>
                                <x-icon name="chevron-right" class="w-4 h-4 text-white/90" />
                            </div>
                        </button>
                    </div>

                    {{-- Bottom Row: 2 Centered Pinned Cobalt Cards (Exact 3+2 Image 1 Composition) --}}
                    <div class="relative z-20 mt-8 lg:mt-10 max-w-3xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                        {{-- Pin Card 4: Audio Materi --}}
                        <button type="button" @click="jumpToFormat('audio')" style="--pin-rot: -3deg;" class="pinned-card relative text-left w-full pt-4">
                            <x-pushpin class="w-10 h-10 absolute -top-5 left-1/2 -translate-x-1/2 z-30" />
                            <div class="rounded-[16px] bg-white text-ink p-4 space-y-2.5 shadow-inner">
                                <div class="flex items-center justify-between">
                                    <span class="px-2 py-0.5 rounded-md bg-[#EEF6FF] text-[#1D4ED8] text-[10px] font-bold">AUDIO MP3</span>
                                    <x-icon name="audio" class="w-4 h-4 text-[#1D4ED8]" />
                                </div>
                                <div class="rounded-xl bg-periwinkle-soft p-3 flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-full bg-periwinkle text-white inline-flex items-center justify-center shrink-0"><x-icon name="audio" class="w-3.5 h-3.5" /></span>
                                    <div class="flex-1 flex items-center gap-1 h-5" aria-hidden="true">
                                        <span class="w-1 h-2 rounded-full bg-periwinkle"></span>
                                        <span class="w-1 h-4 rounded-full bg-periwinkle"></span>
                                        <span class="w-1 h-3 rounded-full bg-periwinkle/70"></span>
                                        <span class="w-1 h-5 rounded-full bg-periwinkle"></span>
                                        <span class="w-1 h-2.5 rounded-full bg-periwinkle/60"></span>
                                        <span class="w-1 h-4 rounded-full bg-periwinkle"></span>
                                        <span class="w-1 h-3 rounded-full bg-periwinkle/70"></span>
                                    </div>
                                </div>
                                <p class="text-[11px] text-ink-muted leading-relaxed">
                                    Latihan menyimak dan panduan suara jernih beserta transkrip lengkap.
                                </p>
                            </div>
                            <div class="px-2 pt-3 pb-1 flex items-center justify-between">
                                <span class="font-heading text-base font-extrabold text-white">Audio Materi</span>
                                <x-icon name="chevron-right" class="w-4 h-4 text-white/90" />
                            </div>
                        </button>

                        {{-- Pin Card 5: QRIS, WhatsApp & Akses Privat --}}
                        <a href="#cara-beli" style="--pin-rot: 3deg;" class="pinned-card relative block text-left w-full pt-4">
                            <x-pushpin class="w-10 h-10 absolute -top-5 left-1/2 -translate-x-1/2 z-30" />
                            <div class="rounded-[16px] bg-white text-ink p-4 space-y-2.5 shadow-inner">
                                <div class="flex items-center justify-between">
                                    <span class="px-2 py-0.5 rounded-md bg-freshlime text-ink text-[10px] font-bold">QRIS + WA</span>
                                    <x-icon name="whatsapp" class="w-4 h-4 text-[#15803D]" />
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-[11px] font-semibold">
                                    <div class="rounded-lg bg-warmcard p-2 flex items-center gap-1.5">
                                        <x-icon name="qris" class="w-3.5 h-3.5 text-periwinkle-dark shrink-0" />
                                        <span>QRIS / Bank</span>
                                    </div>
                                    <div class="rounded-lg bg-[#E8F5E9] text-[#15803D] p-2 flex items-center gap-1.5">
                                        <x-icon name="shield-lock" class="w-3.5 h-3.5 shrink-0" />
                                        <span>Link 5 Menit</span>
                                    </div>
                                </div>
                                <p class="text-[11px] text-ink-muted leading-relaxed">
                                    Konfirmasi bukti pembayaran via WhatsApp, lalu Admin membuka tautan penuh privat.
                                </p>
                            </div>
                            <div class="px-2 pt-3 pb-1 flex items-center justify-between">
                                <span class="font-heading text-base font-extrabold text-white">QRIS & Akses Privat</span>
                                <x-icon name="chevron-right" class="w-4 h-4 text-white/90" />
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- =====================================================================
             SECTION 5 (REF IMAGE 3): ALUR PEMBELIAN & KEMUDAHAN AKSES (#cara-beli)
             ===================================================================== --}}
        <section id="cara-beli" class="bg-white py-14 sm:py-20">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto" data-reveal>
                    <h2 class="font-heading text-2xl sm:text-4xl font-extrabold text-ink">
                        Belanja modul ajar mudah, cepat, dan nyaman
                    </h2>
                    <p class="mt-2.5 text-sm sm:text-base text-ink-muted">
                        Mulai dari melihat pratinjau contoh halaman, pembayaran QRIS atau transfer, hingga menerima tautan penuh di WhatsApp dan akun Anda.
                    </p>
                </div>

                <div data-reveal class="mt-10 rounded-[28px] bg-periwinkle text-white p-7 sm:p-10 shadow-soft overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-6 space-y-5">
                            <h3 class="font-heading text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                                Tinjau dulu, beli saat sudah cocok
                            </h3>
                            <p class="text-sm text-white/90 leading-relaxed">
                                Setiap modul ajar dilengkapi contoh 1 sampai 2 halaman atau cuplikan media agar Anda dapat memastikan kesesuaian materi sebelum melakukan pembayaran.
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                                <div class="flex items-start gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-butter text-ink inline-flex items-center justify-center shrink-0 mt-0.5">
                                        <x-icon name="qris" class="w-4 h-4" />
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold text-white">QRIS & Transfer Bank</div>
                                        <p class="mt-0.5 text-xs text-white/85">Pilih metode bayar paling praktis dengan kode pesanan otomatis.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-freshlime text-ink inline-flex items-center justify-center shrink-0 mt-0.5">
                                        <x-icon name="whatsapp" class="w-4 h-4" />
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold text-white">Konfirmasi via WhatsApp</div>
                                        <p class="mt-0.5 text-xs text-white/85">Detail pesanan otomatis terisi, tinggal kirim bukti pembayaran.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-white text-ink p-4 sm:p-5 shadow-md flex items-center gap-4">
                                <div class="font-heading text-xl sm:text-2xl font-extrabold text-ink whitespace-nowrap">Siap Pakai</div>
                                <p class="text-xs text-ink-muted leading-relaxed">
                                    Setelah pembayaran terverifikasi, Admin mengirimkan tautan modul penuh lewat WhatsApp sekaligus membukanya di halaman Modul Saya.
                                </p>
                            </div>
                        </div>

                        {{-- Right Elevated Panel Featuring Studio 3D Purple Clay Illustration (Image 3) --}}
                        <div class="lg:col-span-6">
                            <div class="rounded-[24px] bg-white text-ink p-5 sm:p-6 shadow-mockup border border-white/60 space-y-4">
                                <div class="flex flex-col sm:flex-row items-center gap-4 border-b border-gray-100 pb-4">
                                    <x-clay-roles-visual class="w-28 h-28 shrink-0" />
                                    <div class="text-center sm:text-left">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-freshlime text-ink text-[11px] font-bold">Untuk Pengajar & Pelajar</span>
                                        <h4 class="mt-1.5 font-heading text-base font-extrabold text-ink">Semua materi tersusun rapi dalam satu akun</h4>
                                        <p class="mt-1 text-xs text-ink-muted leading-relaxed">
                                            Riwayat pesanan dan modul yang sudah Anda miliki selalu tersimpan rapi agar mudah dibuka kembali kapan saja.
                                        </p>
                                    </div>
                                </div>

                                <div class="space-y-2.5">
                                    <div class="rounded-xl bg-warmcard p-3.5 flex items-center justify-between gap-3">
                                        <div>
                                            <div class="text-xs font-bold text-ink">Pratinjau Showcase 1-2 Halaman</div>
                                            <div class="text-[11px] text-ink-muted">Lihat contoh isi PDF, slide PPTX, video, atau audio sebelum memesan.</div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-lg bg-white border border-gray-200 text-[11px] font-semibold text-ink shrink-0">Terbuka</span>
                                    </div>

                                    <div class="rounded-xl bg-periwinkle-soft border border-periwinkle/25 p-3.5 flex items-center justify-between gap-3">
                                        <div>
                                            <div class="text-xs font-bold text-ink">Tautan & File Modul Lengkap</div>
                                            <div class="text-[11px] text-ink-muted">Langsung dikirim melalui WhatsApp dan aktif di menu Modul Saya setelah lunas.</div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-lg bg-periwinkle text-white text-[11px] font-semibold shrink-0">Eksklusif</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- =====================================================================
             SECTION 6: TASKHUB 2-COLUMN FAQ ACCORDION (REAL PRODUCT QUESTIONS)
             ===================================================================== --}}
        <section id="faq" class="bg-white py-14 sm:py-20">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start" x-data="{ openIdx: 0 }">
                    <div class="lg:col-span-4" data-reveal>
                        <h2 class="font-heading text-2xl sm:text-4xl font-extrabold text-ink leading-tight">
                            Pertanyaan yang sering ditanyakan
                        </h2>
                        <p class="mt-3 text-sm text-ink-muted leading-relaxed">
                            Ringkasan jawaban mengenai pratinjau modul ajar, metode pembayaran, dan cara menerima berkas penuh.
                        </p>
                    </div>

                    @php
                        $faqs = [
                            [
                                'q' => 'Bagaimana cara melihat isi modul sebelum membeli?',
                                'a' => 'Klik kartu modul mana saja di katalog untuk membuka halaman Showcase. Anda dapat memeriksa pratinjau 1 sampai 2 halaman PDF atau cuplikan media yang diunggah Admin secara langsung sebelum membuat pesanan.',
                            ],
                            [
                                'q' => 'Metode pembayaran apa saja yang didukung?',
                                'a' => 'Anda dapat membayar melalui QRIS, transfer rekening bank, atau metode lain yang diatur oleh Admin. Setelah membuat pesanan, halaman pembayaran menampilkan kode pesanan unik beserta tombol Konfirmasi via WhatsApp.',
                            ],
                            [
                                'q' => 'Bagaimana saya menerima tautan penuh setelah membayar?',
                                'a' => 'Kirim bukti transfer melalui tombol Konfirmasi via WhatsApp. Setelah mutasi diperiksa, Admin mengirimkan tautan penuh di WhatsApp sekaligus menandai pesanan Lunas agar tautan dan unduhan aman juga terbuka di menu Modul Saya.',
                            ],
                            [
                                'q' => 'Apakah modul yang sudah saya beli aman dan bisa diakses kembali?',
                                'a' => 'Ya. Setiap tautan dan berkas modul penuh hanya terbuka untuk akun Anda setelah pembayaran terverifikasi Lunas oleh Admin, sehingga Anda dapat mengaksesnya kembali dengan tenang di halaman Modul Saya.',
                            ],
                        ];
                    @endphp

                    <div class="lg:col-span-8 space-y-3" data-reveal data-reveal-delay="80">
                        @foreach ($faqs as $idx => $faq)
                            <div
                                class="rounded-2xl border bg-white transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
                                :class="openIdx === {{ $idx }} ? 'border-periwinkle/35 shadow-soft' : 'border-gray-200/85 hover:border-gray-300'"
                            >
                                <button
                                    type="button"
                                    @click="openIdx = openIdx === {{ $idx }} ? null : {{ $idx }}"
                                    :aria-expanded="(openIdx === {{ $idx }}).toString()"
                                    class="w-full px-5 sm:px-6 py-4 min-h-[56px] flex items-center justify-between gap-4 text-left group"
                                >
                                    <span class="font-heading text-sm sm:text-base font-bold text-ink group-hover:text-periwinkle-dark transition-colors duration-200">{{ $faq['q'] }}</span>
                                    <span
                                        class="w-7 h-7 rounded-full inline-flex items-center justify-center shrink-0 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
                                        :class="openIdx === {{ $idx }} ? 'rotate-45 bg-ink text-white' : 'bg-warmcard text-ink group-hover:bg-periwinkle-soft group-hover:text-periwinkle-dark'"
                                    >
                                        <x-icon name="plus" class="w-4 h-4" />
                                    </span>
                                </button>
                                <div
                                    class="grid transition-[grid-template-rows,opacity] duration-[420ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                    :class="openIdx === {{ $idx }} ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                                >
                                    <div class="overflow-hidden">
                                        <div class="px-5 sm:px-6 pb-5 text-sm text-ink-muted leading-relaxed">
                                            {{ $faq['a'] }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- =====================================================================
             SECTION 7: BUTTER-YELLOW PRE-FOOTER CTA OVERLAPPING LIGHT WARM FOOTER
             ===================================================================== --}}
        <section class="pt-6 pb-10 bg-gradient-to-b from-white from-50% to-warmcard to-50%">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div data-reveal class="rounded-[28px] bg-butter p-7 sm:p-10 lg:p-12 shadow-soft-hover">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-7">
                            <h2 class="font-heading text-2xl sm:text-4xl font-extrabold text-ink leading-tight">
                                Siap jelajahi & miliki bahan ajar pilihan Anda?
                            </h2>
                            <p class="mt-3 text-sm sm:text-base text-ink/80 max-w-xl leading-relaxed">
                                Periksa showcase 1 sampai 2 halaman terlebih dahulu, lalu selesaikan pembayaran QRIS atau transfer dengan konfirmasi cepat ke WhatsApp Admin.
                            </p>
                            <div class="mt-6 flex flex-wrap items-center gap-3">
                                <a href="#katalog" class="btn-dark">
                                    <span>Buka Katalog Modul</span>
                                </a>
                                @auth
                                    <a href="{{ route('orders.my-modules') }}" class="btn-white">
                                        <span>Lihat Modul Saya</span>
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="btn-white">
                                        <span>Daftar Akun Gratis</span>
                                    </a>
                                @endauth
                            </div>
                        </div>

                        <div class="lg:col-span-5 grid grid-cols-2 gap-3.5">
                            <div class="rounded-2xl bg-white p-4 shadow-sm">
                                <span class="w-8 h-8 rounded-lg bg-periwinkle-soft text-periwinkle-dark inline-flex items-center justify-center">
                                    <x-icon name="folder" class="w-4 h-4" />
                                </span>
                                <div class="mt-3 font-heading text-xl font-extrabold text-ink tabular-nums">{{ $totalPublished }} Modul</div>
                                <div class="text-xs text-ink-muted mt-0.5">Tersedia di katalog</div>
                            </div>
                            <div class="rounded-2xl bg-white p-4 shadow-sm">
                                <span class="w-8 h-8 rounded-lg bg-freshlime-soft text-[#2B6600] inline-flex items-center justify-center">
                                    <x-icon name="shield-lock" class="w-4 h-4" />
                                </span>
                                <div class="mt-3 font-heading text-xl font-extrabold text-ink">100% Privat</div>
                                <div class="text-xs text-ink-muted mt-0.5">Aset penuh terkunci</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        function catalogBrowser(config) {
            return {
                endpoint: config.endpoint,
                items: config.initialItems || [],
                format: config.initialFormat || 'all',
                query: config.initialQuery || '',
                loading: false,
                error: '',
                abortController: null,

                selectFormat(nextFormat) {
                    if (this.format === nextFormat && !this.error) return;
                    this.format = nextFormat;
                    this.fetchCatalog();
                },

                jumpToFormat(nextFormat) {
                    this.format = nextFormat;
                    this.fetchCatalog();
                    const el = document.getElementById('katalog');
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                },

                resetFilters() {
                    this.format = 'all';
                    this.query = '';
                    this.fetchCatalog();
                },

                async fetchCatalog() {
                    if (this.abortController) {
                        this.abortController.abort();
                    }
                    this.abortController = new AbortController();
                    this.loading = true;
                    this.error = '';

                    const params = new URLSearchParams();
                    if (this.format !== 'all') params.set('format', this.format);
                    if (this.query.trim() !== '') params.set('q', this.query.trim());

                    try {
                        const url = params.toString() ? `${this.endpoint}?${params.toString()}` : this.endpoint;
                        const response = await fetch(url, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            signal: this.abortController.signal,
                        });

                        if (!response.ok) {
                            throw new Error('Server mengembalikan status ' + response.status);
                        }

                        const data = await response.json();
                        this.items = Array.isArray(data.items) ? data.items : [];
                    } catch (err) {
                        if (err.name === 'AbortError') return;
                        this.error = 'Koneksi terganggu saat mengambil data modul. Silakan coba lagi.';
                    } finally {
                        this.loading = false;
                    }
                },

                formatIconTileClass(fmt) {
                    const map = {
                        pdf: 'bg-periwinkle text-white',
                        pptx: 'bg-butter text-ink',
                        video: 'bg-freshlime text-ink',
                        audio: 'bg-ink text-white',
                    };
                    return map[fmt] || 'bg-white text-ink';
                },

                formatPreviewTintClass(fmt) {
                    const map = {
                        pdf: 'bg-periwinkle-soft text-[#5B4BD6]',
                        pptx: 'bg-butter-soft text-[#926200]',
                        video: 'bg-freshlime-soft text-[#2B6600]',
                        audio: 'bg-[#EEF6FF] text-[#1D4ED8]',
                    };
                    return map[fmt] || 'bg-warmcard text-ink';
                },
            };
        }
    </script>
</x-layouts.site>
