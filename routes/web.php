<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ModuleController as AdminModuleController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentSettingController as AdminPaymentSettingController;
use App\Http\Controllers\Admin\TwoFactorController as AdminTwoFactorController;
use App\Http\Controllers\AssetStreamController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public Catalog & Showcase
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/items', [CatalogController::class, 'items'])
    ->middleware('throttle:catalog-search')
    ->name('catalog.items');
Route::get('/modules/{slug}', [CatalogController::class, 'show'])->name('modules.show');

// Controlled Asset Streaming (stored outside public/ to prevent web-server RCE)
Route::get('/assets/modules/{module}/thumbnail', [AssetStreamController::class, 'thumbnail'])
    ->name('assets.thumbnail');
Route::get('/assets/modules/{module}/preview', [AssetStreamController::class, 'preview'])
    ->name('assets.preview');
Route::get('/assets/modules/{module}/preview-2', [AssetStreamController::class, 'preview2'])
    ->name('assets.preview2');
Route::get('/assets/payment/qris', [AssetStreamController::class, 'qris'])
    ->name('assets.qris');

// Role-aware dashboard redirect
Route::get('/dashboard', function (Request $request) {
    if ($request->user()?->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('orders.my-modules');
})->middleware(['auth'])->name('dashboard');

// Guest & Authenticated Direct Checkout + Secure Order Access (Anti-IDOR via owner or 64-char guest_token)
Route::post('/modules/{module}/orders', [OrderController::class, 'store'])
    ->middleware('throttle:order-create')
    ->name('orders.store');

Route::get('/orders/{order}', [OrderController::class, 'show'])
    ->name('orders.show');

Route::get('/orders/{order}/status', [OrderController::class, 'status'])
    ->middleware('throttle:120,1')
    ->name('orders.status');

Route::get('/modules/{module}/download-full', [AssetStreamController::class, 'downloadFull'])
    ->middleware(['signed', 'throttle:module-download'])
    ->name('modules.download-full');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    Route::get('/my-modules', [OrderController::class, 'myModules'])
        ->name('orders.my-modules');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin-only Routes
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/modules', [AdminModuleController::class, 'index'])->name('modules.index');
        Route::get('/modules/create', [AdminModuleController::class, 'create'])->name('modules.create');
        Route::post('/modules', [AdminModuleController::class, 'store'])->name('modules.store');
        Route::get('/modules/{module}/edit', [AdminModuleController::class, 'edit'])->name('modules.edit');
        Route::put('/modules/{module}', [AdminModuleController::class, 'update'])->name('modules.update');
        Route::delete('/modules/{module}', [AdminModuleController::class, 'destroy'])->name('modules.destroy');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.update-status');

        Route::get('/settings', [AdminPaymentSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminPaymentSettingController::class, 'update'])->name('settings.update');

        Route::get('/security/2fa', [AdminTwoFactorController::class, 'showSetup'])->name('security.2fa');
        Route::post('/security/2fa/enable', [AdminTwoFactorController::class, 'enable'])
            ->middleware('throttle:5,1')
            ->name('security.2fa.enable');
        Route::delete('/security/2fa', [AdminTwoFactorController::class, 'disable'])
            ->middleware('throttle:5,1')
            ->name('security.2fa.disable');
        Route::post('/security/revoke-sessions', [AdminTwoFactorController::class, 'revokeAllSessions'])
            ->name('security.revoke-sessions');
        Route::delete('/security/blocked-ips', [AdminTwoFactorController::class, 'unblockIp'])
            ->name('security.unblock-ip');

        Route::get('/2fa-challenge', [AdminTwoFactorController::class, 'showChallenge'])->name('2fa.challenge');
        Route::post('/2fa-challenge', [AdminTwoFactorController::class, 'verifyChallenge'])
            ->middleware('throttle:5,1')
            ->name('2fa.verify');
    });

require __DIR__.'/auth.php';
