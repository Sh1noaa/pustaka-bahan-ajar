<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreModuleRequest;
use App\Http\Requests\UpdateModuleRequest;
use App\Models\Module;
use App\Models\ModuleSecret;
use App\Services\SecureFileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function __construct(
        private readonly SecureFileUploadService $uploadService
    ) {}

    public function index(): View
    {
        Gate::authorize('manage', Module::class);

        $modules = Module::query()
            ->with('secret')
            ->withCount('orders')
            ->latest()
            ->get();

        return view('admin.modules.index', [
            'modules' => $modules,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('manage', Module::class);

        return view('admin.modules.form', [
            'module' => new Module(['format' => 'pdf', 'price' => 35000, 'is_published' => true]),
            'secret' => new ModuleSecret(),
            'isEdit' => false,
        ]);
    }

    public function store(StoreModuleRequest $request): RedirectResponse
    {
        Gate::authorize('manage', Module::class);

        $validated = $request->validated();

        $thumbnailResult = $request->hasFile('thumbnail')
            ? $this->uploadService->store($request->file('thumbnail'), 'image', 'thumbnail')
            : null;

        $previewResult = $request->hasFile('preview_file')
            ? $this->uploadService->store($request->file('preview_file'), 'preview', 'preview_file')
            : null;

        $previewResult2 = $request->hasFile('preview_file_2')
            ? $this->uploadService->store($request->file('preview_file_2'), 'preview', 'preview_file_2')
            : null;

        $fullResult = $request->hasFile('full_file')
            ? $this->uploadService->store($request->file('full_file'), 'full', 'full_file')
            : null;

        DB::transaction(function () use ($validated, $thumbnailResult, $previewResult, $previewResult2, $fullResult): void {
            $slug = $this->uniqueSlug($validated['title']);

            $module = Module::query()->create([
                'slug' => $slug,
                'title' => $validated['title'],
                'subject' => $validated['subject'] ?? null,
                'description' => $validated['description'],
                'format' => $validated['format'],
                'price' => (int) $validated['price'],
                'preview_pages_info' => $validated['preview_pages_info'] ?? null,
                'thumbnail_path' => $thumbnailResult['path'] ?? null,
                'preview_path' => $previewResult['path'] ?? null,
                'preview_mime' => $previewResult['mime'] ?? null,
                'preview_path_2' => $previewResult2['path'] ?? null,
                'preview_mime_2' => $previewResult2['mime'] ?? null,
                'is_published' => (bool) ($validated['is_published'] ?? false),
            ]);

            ModuleSecret::query()->create([
                'module_id' => $module->id,
                'full_link_url' => filled($validated['full_link_url'] ?? null) ? trim($validated['full_link_url']) : null,
                'full_storage_path' => $fullResult['path'] ?? null,
                'full_original_extension' => $fullResult['extension'] ?? null,
                'delivery_notes' => $validated['delivery_notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.modules.index')
            ->with('status', 'Bahan ajar baru berhasil disimpan dan langsung tersedia di katalog.');
    }

    public function edit(Module $module): View
    {
        Gate::authorize('manage', Module::class);

        $module->load('secret');

        return view('admin.modules.form', [
            'module' => $module,
            'secret' => $module->secret ?? new ModuleSecret(['module_id' => $module->id]),
            'isEdit' => true,
        ]);
    }

    public function update(UpdateModuleRequest $request, Module $module): RedirectResponse
    {
        Gate::authorize('manage', Module::class);

        $validated = $request->validated();
        $module->load('secret');

        $removeThumbnail = (bool) ($validated['remove_thumbnail'] ?? false);
        $removePreview1 = (bool) ($validated['remove_preview_file'] ?? false);
        $removePreview2 = (bool) ($validated['remove_preview_file_2'] ?? false);
        $removeFull = (bool) ($validated['remove_full_file'] ?? false);

        $newThumbnail = $request->hasFile('thumbnail')
            ? $this->uploadService->store($request->file('thumbnail'), 'image', 'thumbnail')
            : null;

        $newPreview = $request->hasFile('preview_file')
            ? $this->uploadService->store($request->file('preview_file'), 'preview', 'preview_file')
            : null;

        $newPreview2 = $request->hasFile('preview_file_2')
            ? $this->uploadService->store($request->file('preview_file_2'), 'preview', 'preview_file_2')
            : null;

        $newFull = $request->hasFile('full_file')
            ? $this->uploadService->store($request->file('full_file'), 'full', 'full_file')
            : null;

        $oldThumbnail = $module->thumbnail_path;
        $oldPreview = $module->preview_path;
        $oldPreview2 = $module->preview_path_2;
        $oldFull = $module->secret?->full_storage_path;

        DB::transaction(function () use (
            $module,
            $validated,
            $newThumbnail,
            $newPreview,
            $newPreview2,
            $newFull,
            $removeThumbnail,
            $removePreview1,
            $removePreview2,
            $removeFull
        ): void {
            $nextThumbnail = $newThumbnail ? $newThumbnail['path'] : ($removeThumbnail ? null : $module->thumbnail_path);
            $nextPreview1 = $newPreview ? $newPreview['path'] : ($removePreview1 ? null : $module->preview_path);
            $nextPreviewMime1 = $newPreview ? $newPreview['mime'] : ($removePreview1 ? null : $module->preview_mime);
            $nextPreview2 = $newPreview2 ? $newPreview2['path'] : ($removePreview2 ? null : $module->preview_path_2);
            $nextPreviewMime2 = $newPreview2 ? $newPreview2['mime'] : ($removePreview2 ? null : $module->preview_mime_2);

            $module->update([
                'title' => $validated['title'],
                'subject' => $validated['subject'] ?? null,
                'description' => $validated['description'],
                'format' => $validated['format'],
                'price' => (int) $validated['price'],
                'preview_pages_info' => $validated['preview_pages_info'] ?? null,
                'thumbnail_path' => $nextThumbnail,
                'preview_path' => $nextPreview1,
                'preview_mime' => $nextPreviewMime1,
                'preview_path_2' => $nextPreview2,
                'preview_mime_2' => $nextPreviewMime2,
                'is_published' => (bool) ($validated['is_published'] ?? false),
            ]);

            $secret = $module->secret ?? new ModuleSecret(['module_id' => $module->id]);
            $secret->full_link_url = filled($validated['full_link_url'] ?? null) ? trim($validated['full_link_url']) : null;
            if ($newFull) {
                $secret->full_storage_path = $newFull['path'];
                $secret->full_original_extension = $newFull['extension'];
            } elseif ($removeFull) {
                $secret->full_storage_path = null;
                $secret->full_original_extension = null;
            }
            $secret->delivery_notes = $validated['delivery_notes'] ?? null;
            $secret->save();
        });

        if ($newThumbnail || $removeThumbnail) {
            $this->uploadService->deleteIfExists($oldThumbnail);
        }
        if ($newPreview || $removePreview1) {
            $this->uploadService->deleteIfExists($oldPreview);
        }
        if ($newPreview2 || $removePreview2) {
            $this->uploadService->deleteIfExists($oldPreview2);
        }
        if ($newFull || $removeFull) {
            $this->uploadService->deleteIfExists($oldFull);
        }

        return redirect()
            ->route('admin.modules.index')
            ->with('status', 'Perubahan bahan ajar berhasil disimpan.');
    }

    public function destroy(Module $module): RedirectResponse
    {
        Gate::authorize('manage', Module::class);

        $module->load('secret');

        $thumbnail = $module->thumbnail_path;
        $preview = $module->preview_path;
        $preview2 = $module->preview_path_2;
        $full = $module->secret?->full_storage_path;

        $module->delete();

        $this->uploadService->deleteIfExists($thumbnail);
        $this->uploadService->deleteIfExists($preview);
        $this->uploadService->deleteIfExists($preview2);
        $this->uploadService->deleteIfExists($full);

        return redirect()
            ->route('admin.modules.index')
            ->with('status', 'Bahan ajar beserta berkas terkait berhasil dihapus.');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'bahan-ajar';
        $slug = $base;
        $suffix = 2;

        while (Module::query()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }
}
