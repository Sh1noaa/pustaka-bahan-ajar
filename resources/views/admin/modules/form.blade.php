<x-layouts.site :title="$isEdit ? 'Edit Modul - Admin' : 'Tambah Modul - Admin'">
    <section class="bg-warmcard/60 py-8 sm:py-14 flex-1">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('admin.modules.index') }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-ink-muted hover:text-ink transition-colors">
                <x-icon name="chevron-left" class="w-4 h-4" />
                <span>Kembali ke Daftar Modul</span>
            </a>

            <h1 class="mt-2 font-heading text-2xl sm:text-3xl font-extrabold text-ink">
                {{ $isEdit ? 'Edit Modul Ajar' : 'Tambah Modul Ajar Baru' }}
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                Pisahkan file pratinjau showcase (publik) dengan tautan atau file modul penuh (privat).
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
                            <label for="title" class="block text-sm font-semibold text-ink">Judul Modul Ajar</label>
                            <input id="title" name="title" type="text" required value="{{ old('title', $module->title) }}" class="mt-1.5 field-input" placeholder="Contoh: Modul Ajar Informatika Kelas X">
                        </div>

                        <div>
                            <label for="format" class="block text-sm font-semibold text-ink">Format Modul</label>
                            <select id="format" name="format" required class="mt-1.5 field-input">
                                <option value="pdf" @selected(old('format', $module->format) === 'pdf')>PDF</option>
                                <option value="pptx" @selected(old('format', $module->format) === 'pptx')>PPTX</option>
                                <option value="video" @selected(old('format', $module->format) === 'video')>Video</option>
                                <option value="audio" @selected(old('format', $module->format) === 'audio')>Audio</option>
                            </select>
                        </div>

                        <div>
                            <label for="price" class="block text-sm font-semibold text-ink">Harga (Rupiah)</label>
                            <input id="price" name="price" type="number" min="0" step="500" required value="{{ old('price', $module->price) }}" class="mt-1.5 field-input tabular-nums">
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-semibold text-ink">Mata Pelajaran / Topik (Opsional)</label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject', $module->subject) }}" class="mt-1.5 field-input" placeholder="Contoh: Matematika, Informatika">
                        </div>

                        <div>
                            <label for="preview_pages_info" class="block text-sm font-semibold text-ink">Label Info Pratinjau</label>
                            <input id="preview_pages_info" name="preview_pages_info" type="text" value="{{ old('preview_pages_info', $module->preview_pages_info) }}" class="mt-1.5 field-input" placeholder="Contoh: Showcase 2 halaman pertama PDF">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="description" class="block text-sm font-semibold text-ink">Deskripsi Modul</label>
                            <textarea id="description" name="description" rows="4" required class="mt-1.5 field-input">{{ old('description', $module->description) }}</textarea>
                        </div>

                        <div class="flex flex-col justify-between">
                            <label for="thumbnail" class="block text-sm font-semibold text-ink">Gambar Sampul (PNG/JPG/WEBP, maks 4MB)</label>
                            <div>
                                <input id="thumbnail" name="thumbnail" type="file" accept=".png,.jpg,.jpeg,.webp" class="mt-2 block w-full text-sm text-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border file:border-gray-200 file:bg-warmcard file:text-xs file:font-semibold file:text-ink hover:file:bg-periwinkle-soft">
                                @if ($isEdit && $module->hasThumbnailFile())
                                    <p class="mt-1.5 text-xs text-periwinkle-dark font-semibold">Sampul sudah terunggah. Unggah baru untuk mengganti.</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col justify-between">
                            <label for="preview_file" class="block text-sm font-semibold text-ink">File Showcase (PDF 1-2 Hal / Media, maks 25MB)</label>
                            <div>
                                <input id="preview_file" name="preview_file" type="file" accept=".pdf,.png,.jpg,.jpeg,.webp,.mp4,.mp3" class="mt-2 block w-full text-sm text-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border file:border-gray-200 file:bg-warmcard file:text-xs file:font-semibold file:text-ink hover:file:bg-periwinkle-soft">
                                @if ($isEdit && $module->hasPreviewFile())
                                    <p class="mt-1.5 text-xs text-periwinkle-dark font-semibold">File showcase sudah terunggah ({{ $module->preview_mime }}).</p>
                                @endif
                            </div>
                        </div>

                        <div class="sm:col-span-2 pt-2">
                            <label for="is_published" class="inline-flex items-center gap-2.5 text-sm font-semibold text-ink">
                                <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $module->is_published)) class="rounded border-gray-300 text-periwinkle focus:ring-periwinkle">
                                <span>Tampilkan modul ini di katalog publik</span>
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
                            <h2 class="font-heading text-base font-extrabold text-ink">Aset Modul Penuh (Terkunci Privat)</h2>
                            <p class="mt-0.5 text-xs sm:text-sm text-ink-muted">
                                Disimpan di tabel rahasia terpisah dan tidak pernah ditampilkan ke publik sebelum Admin menandai pesanan Lunas.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="full_link_url" class="block text-sm font-semibold text-ink">Tautan Modul Penuh (Wajib https://, misal Google Drive)</label>
                            <input id="full_link_url" name="full_link_url" type="url" value="{{ old('full_link_url', $secret->full_link_url) }}" class="mt-1.5 field-input" placeholder="https://drive.google.com/...">
                        </div>

                        <div>
                            <label for="full_file" class="block text-sm font-semibold text-ink">Atau Unggah File Penuh ke Penyimpanan Privat (PDF/PPTX/MP4/MP3/ZIP, maks 100MB)</label>
                            <input id="full_file" name="full_file" type="file" accept=".pdf,.pptx,.mp4,.mp3,.zip" class="mt-1.5 block w-full text-sm text-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border file:border-gray-200 file:bg-warmcard file:text-xs file:font-semibold file:text-ink hover:file:bg-periwinkle-soft">
                            @if ($isEdit && $secret->hasFullFile())
                                <p class="mt-1.5 text-xs text-periwinkle-dark font-semibold">File penuh privat sudah tersimpan di server (tautan unduh sementara aktif untuk pembeli Lunas).</p>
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
                            <span>{{ $isEdit ? 'Simpan Perubahan Modul' : 'Simpan Modul Baru' }}</span>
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
