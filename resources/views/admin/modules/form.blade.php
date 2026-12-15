<x-layouts.site :title="$isEdit ? 'Edit Bahan Ajar - Admin' : 'Tambah Bahan Ajar - Admin'">
    <section
        class="bg-warmcard/60 py-8 sm:py-14 flex-1"
        x-data="adminModuleForm({
            initialFormat: @js(old('format', $module->format ?: 'pdf')),
            isEdit: @js($isEdit),
        })"
    >
        {{-- FLOATING TOAST NOTIFICATION FOR FILE UPLOAD FEEDBACK --}}
        <div
            x-show="toast.show"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-3 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            role="status"
            aria-live="polite"
            class="fixed bottom-5 right-5 z-50 max-w-sm w-[calc(100vw-2.5rem)] rounded-2xl border shadow-2xl p-4 flex items-start gap-3"
            :class="toast.type === 'error'
                ? 'bg-red-50 border-red-200 text-red-900'
                : (toast.type === 'processing'
                    ? 'bg-white border-periwinkle/40 text-ink'
                    : 'bg-ink border-ink text-white')"
        >
            <span
                class="w-8 h-8 rounded-xl inline-flex items-center justify-center shrink-0 mt-0.5"
                :class="toast.type === 'error'
                    ? 'bg-red-100 text-red-700'
                    : (toast.type === 'processing'
                        ? 'bg-periwinkle-soft text-periwinkle-dark'
                        : 'bg-freshlime text-ink')"
            >
                <span x-show="toast.type === 'processing'"><x-icon name="spinner" class="w-4 h-4" /></span>
                <span x-show="toast.type === 'success'"><x-icon name="check-circle" class="w-4 h-4" /></span>
                <span x-show="toast.type === 'error'"><x-icon name="alert" class="w-4 h-4" /></span>
            </span>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-extrabold tracking-tight" x-text="toast.title"></p>
                <p class="mt-0.5 text-xs leading-relaxed opacity-85" x-text="toast.message"></p>
            </div>
            <button type="button" @click="toast.show = false" class="text-xs opacity-60 hover:opacity-100 px-1" aria-label="Tutup notifikasi">✕</button>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('admin.modules.index') }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-ink-muted hover:text-ink transition-colors">
                <x-icon name="chevron-left" class="w-4 h-4" />
                <span>Kembali ke Daftar Bahan Ajar</span>
            </a>

            <h1 class="mt-2 font-heading text-2xl sm:text-3xl font-extrabold text-ink">
                {{ $isEdit ? 'Edit Bahan Ajar' : 'Tambah Bahan Ajar Baru' }}
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                Pilih format bahan ajar, unggah file showcase (otomatis dibatasi sesuai format), lalu simpan berkas penuh secara privat.
            </p>

            <form
                method="POST"
                action="{{ $isEdit ? route('admin.modules.update', $module) : route('admin.modules.store') }}"
                enctype="multipart/form-data"
                @submit="if (processingAny()) { $event.preventDefault(); notify('processing', 'Sedang memproses berkas...', 'Tunggu sebentar hingga pemotongan PDF selesai.'); return; } submitting = true;"
                class="mt-6 space-y-6"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <input type="hidden" name="format" :value="format">

                {{-- SECTION 1: BASIC INFO & BEAUTIFUL FORMAT OPTION CARDS --}}
                <div class="bg-white border border-warmcard-border rounded-[24px] p-6 sm:p-7 shadow-soft space-y-5">
                    <h2 class="font-heading text-base font-extrabold text-ink">1. Informasi & Format Bahan Ajar</h2>

                    {{-- Custom Visual Format Selector --}}
                    <div>
                        <span class="block text-sm font-semibold text-ink mb-2.5">Pilih Format Bahan Ajar</span>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" role="radiogroup" aria-label="Format bahan ajar">
                            <button
                                type="button"
                                @click="selectFormat('pdf')"
                                :aria-checked="(format === 'pdf').toString()"
                                role="radio"
                                :class="format === 'pdf'
                                    ? 'border-periwinkle bg-periwinkle-soft/75 ring-2 ring-periwinkle/30 shadow-sm'
                                    : 'border-gray-200 bg-warmcard/40 hover:border-gray-300 hover:bg-white'"
                                class="relative rounded-2xl border p-3.5 text-left transition-all duration-200"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="w-9 h-9 rounded-xl bg-white border border-gray-200/80 text-[#E11D48] inline-flex items-center justify-center shadow-xs">
                                        <x-icon name="pdf" class="w-5 h-5" />
                                    </span>
                                    <span
                                        class="w-5 h-5 rounded-full inline-flex items-center justify-center transition-colors"
                                        :class="format === 'pdf' ? 'bg-periwinkle text-white' : 'border border-gray-300 bg-white'"
                                    >
                                        <x-icon x-show="format === 'pdf'" name="check-circle" class="w-3.5 h-3.5" />
                                    </span>
                                </div>
                                <div class="mt-2.5 font-heading text-sm font-extrabold text-ink">PDF</div>
                                <div class="text-[11px] text-ink-muted leading-snug">Otomatis 1-2 hal</div>
                            </button>

                            <button
                                type="button"
                                @click="selectFormat('pptx')"
                                :aria-checked="(format === 'pptx').toString()"
                                role="radio"
                                :class="format === 'pptx'
                                    ? 'border-periwinkle bg-periwinkle-soft/75 ring-2 ring-periwinkle/30 shadow-sm'
                                    : 'border-gray-200 bg-warmcard/40 hover:border-gray-300 hover:bg-white'"
                                class="relative rounded-2xl border p-3.5 text-left transition-all duration-200"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="w-9 h-9 rounded-xl bg-white border border-gray-200/80 text-[#B45309] inline-flex items-center justify-center shadow-xs">
                                        <x-icon name="pptx" class="w-5 h-5" />
                                    </span>
                                    <span
                                        class="w-5 h-5 rounded-full inline-flex items-center justify-center transition-colors"
                                        :class="format === 'pptx' ? 'bg-periwinkle text-white' : 'border border-gray-300 bg-white'"
                                    >
                                        <x-icon x-show="format === 'pptx'" name="check-circle" class="w-3.5 h-3.5" />
                                    </span>
                                </div>
                                <div class="mt-2.5 font-heading text-sm font-extrabold text-ink">PPTX</div>
                                <div class="text-[11px] text-ink-muted leading-snug">Otomatis 1-3 slide</div>
                            </button>

                            <button
                                type="button"
                                @click="selectFormat('video')"
                                :aria-checked="(format === 'video').toString()"
                                role="radio"
                                :class="format === 'video'
                                    ? 'border-periwinkle bg-periwinkle-soft/75 ring-2 ring-periwinkle/30 shadow-sm'
                                    : 'border-gray-200 bg-warmcard/40 hover:border-gray-300 hover:bg-white'"
                                class="relative rounded-2xl border p-3.5 text-left transition-all duration-200"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="w-9 h-9 rounded-xl bg-white border border-gray-200/80 text-[#15803D] inline-flex items-center justify-center shadow-xs">
                                        <x-icon name="video" class="w-5 h-5" />
                                    </span>
                                    <span
                                        class="w-5 h-5 rounded-full inline-flex items-center justify-center transition-colors"
                                        :class="format === 'video' ? 'bg-periwinkle text-white' : 'border border-gray-300 bg-white'"
                                    >
                                        <x-icon x-show="format === 'video'" name="check-circle" class="w-3.5 h-3.5" />
                                    </span>
                                </div>
                                <div class="mt-2.5 font-heading text-sm font-extrabold text-ink">Video</div>
                                <div class="text-[11px] text-ink-muted leading-snug">Otomatis 20 detik</div>
                            </button>

                            <button
                                type="button"
                                @click="selectFormat('audio')"
                                :aria-checked="(format === 'audio').toString()"
                                role="radio"
                                :class="format === 'audio'
                                    ? 'border-periwinkle bg-periwinkle-soft/75 ring-2 ring-periwinkle/30 shadow-sm'
                                    : 'border-gray-200 bg-warmcard/40 hover:border-gray-300 hover:bg-white'"
                                class="relative rounded-2xl border p-3.5 text-left transition-all duration-200"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="w-9 h-9 rounded-xl bg-white border border-gray-200/80 text-periwinkle-dark inline-flex items-center justify-center shadow-xs">
                                        <x-icon name="audio" class="w-5 h-5" />
                                    </span>
                                    <span
                                        class="w-5 h-5 rounded-full inline-flex items-center justify-center transition-colors"
                                        :class="format === 'audio' ? 'bg-periwinkle text-white' : 'border border-gray-300 bg-white'"
                                    >
                                        <x-icon x-show="format === 'audio'" name="check-circle" class="w-3.5 h-3.5" />
                                    </span>
                                </div>
                                <div class="mt-2.5 font-heading text-sm font-extrabold text-ink">Audio</div>
                                <div class="text-[11px] text-ink-muted leading-snug">Otomatis 20 detik</div>
                            </button>
                        </div>

                        {{-- Dynamic Auto-Trim Showcase Rule Banner --}}
                        <div class="mt-3 rounded-2xl bg-periwinkle-soft/55 border border-periwinkle/20 px-4 py-3 text-xs text-ink flex items-start gap-2.5">
                            <x-icon name="eye" class="w-4 h-4 text-periwinkle-dark shrink-0 mt-0.5" />
                            <p class="leading-relaxed" x-text="formatRuleText()"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="title" class="block text-sm font-semibold text-ink">Judul Bahan Ajar</label>
                            <input id="title" name="title" type="text" required value="{{ old('title', $module->title) }}" class="mt-1.5 field-input" placeholder="Contoh: Manajemen Strategi">
                        </div>

                        <div>
                            <label for="price" class="block text-sm font-semibold text-ink">Harga (Rupiah)</label>
                            <input id="price" name="price" type="number" min="0" step="1" required value="{{ old('price', $module->price) }}" class="mt-1.5 field-input tabular-nums">
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-semibold text-ink">Mata Pelajaran / Topik (Opsional)</label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject', $module->subject) }}" class="mt-1.5 field-input" placeholder="Contoh: Manajemen, Informatika">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="preview_pages_info" class="block text-sm font-semibold text-ink">Label Info Pratinjau</label>
                            <input
                                id="preview_pages_info"
                                name="preview_pages_info"
                                type="text"
                                value="{{ old('preview_pages_info', $module->preview_pages_info) }}"
                                :placeholder="previewPlaceholder()"
                                class="mt-1.5 field-input"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <label for="description" class="block text-sm font-semibold text-ink">Deskripsi Bahan Ajar</label>
                            <textarea id="description" name="description" rows="4" required class="mt-1.5 field-input">{{ old('description', $module->description) }}</textarea>
                        </div>

                        <div class="sm:col-span-2 pt-1">
                            <label for="is_published" class="inline-flex items-center gap-2.5 text-sm font-semibold text-ink">
                                <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $module->is_published)) class="rounded border-gray-300 text-periwinkle focus:ring-periwinkle">
                                <span>Tampilkan bahan ajar ini di katalog halaman depan</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: INTERACTIVE UPLOAD DROPZONES WITH LIVE STATUS & AUTO-TRIM --}}
                <div class="bg-white border border-warmcard-border rounded-[24px] p-6 sm:p-7 shadow-soft space-y-5">
                    <div>
                        <h2 class="font-heading text-base font-extrabold text-ink">2. Unggah Sampul & File Showcase Pratinjau</h2>
                        <p class="mt-0.5 text-xs text-ink-muted">Setiap file yang Anda pilih akan langsung menampilkan status dan pratinjau agar Anda yakin file sudah siap disimpan.</p>
                    </div>

                    {{-- Gambar Sampul Dropzone --}}
                    <div class="rounded-2xl border border-dashed border-gray-300 bg-warmcard/35 p-4 space-y-3 hover:border-periwinkle/60 transition-colors">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <label for="thumbnail" class="block text-sm font-bold text-ink">Gambar Sampul Kartu Katalog</label>
                                <p class="text-xs text-ink-muted">PNG, JPG, atau WEBP (maks. 4MB).</p>
                            </div>
                            <label for="thumbnail" class="btn-white !min-h-[38px] !px-4 !text-xs cursor-pointer">
                                <x-icon name="upload" class="w-3.5 h-3.5 text-periwinkle-dark" />
                                <span>Pilih Gambar Sampul</span>
                            </label>
                            <input
                                id="thumbnail"
                                x-ref="thumbInput"
                                name="thumbnail"
                                type="file"
                                accept=".png,.jpg,.jpeg,.webp"
                                @change="handleFileSelect('thumbnail', $event)"
                                class="sr-only"
                            >
                        </div>

                        {{-- Newly Selected Thumbnail Feedback Card --}}
                        <template x-if="files.thumbnail.selected">
                            <div class="rounded-xl bg-freshlime-soft/75 border border-freshlime p-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img x-show="files.thumbnail.previewUrl" :src="files.thumbnail.previewUrl" alt="Pratinjau sampul baru" class="w-12 h-10 rounded-lg object-cover border border-white shadow-xs shrink-0">
                                    <div class="min-w-0">
                                        <div class="inline-flex items-center gap-1 text-[11px] font-extrabold text-[#2B6600]">
                                            <x-icon name="check-circle" class="w-3.5 h-3.5" />
                                            <span>File Terpilih & Siap Disimpan</span>
                                        </div>
                                        <p class="text-xs font-semibold text-ink truncate" x-text="files.thumbnail.name + ' (' + files.thumbnail.sizeText + ')'"></p>
                                    </div>
                                </div>
                                <button type="button" @click="clearFile('thumbnail', 'thumbInput')" class="text-xs font-bold text-red-700 hover:underline shrink-0">Batal</button>
                            </div>
                        </template>

                        @if ($isEdit && $module->hasThumbnailFile())
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-2.5 border-t border-gray-200/80">
                                <div class="flex items-center gap-3">
                                    <img src="{{ route('assets.thumbnail', $module) }}" alt="Sampul saat ini" class="w-14 h-11 rounded-xl object-cover border border-gray-200 bg-white">
                                    <div>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold">Sudah Terunggah di Server</span>
                                        <p class="text-[11px] text-ink-muted mt-0.5">Pilih file baru di atas jika ingin mengganti.</p>
                                    </div>
                                </div>
                                <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 border border-red-200 text-xs font-semibold text-red-800 cursor-pointer">
                                    <input type="checkbox" name="remove_thumbnail" value="1" class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                    <span>Hapus sampul ini</span>
                                </label>
                            </div>
                        @endif
                    </div>

                    {{-- Showcase 1 & Showcase 2 Side by Side --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Showcase 1 --}}
                        <div class="rounded-2xl border border-dashed border-gray-300 bg-warmcard/35 p-4 flex flex-col justify-between gap-3 hover:border-periwinkle/60 transition-colors">
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <label for="preview_file" class="block text-sm font-bold text-ink">Showcase Pratinjau 1</label>
                                        <p class="text-xs text-ink-muted" x-text="showcase1Hint()"></p>
                                    </div>
                                    <label for="preview_file" class="btn-white !min-h-[36px] !px-3.5 !text-xs cursor-pointer shrink-0">
                                        <x-icon name="upload" class="w-3.5 h-3.5 text-periwinkle-dark" />
                                        <span>Pilih File</span>
                                    </label>
                                    <input
                                        id="preview_file"
                                        x-ref="preview1Input"
                                        name="preview_file"
                                        type="file"
                                        accept=".pdf,.pptx,.png,.jpg,.jpeg,.webp,.mp4,.mp3"
                                        @change="handleFileSelect('preview1', $event)"
                                        class="sr-only"
                                    >
                                </div>

                                {{-- Processing State (e.g. Trimming PDF to 2 pages) --}}
                                <template x-if="files.preview1.processing">
                                    <div class="rounded-xl bg-periwinkle-soft/70 border border-periwinkle/30 p-3 flex items-center gap-2.5 text-xs font-semibold text-periwinkle-dark">
                                        <x-icon name="spinner" class="w-4 h-4 shrink-0" />
                                        <span>Memotong PDF otomatis ke 2 halaman pertama...</span>
                                    </div>
                                </template>

                                {{-- Newly Selected Preview 1 Status --}}
                                <template x-if="files.preview1.selected && !files.preview1.processing">
                                    <div class="rounded-xl bg-freshlime-soft/75 border border-freshlime p-3 space-y-2">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <div class="inline-flex items-center gap-1 text-[11px] font-extrabold text-[#2B6600]">
                                                    <x-icon name="check-circle" class="w-3.5 h-3.5" />
                                                    <span>Siap Diunggah</span>
                                                </div>
                                                <p class="text-xs font-semibold text-ink truncate" x-text="files.preview1.name"></p>
                                                <p class="text-[11px] text-ink-muted" x-text="files.preview1.detailText"></p>
                                            </div>
                                            <button type="button" @click="clearFile('preview1', 'preview1Input')" class="text-xs font-bold text-red-700 hover:underline shrink-0">Batal</button>
                                        </div>
                                        <img x-show="files.preview1.previewUrl" :src="files.preview1.previewUrl" alt="Pratinjau 1" class="w-full h-28 rounded-lg object-cover border border-white bg-white">
                                    </div>
                                </template>
                            </div>

                            @if ($isEdit && $module->hasPreviewFile())
                                <div class="pt-2.5 border-t border-gray-200/80 space-y-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold">Sudah Terunggah di Server</span>
                                    @if (str_starts_with((string) $module->preview_mime, 'image/'))
                                        <img src="{{ route('assets.preview', $module) }}" alt="Showcase 1" class="w-full h-28 rounded-xl object-cover border border-gray-200 bg-white">
                                    @else
                                        <p class="text-xs text-periwinkle-dark font-semibold">Berkas aktif ({{ $module->preview_mime }}).</p>
                                    @endif
                                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 border border-red-200 text-xs font-semibold text-red-800 cursor-pointer">
                                        <input type="checkbox" name="remove_preview_file" value="1" class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                        <span>Hapus showcase 1</span>
                                    </label>
                                </div>
                            @endif
                        </div>

                        {{-- Showcase 2 --}}
                        <div class="rounded-2xl border border-dashed border-gray-300 bg-warmcard/35 p-4 flex flex-col justify-between gap-3 hover:border-periwinkle/60 transition-colors">
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <label for="preview_file_2" class="block text-sm font-bold text-ink">Showcase Pratinjau 2 (Opsional)</label>
                                        <p class="text-xs text-ink-muted">Unggah gambar ke-2 agar tampil berdampingan (Halaman 1 & 2).</p>
                                    </div>
                                    <label for="preview_file_2" class="btn-white !min-h-[36px] !px-3.5 !text-xs cursor-pointer shrink-0">
                                        <x-icon name="upload" class="w-3.5 h-3.5 text-periwinkle-dark" />
                                        <span>Pilih File</span>
                                    </label>
                                    <input
                                        id="preview_file_2"
                                        x-ref="preview2Input"
                                        name="preview_file_2"
                                        type="file"
                                        accept=".pdf,.pptx,.png,.jpg,.jpeg,.webp,.mp4,.mp3"
                                        @change="handleFileSelect('preview2', $event)"
                                        class="sr-only"
                                    >
                                </div>

                                <template x-if="files.preview2.processing">
                                    <div class="rounded-xl bg-periwinkle-soft/70 border border-periwinkle/30 p-3 flex items-center gap-2.5 text-xs font-semibold text-periwinkle-dark">
                                        <x-icon name="spinner" class="w-4 h-4 shrink-0" />
                                        <span>Memotong PDF otomatis ke 2 halaman pertama...</span>
                                    </div>
                                </template>

                                <template x-if="files.preview2.selected && !files.preview2.processing">
                                    <div class="rounded-xl bg-freshlime-soft/75 border border-freshlime p-3 space-y-2">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <div class="inline-flex items-center gap-1 text-[11px] font-extrabold text-[#2B6600]">
                                                    <x-icon name="check-circle" class="w-3.5 h-3.5" />
                                                    <span>Siap Diunggah</span>
                                                </div>
                                                <p class="text-xs font-semibold text-ink truncate" x-text="files.preview2.name"></p>
                                                <p class="text-[11px] text-ink-muted" x-text="files.preview2.detailText"></p>
                                            </div>
                                            <button type="button" @click="clearFile('preview2', 'preview2Input')" class="text-xs font-bold text-red-700 hover:underline shrink-0">Batal</button>
                                        </div>
                                        <img x-show="files.preview2.previewUrl" :src="files.preview2.previewUrl" alt="Pratinjau 2" class="w-full h-28 rounded-lg object-cover border border-white bg-white">
                                    </div>
                                </template>
                            </div>

                            @if ($isEdit && $module->hasPreviewFile2())
                                <div class="pt-2.5 border-t border-gray-200/80 space-y-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold">Sudah Terunggah di Server</span>
                                    @if (str_starts_with((string) $module->preview_mime_2, 'image/'))
                                        <img src="{{ route('assets.preview2', $module) }}" alt="Showcase 2" class="w-full h-28 rounded-xl object-cover border border-gray-200 bg-white">
                                    @else
                                        <p class="text-xs text-periwinkle-dark font-semibold">Berkas aktif ({{ $module->preview_mime_2 }}).</p>
                                    @endif
                                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 border border-red-200 text-xs font-semibold text-red-800 cursor-pointer">
                                        <input type="checkbox" name="remove_preview_file_2" value="1" class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                        <span>Hapus showcase 2</span>
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- SECTION 3: PRIVATE FULL MODULE ASSETS --}}
                <div class="bg-white border-2 border-periwinkle/40 rounded-[24px] p-6 sm:p-7 shadow-soft space-y-5">
                    <div class="flex items-start gap-3">
                        <span class="w-10 h-10 rounded-xl bg-periwinkle-soft text-periwinkle-dark inline-flex items-center justify-center shrink-0">
                            <x-icon name="shield-lock" class="w-5 h-5" />
                        </span>
                        <div>
                            <h2 class="font-heading text-base font-extrabold text-ink">3. Aset Bahan Ajar Penuh (Terkunci Privat)</h2>
                            <p class="mt-0.5 text-xs sm:text-sm text-ink-muted">
                                Hanya terbuka dan otomatis terunduh setelah Admin menandai pesanan Lunas.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="full_link_url" class="block text-sm font-semibold text-ink">Tautan Bahan Ajar Penuh (Wajib https://, misal Google Drive)</label>
                            <input id="full_link_url" name="full_link_url" type="url" value="{{ old('full_link_url', $secret->full_link_url) }}" class="mt-1.5 field-input" placeholder="https://drive.google.com/...">
                        </div>

                        <div class="rounded-2xl border border-dashed border-gray-300 bg-warmcard/35 p-4 space-y-3 hover:border-periwinkle/60 transition-colors">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <label for="full_file" class="block text-sm font-bold text-ink">Atau Unggah File Penuh ke Penyimpanan Privat</label>
                                    <p class="text-xs text-ink-muted">PDF, PPTX, MP4, MP3, atau ZIP (untuk otomatis terunduh saat Lunas).</p>
                                </div>
                                <label for="full_file" class="btn-white !min-h-[38px] !px-4 !text-xs cursor-pointer">
                                    <x-icon name="upload" class="w-3.5 h-3.5 text-periwinkle-dark" />
                                    <span>Pilih File Penuh</span>
                                </label>
                                <input
                                    id="full_file"
                                    x-ref="fullInput"
                                    name="full_file"
                                    type="file"
                                    accept=".pdf,.pptx,.mp4,.mp3,.zip"
                                    @change="handleFileSelect('full', $event)"
                                    class="sr-only"
                                >
                            </div>

                            <template x-if="files.full.selected">
                                <div class="rounded-xl bg-freshlime-soft/75 border border-freshlime p-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="inline-flex items-center gap-1 text-[11px] font-extrabold text-[#2B6600]">
                                            <x-icon name="check-circle" class="w-3.5 h-3.5" />
                                            <span>File Penuh Terpilih & Siap Disimpan</span>
                                        </div>
                                        <p class="text-xs font-semibold text-ink truncate" x-text="files.full.name + ' (' + files.full.sizeText + ')'"></p>
                                    </div>
                                    <button type="button" @click="clearFile('full', 'fullInput')" class="text-xs font-bold text-red-700 hover:underline shrink-0">Batal</button>
                                </div>
                            </template>

                            @if ($isEdit && $secret->hasFullFile())
                                <div class="flex flex-wrap items-center justify-between gap-3 pt-2.5 border-t border-gray-200/80">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold">Sudah Terunggah di Server</span>
                                        <span class="text-xs text-ink-muted font-semibold">(.{{ $secret->full_original_extension ?: 'file' }})</span>
                                    </div>
                                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 border border-red-200 text-xs font-semibold text-red-800 cursor-pointer">
                                        <input type="checkbox" name="remove_full_file" value="1" class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                        <span>Hapus file penuh ini</span>
                                    </label>
                                </div>
                            @endif
                        </div>

                        <div>
                            <label for="delivery_notes" class="block text-sm font-semibold text-ink">Catatan Pengiriman untuk Pembeli Lunas (Opsional)</label>
                            <textarea id="delivery_notes" name="delivery_notes" rows="2" class="mt-1.5 field-input" placeholder="Contoh: Gunakan akun Google Anda untuk menyalin berkas dari folder Drive.">{{ old('delivery_notes', $secret->delivery_notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3">
                    <a href="{{ route('admin.modules.index') }}" class="btn-white">Batal</a>
                    <button type="submit" :disabled="submitting || processingAny()" class="btn-dark">
                        <span x-show="!submitting" class="inline-flex items-center gap-2">
                            <x-icon name="check-circle" class="w-4 h-4 text-freshlime" />
                            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Bahan Ajar Baru' }}</span>
                        </span>
                        <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                            <x-icon name="spinner" class="w-4 h-4" />
                            <span>Mengunggah & Menyimpan...</span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <script>
        function adminModuleForm(config) {
            return {
                format: config.initialFormat || 'pdf',
                submitting: false,
                toast: { show: false, type: 'success', title: '', message: '', timer: null },
                files: {
                    thumbnail: { selected: false, processing: false, name: '', sizeText: '', detailText: '', previewUrl: null },
                    preview1: { selected: false, processing: false, name: '', sizeText: '', detailText: '', previewUrl: null },
                    preview2: { selected: false, processing: false, name: '', sizeText: '', detailText: '', previewUrl: null },
                    full: { selected: false, processing: false, name: '', sizeText: '', detailText: '', previewUrl: null },
                },

                selectFormat(next) {
                    this.format = next;
                },

                formatRuleText() {
                    if (this.format === 'pdf') return 'Mode Showcase PDF: Jika Anda mengunggah file PDF di kolom Showcase, sistem otomatis memotongnya ke 1-2 halaman pertama sebelum diunggah.';
                    if (this.format === 'pptx') return 'Mode Showcase PPTX: Unggah file .pptx langsung (atau 2 gambar slide), halaman katalog otomatis hanya menampilkan 1-3 slide pertama.';
                    if (this.format === 'video') return 'Mode Showcase Video: Unggah video .mp4, pemutar pratinjau otomatis dibatasi maksimal 20 detik pertama.';
                    return 'Mode Showcase Audio: Unggah audio .mp3, pemutar pratinjau otomatis dibatasi maksimal 20 detik pertama.';
                },

                previewPlaceholder() {
                    if (this.format === 'pdf') return 'Contoh: Showcase otomatis 2 halaman pertama PDF';
                    if (this.format === 'pptx') return 'Contoh: Showcase 3 slide pertama PPTX';
                    if (this.format === 'video') return 'Contoh: Cuplikan video 20 detik pertama';
                    return 'Contoh: Cuplikan audio 20 detik pertama';
                },

                showcase1Hint() {
                    if (this.format === 'pdf') return 'Unggah PDF (otomatis dipotong ke 2 hal) atau gambar halaman 1.';
                    if (this.format === 'pptx') return 'Unggah .pptx (otomatis 1-3 slide) atau gambar slide 1.';
                    if (this.format === 'video') return 'Unggah .mp4 (otomatis diputar maks. 20 detik).';
                    return 'Unggah .mp3 (otomatis diputar maks. 20 detik).';
                },

                processingAny() {
                    return this.files.preview1.processing || this.files.preview2.processing;
                },

                formatBytes(bytes) {
                    if (!bytes) return '0 B';
                    const k = 1024;
                    const sizes = ['B', 'KB', 'MB', 'GB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));
                    return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
                },

                notify(type, title, message) {
                    if (this.toast.timer) clearTimeout(this.toast.timer);
                    this.toast = { show: true, type, title, message, timer: null };
                    if (type !== 'processing') {
                        this.toast.timer = setTimeout(() => { this.toast.show = false; }, 5200);
                    }
                },

                clearFile(slot, refName) {
                    if (this.files[slot].previewUrl) {
                        URL.revokeObjectURL(this.files[slot].previewUrl);
                    }
                    this.files[slot] = { selected: false, processing: false, name: '', sizeText: '', detailText: '', previewUrl: null };
                    if (this.$refs[refName]) {
                        this.$refs[refName].value = '';
                    }
                },

                async handleFileSelect(slot, event) {
                    const input = event.target;
                    const file = input.files && input.files[0];
                    if (!file) return;

                    if (this.files[slot].previewUrl) {
                        URL.revokeObjectURL(this.files[slot].previewUrl);
                    }

                    const isShowcase = slot === 'preview1' || slot === 'preview2';
                    const ext = (file.name.split('.').pop() || '').toLowerCase();

                    // 1. AUTO-TRIM PDF SHOWCASE TO 1-2 PAGES IN BROWSER
                    if (isShowcase && ext === 'pdf' && typeof window.trimPdfToTwoPages === 'function') {
                        this.files[slot].processing = true;
                        this.notify('processing', 'Memotong PDF Otomatis...', 'Menyiapkan 2 halaman pertama untuk showcase.');
                        try {
                            const result = await window.trimPdfToTwoPages(file, 2);
                            if (result.trimmed) {
                                const dt = new DataTransfer();
                                dt.items.add(result.file);
                                input.files = dt.files;
                            }
                            const finalFile = result.file;
                            const sizeText = this.formatBytes(finalFile.size);
                            this.files[slot] = {
                                selected: true,
                                processing: false,
                                name: finalFile.name,
                                sizeText,
                                detailText: result.trimmed
                                    ? `Otomatis dipotong dari ${result.originalPages} hal menjadi ${result.keptPages} hal (${sizeText})`
                                    : `${result.originalPages} halaman (${sizeText})`,
                                previewUrl: null,
                            };
                            this.notify(
                                'success',
                                result.trimmed ? 'PDF Dipotong Otomatis ke 2 Halaman' : 'File PDF Siap Diunggah',
                                `${finalFile.name} (${sizeText}). Klik tombol Simpan di bawah untuk mengunggah ke server.`
                            );
                            return;
                        } catch (err) {
                            this.files[slot].processing = false;
                            // Fallback to original file if PDF is encrypted/unusual
                        }
                    }

                    const sizeText = this.formatBytes(file.size);
                    const isImage = file.type.startsWith('image/');
                    const previewUrl = isImage ? URL.createObjectURL(file) : null;

                    let detailText = sizeText;
                    if (isShowcase && ext === 'pptx') {
                        detailText = `PPTX Showcase (otomatis tampil 1-3 slide pertama • ${sizeText})`;
                    } else if (isShowcase && (ext === 'mp4' || ext === 'mp3')) {
                        detailText = `Pratinjau otomatis dibatasi 20 detik pertama • ${sizeText}`;
                    }

                    this.files[slot] = {
                        selected: true,
                        processing: false,
                        name: file.name,
                        sizeText,
                        detailText,
                        previewUrl,
                    };

                    this.notify(
                        'success',
                        'File Berhasil Dipilih & Siap Disimpan',
                        `${file.name} (${sizeText}). Jangan lupa klik Simpan untuk mengunggah ke server.`
                    );
                },
            };
        }
    </script>
</x-layouts.site>
