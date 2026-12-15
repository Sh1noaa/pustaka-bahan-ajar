<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Order;
use App\Models\PaymentSetting;
use App\Services\PptxShowcaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $selectedFormat = $this->sanitizeFormat($request->query('format'));
        $search = trim((string) $request->query('q', ''));

        $featuredModules = Module::query()
            ->where('is_published', true)
            ->latest()
            ->take(5)
            ->get();

        $modules = $this->catalogQuery($selectedFormat, $search)->get();

        return view('catalog.index', [
            'featuredModules' => $featuredModules,
            'modules' => $modules,
            'selectedFormat' => $selectedFormat,
            'search' => $search,
        ]);
    }

    public function items(Request $request): JsonResponse
    {
        $selectedFormat = $this->sanitizeFormat($request->query('format'));
        $search = trim((string) $request->query('q', ''));

        $modules = $this->catalogQuery($selectedFormat, $search)->get();

        // Only serialize safe public fields. module_secrets is NEVER queried here.
        $payload = $modules->map(fn (Module $module) => [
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
            'has_preview' => $module->hasAnyPreview(),
            'thumbnail_url' => $module->hasThumbnailFile() ? route('assets.thumbnail', $module) : null,
            'detail_url' => route('modules.show', $module->slug),
        ])->values();

        return response()->json([
            'items' => $payload,
            'count' => $payload->count(),
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $query = Module::query()->where('slug', $slug);

        if (! $request->user()?->isAdmin()) {
            $query->where('is_published', true);
        }

        // Explicitly NEVER eager-load secret() on the public module showcase page.
        $module = $query->firstOrFail();

        $existingPaidOrder = null;
        $existingPendingOrder = null;

        if ($request->user()) {
            $existingPaidOrder = Order::query()
                ->where('user_id', $request->user()->id)
                ->where('module_id', $module->id)
                ->where('status', Order::STATUS_PAID)
                ->latest()
                ->first();

            if (! $existingPaidOrder) {
                $existingPendingOrder = Order::query()
                    ->where('user_id', $request->user()->id)
                    ->where('module_id', $module->id)
                    ->where('status', Order::STATUS_PENDING)
                    ->latest()
                    ->first();
            }
        } else {
            $sessionTokens = $request->session()->get('guest_order_tokens', []);
            $sessionTokens = is_array($sessionTokens) ? array_values(array_filter($sessionTokens, 'is_string')) : [];

            if (count($sessionTokens) > 0) {
                $existingPaidOrder = Order::query()
                    ->whereNull('user_id')
                    ->where('module_id', $module->id)
                    ->where('status', Order::STATUS_PAID)
                    ->whereIn('guest_token', $sessionTokens)
                    ->latest()
                    ->first();

                if (! $existingPaidOrder) {
                    $existingPendingOrder = Order::query()
                        ->whereNull('user_id')
                        ->where('module_id', $module->id)
                        ->where('status', Order::STATUS_PENDING)
                        ->whereIn('guest_token', $sessionTokens)
                        ->latest()
                        ->first();
                }
            }
        }

        $paymentSetting = PaymentSetting::current();

        $pptxPreview = null;
        if ($module->hasPreviewFile() && str_ends_with(strtolower((string) $module->preview_path), '.pptx')) {
            $pptxPreview = PptxShowcaseService::extractPreviewSlides($module->preview_path, 3);
        }

        return view('catalog.show', [
            'module' => $module,
            'existingPaidOrder' => $existingPaidOrder,
            'existingPendingOrder' => $existingPendingOrder,
            'paymentSetting' => $paymentSetting,
            'pptxPreview' => $pptxPreview,
        ]);
    }

    private function sanitizeFormat(mixed $format): string
    {
        $value = strtolower(trim((string) $format));

        return in_array($value, Module::FORMATS, true) ? $value : 'all';
    }

    private function catalogQuery(string $format, string $search)
    {
        return Module::query()
            ->where('is_published', true)
            ->when($format !== 'all', fn ($q) => $q->where('format', $format))
            ->when($search !== '', function ($q) use ($search) {
                $term = '%' . addcslashes($search, '%_\\') . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('title', 'like', $term)
                        ->orWhere('subject', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->latest();
    }
}
