<x-layouts.site title="Kelola Modul - Admin">
    <section class="bg-warmcard/60 py-8 sm:py-14 flex-1" x-data="{ deleteTarget: null, deleteTitle: '' }" @keydown.escape.window="deleteTarget = null">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-ink">
                        Kelola Modul Ajar
                    </h1>
                    <p class="mt-1 text-sm text-ink-muted">
                        Atur metadata katalog, unggah file showcase 1 sampai 2 halaman, dan simpan tautan atau file penuh di area privat.
                    </p>
                </div>
                <a href="{{ route('admin.modules.create') }}" class="btn-butter self-start sm:self-auto">
                    <x-icon name="plus" class="w-4 h-4" />
                    <span>Tambah Modul Baru</span>
                </a>
            </div>

            <div class="mt-6">
                <x-admin-nav />
            </div>

            @if ($modules->isEmpty())
                <div class="mt-6 bg-white border border-warmcard-border rounded-[24px] p-10 text-center shadow-soft">
                    <h2 class="font-heading text-base font-extrabold text-ink">Belum ada modul ajar</h2>
                    <p class="mt-1 text-sm text-ink-muted">Mulai tambahkan modul pertama untuk ditampilkan di katalog.</p>
                    <a href="{{ route('admin.modules.create') }}" class="mt-4 btn-dark">
                        <x-icon name="plus" class="w-4 h-4" />
                        <span>Tambah Modul Pertama</span>
                    </a>
                </div>
            @else
                <div class="mt-6 space-y-4">
                    @foreach ($modules as $module)
                        <article class="bg-white border border-warmcard-border rounded-[22px] p-5 shadow-soft flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="space-y-2 flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-format-badge :format="$module->format" />
                                    @if ($module->is_published)
                                        <span class="px-2.5 py-1 rounded-full bg-freshlime-soft text-[#2B6600] text-xs font-bold">Terpublikasi</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full bg-gray-100 text-ink-muted text-xs font-bold">Draft</span>
                                    @endif

                                    @php
                                        $previewCount = ($module->hasPreviewFile() ? 1 : 0) + ($module->hasPreviewFile2() ? 1 : 0);
                                    @endphp
                                    @if ($previewCount === 2)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-periwinkle-soft text-periwinkle-dark text-xs font-semibold">
                                            <x-icon name="eye" class="w-3.5 h-3.5" /> 2 Showcase terunggah
                                        </span>
                                    @elseif ($previewCount === 1)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-periwinkle-soft text-periwinkle-dark text-xs font-semibold">
                                            <x-icon name="eye" class="w-3.5 h-3.5" /> 1 Showcase terunggah
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-butter-soft border border-butter text-xs font-semibold text-[#926200]">
                                            <x-icon name="alert" class="w-3.5 h-3.5" /> Showcase belum diunggah
                                        </span>
                                    @endif

                                    @if ($module->secret?->hasSafeExternalLink() || $module->secret?->hasFullFile())
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-warmcard border border-warmcard-border text-xs font-semibold text-ink">
                                            <x-icon name="shield-lock" class="w-3.5 h-3.5 text-periwinkle-dark" /> Aset penuh tersimpan
                                        </span>
                                    @endif
                                </div>

                                <h2 class="font-heading text-base sm:text-lg font-bold text-ink truncate">
                                    {{ $module->title }}
                                </h2>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs sm:text-sm text-ink-muted">
                                    <span class="font-bold text-ink tabular-nums">{{ $module->formattedPrice() }}</span>
                                    @if ($module->subject)
                                        <span>{{ $module->subject }}</span>
                                    @endif
                                    <span>{{ $module->orders_count }} pesanan</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <a href="{{ route('modules.show', $module->slug) }}" class="btn-white !min-h-[42px] !px-3.5 !text-xs">
                                    <x-icon name="eye" class="w-4 h-4" />
                                    <span>Pratinjau</span>
                                </a>
                                <a href="{{ route('admin.modules.edit', $module) }}" class="btn-white !min-h-[42px] !px-3.5 !text-xs">
                                    <x-icon name="edit" class="w-4 h-4 text-periwinkle-dark" />
                                    <span>Edit</span>
                                </a>
                                <button
                                    type="button"
                                    @click="deleteTarget = @js(route('admin.modules.destroy', $module)); deleteTitle = @js($module->title)"
                                    class="inline-flex items-center gap-1.5 min-h-[42px] px-3.5 rounded-full border border-red-200 bg-red-50 text-red-900 text-xs font-semibold hover:bg-red-100 transition-colors"
                                >
                                    <x-icon name="trash" class="w-4 h-4" />
                                    <span>Hapus</span>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        <div
            x-show="deleteTarget !== null"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/55"
            @click.self="deleteTarget = null"
        >
            <div class="bg-white border border-gray-200 rounded-[24px] max-w-md w-full p-6 shadow-soft-hover">
                <h2 id="delete-modal-title" class="font-heading text-lg font-extrabold text-ink">Hapus modul ajar?</h2>
                <p class="mt-2 text-sm text-ink-muted">
                    Modul <span class="font-bold text-ink" x-text="deleteTitle"></span> beserta file pratinjau dan aset privatnya akan dihapus permanen.
                </p>
                <div class="mt-6 flex items-center justify-end gap-2.5">
                    <button type="button" @click="deleteTarget = null" class="btn-white !min-h-[42px]">Batal</button>
                    <form method="POST" :action="deleteTarget">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center gap-2 min-h-[42px] px-5 rounded-full bg-red-700 text-white text-sm font-semibold hover:bg-red-800 transition-colors">
                            <x-icon name="trash" class="w-4 h-4" />
                            <span>Ya, Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>
