<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalModules = Module::query()->count();
        $publishedModules = Module::query()->where('is_published', true)->count();
        $pendingOrdersCount = Order::query()->where('status', Order::STATUS_PENDING)->count();
        $paidOrdersCount = Order::query()->where('status', Order::STATUS_PAID)->count();
        $verifiedRevenue = (int) Order::query()->where('status', Order::STATUS_PAID)->sum('amount');

        $recentOrders = Order::query()
            ->with(['user', 'module'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'totalModules' => $totalModules,
            'publishedModules' => $publishedModules,
            'pendingOrdersCount' => $pendingOrdersCount,
            'paidOrdersCount' => $paidOrdersCount,
            'verifiedRevenue' => $verifiedRevenue,
            'recentOrders' => $recentOrders,
        ]);
    }
}
