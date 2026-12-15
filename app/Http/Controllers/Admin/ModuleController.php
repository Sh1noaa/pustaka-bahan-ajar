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

        $fullResult = $request->hasFile('full_file')
            ? $this->uploadService->store($request->file('full_file'), 'full', 'full_file')
            : null;

        DB::transaction(function () use ($validated, $thumbnailResult, $previewResult, $fullResult): void {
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
            ->with('status', 'Modul ajar baru berhasil disimpan dengan proteksi aset privat.');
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

        $newThumbnail = $request->hasFile('thumbnail')
            ? $this->uploadService->store($request->file('thumbnail'), 'image', 'thumbnail')
            : null;

        $newPreview = $request->hasFile('preview_file')
            ? $this->uploadService->store($request->file('preview_file'), 'preview', 'preview_file')
            : null;

        $newFull = $request->hasFile('full_file')
            ? $this->uploadService->store($request->file('full_file'), 'full', 'full_file')
            : null;

        $oldThumbnail = $module->thumbnail_path;
        $oldPreview = $module->preview_path;
        $oldFull = $module->secret?->full_storage_path;

        DB::transaction(function () use ($module, $validated, $newThumbnail, $newPreview, $newFull): void {
            $module->update([
                'title' => $validated['title'],
                'subject' => $validated['subject'] ?? null,
                'description' => $validated['description'],
                'format' => $validated['format'],
                'price' => (int) $validated['price'],
                'preview_pages_info' => $validated['preview_pages_info'] ?? null,
                'thumbnail_path' => $newThumbnail ? $newThumbnail['path'] : $module->thumbnail_path,
                'preview_path' => $newPreview ? $newPreview['path'] : $module->preview_path,
                'preview_mime' => $newPreview ? $newPreview['mime'] : $module->preview_mime,
                'is_published' => (bool) ($validated['is_published'] ?? false),
            ]);

            $secret = $module->secret ?? new ModuleSecret(['module_id' => $module->id]);
            $secret->full_link_url = filled($validated['full_link_url'] ?? null) ? trim($validated['full_link_url']) : null;
            if ($newFull) {
                $secret->full_storage_path = $newFull['path'];
                $secret->full_original_extension = $newFull['extension'];
            }
            $secret->delivery_notes = $validated['delivery_notes'] ?? null;
            $secret->save();
        });

        if ($newThumbnail) {
            $this->uploadService->deleteIfExists($oldThumbnail);
        }
        if ($newPreview) {
            $this->uploadService->deleteIfExists($oldPreview);
        }
        if ($newFull) {
            $this->uploadService->deleteIfExists($oldFull);
        }

        return redirect()
            ->route('admin.modules.index')
            ->with('status', 'Perubahan modul ajar berhasil disimpan.');
    }

    public function destroy(Module $module): RedirectResponse
    {
        Gate::authorize('manage', Module::class);

        $module->load('secret');
        $paths = [
            $module->thumbnail_path,
            $module->preview_path,
            $module->secret?->full_storage_path,
        ];

        $module->delete();

        foreach ($paths as $path) {
            $this->uploadService->deleteIfExists($path);
        }

        return redirect()
            ->route('admin.modules.index')
            ->with('status', 'Modul ajar beserta aset privatnya telah dihapus.');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'modul-ajar';
        $slug = $base;
        $counter = 2;

        while (Module::query()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
