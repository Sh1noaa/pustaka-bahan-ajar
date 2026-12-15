<x-layouts.site :title="$isEdit ? 'Edit Bahan Ajar - Admin' : 'Tambah Bahan Ajar - Admin'">
    <section class="bg-warmcard/60 py-8 sm:py-14 flex-1">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('admin.modules.index') }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-ink-muted hover:text-ink transition-colors">
                <x-icon name="chevron-left" class="w-4 h-4" />
                <span>Kembali ke Daftar Bahan Ajar</span>
            </a>

            <h1 class="mt-2 font-heading text-2xl sm:text-3xl font-extrabold text-ink">
                {{ $isEdit ? 'Edit Bahan Ajar' : 'Tambah Bahan Ajar Baru' }}
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                Unggah hingga 2 gambar/file pratinjau showcase (publik) dan tautan atau berkas penuh (privat).
            </p>

            <form
                method="POST"
                action="{{ $isEdit ? route('admin.modules.update', $module) : route('admin.modules.store') }}"
                enctype="multipart/form-data"
                x-data="{ submitting: false }"
                @submit="submitting = true"
                class="mt-6 space-y-6"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="bg-white border border-warmcard-border rounded-[24px] p-6 sm:p-7 shadow-soft space-y-5">
                    <h2 class="font-heading text-base font-extrabold text-ink">Informasi Katalog & Showcase Pratinjau</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="title" class="block text-sm font-semibold text-ink">Judul Bahan Ajar</label>
                            <input id="title" name="title" type="text" required value="{{ old('title', $module->title) }}" class="mt-1.5 field-input" placeholder="Contoh: Manajemen Strategi">
                        </div>

                        <div>
                            <label for="format" class="block text-sm font-semibold text-ink">Format Bahan Ajar</label>
                            <select id="format" name="format" required class="mt-1.5 field-input">
                                <option value="pdf" @selected(old('format', $module->format) === 'pdf')>PDF</option>
                                <option value="pptx" @selected(old('format', $module->format) === 'pptx')>PPTX</option>
                                <option value="video" @selected(old('format', $module->format) === 'video')>Video</option>
                                <option value="audio" @selected(old('format', $module->format) === 'audio')>Audio</option>
                            </select>
                        </div>

                        <div>
                            <label for="price" class="block text-sm font-semibold text-ink">Harga (Rupiah)</label>
                            <input id="price" name="price" type="number" min="0" step="1" required value="{{ old('price', $module->price) }}" class="mt-1.5 field-input tabular-nums">
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-semibold text-ink">Mata Pelajaran / Topik (Opsional)</label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject', $module->subject) }}" class="mt-1.5 field-input" placeholder="Contoh: Manajemen, Informatika">
                        </div>

                        <div>
                            <label for="preview_pages_info" class="block text-sm font-semibold text-ink">Label Info Pratinjau</label>
                            <input id="preview_pages_info" name="preview_pages_info" type="text" value="{{ old('preview_pages_info', $module->preview_pages_info) }}" class="mt-1.5 field-input" placeholder="Contoh: Showcase 2 halaman pertama">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="description" class="block text-sm font-semibold text-ink">Deskripsi Bahan Ajar</label>
                            <textarea id="description" name="description" rows="4" required class="mt-1.5 field-input">{{ old('description', $module->description) }}</textarea>
                        </div>

                        {{-- Gambar Sampul --}}
                        <div class="sm:col-span-2 rounded-2xl border border-warmcard-border bg-warmcard/40 p-4 space-y-3">
                            <label for="thumbnail" class="block text-sm font-semibold text-ink">Gambar Sampul Kartu Katalog (PNG/JPG/WEBP, maks 4MB)</label>
                            <input id="thumbnail" name="thumbnail" type="file" accept=".png,.jpg,.jpeg,.webp" class="block w-full text-sm text-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border file:border-gray-200 file:bg-white file:text-xs file:font-semibold file:text-ink hover:file:bg-periwinkle-soft">
                            @if ($isEdit && $module->hasThumbnailFile())
                                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-gray-200/70">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ route('assets.thumbnail', $module) }}" alt="Sampul saat ini" class="w-16 h-12 rounded-xl object-cover border border-gray-200 bg-white">
                                        <span class="text-xs font-semibold text-periwinkle-dark">Sampul saat ini aktif. Unggah baru untuk mengganti.</span>
                                    </div>
                                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 border border-red-200 text-xs font-semibold text-red-800 cursor-pointer">
                                        <input type="checkbox" name="remove_thumbnail" value="1" class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                        <span>Hapus sampul ini</span>
                                    </label>
                                </div>
                            @endif
                        </div>

                        {{-- Showcase 1 --}}
                        <div class="rounded-2xl border border-warmcard-border bg-warmcard/40 p-4 flex flex-col justify-between gap-3">
                            <div>
                                <label for="preview_file" class="block text-sm font-semibold text-ink">Showcase Pratinjau 1 (Halaman 1)</label>
                                <p class="mt-0.5 text-xs text-ink-muted">Gambar PNG/JPG/WEBP, PDF, Video, atau Audio.</p>
                                <input id="preview_file" name="preview_file" type="file" accept=".pdf,.png,.jpg,.jpeg,.webp,.mp4,.mp3" class="mt-2.5 block w-full text-sm text-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border file:border-gray-200 file:bg-white file:text-xs file:font-semibold file:text-ink hover:file:bg-periwinkle-soft">
                            </div>
                            @if ($isEdit && $module->hasPreviewFile())
                                <div class="pt-2.5 border-t border-gray-200/70 space-y-2">
                                    @if (str_starts_with((string) $module->preview_mime, 'image/'))
                                        <img src="{{ route('assets.preview', $module) }}" alt="Showcase 1" class="w-full h-28 rounded-xl object-cover border border-gray-200 bg-white">
                                    @else
                                        <p class="text-xs text-periwinkle-dark font-semibold">Showcase 1 terunggah ({{ $module->preview_mime }}).</p>
                                    @endif
                                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 border border-red-200 text-xs font-semibold text-red-800 cursor-pointer">
                                        <input type="checkbox" name="remove_preview_file" value="1" class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                        <span>Hapus showcase 1</span>
                                    </label>
                                </div>
                            @endif
                        </div>

                        {{-- Showcase 2 --}}
                        <div class="rounded-2xl border border-warmcard-border bg-warmcard/40 p-4 flex flex-col justify-between gap-3">
                            <div>
                                <label for="preview_file_2" class="block text-sm font-semibold text-ink">Showcase Pratinjau 2 (Halaman 2 - Opsional)</label>
                                <p class="mt-0.5 text-xs text-ink-muted">Unggah gambar ke-2 agar 2 gambar tampil sekaligus berdampingan.</p>
                                <input id="preview_file_2" name="preview_file_2" type="file" accept=".pdf,.png,.jpg,.jpeg,.webp,.mp4,.mp3" class="mt-2.5 block w-full text-sm text-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border file:border-gray-200 file:bg-white file:text-xs file:font-semibold file:text-ink hover:file:bg-periwinkle-soft">
                            </div>
                            @if ($isEdit && $module->hasPreviewFile2())
                                <div class="pt-2.5 border-t border-gray-200/70 space-y-2">
                                    @if (str_starts_with((string) $module->preview_mime_2, 'image/'))
                                        <img src="{{ route('assets.preview2', $module) }}" alt="Showcase 2" class="w-full h-28 rounded-xl object-cover border border-gray-200 bg-white">
                                    @else
                                        <p class="text-xs text-periwinkle-dark font-semibold">Showcase 2 terunggah ({{ $module->preview_mime_2 }}).</p>
                                    @endif
                                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 border border-red-200 text-xs font-semibold text-red-800 cursor-pointer">
                                        <input type="checkbox" name="remove_preview_file_2" value="1" class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                        <span>Hapus showcase 2</span>
                                    </label>
                                </div>
                            @endif
                        </div>

                        <div class="sm:col-span-2 pt-2">
                            <label for="is_published" class="inline-flex items-center gap-2.5 text-sm font-semibold text-ink">
                                <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $module->is_published)) class="rounded border-gray-300 text-periwinkle focus:ring-periwinkle">
                                <span>Tampilkan bahan ajar ini di katalog halaman depan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="bg-white border-2 border-periwinkle/40 rounded-[24px] p-6 sm:p-7 shadow-soft space-y-5">
                    <div class="flex items-start gap-3">
                        <span class="w-10 h-10 rounded-xl bg-periwinkle-soft text-periwinkle-dark inline-flex items-center justify-center shrink-0">
                            <x-icon name="shield-lock" class="w-5 h-5" />
                        </span>
                        <div>
                            <h2 class="font-heading text-base font-extrabold text-ink">Aset Bahan Ajar Penuh (Terkunci Privat)</h2>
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

                        <div class="rounded-2xl border border-warmcard-border bg-warmcard/40 p-4 space-y-2.5">
                            <label for="full_file" class="block text-sm font-semibold text-ink">Atau Unggah File Penuh ke Penyimpanan Privat (PDF/PPTX/MP4/MP3/ZIP)</label>
                            <input id="full_file" name="full_file" type="file" accept=".pdf,.pptx,.mp4,.mp3,.zip" class="block w-full text-sm text-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border file:border-gray-200 file:bg-white file:text-xs file:font-semibold file:text-ink hover:file:bg-periwinkle-soft">
                            @if ($isEdit && $secret->hasFullFile())
                                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-gray-200/70">
                                    <p class="text-xs text-periwinkle-dark font-semibold">File penuh privat sudah tersimpan (.{{ $secret->full_original_extension ?: 'file' }}).</p>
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
                    <button type="submit" :disabled="submitting" class="btn-dark">
                        <span x-show="!submitting" class="inline-flex items-center gap-2">
                            <x-icon name="check-circle" class="w-4 h-4 text-freshlime" />
                            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Bahan Ajar Baru' }}</span>
                        </span>
                        <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                            <x-icon name="spinner" class="w-4 h-4" />
                            <span>Menyimpan & Memvalidasi File...</span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.site>
