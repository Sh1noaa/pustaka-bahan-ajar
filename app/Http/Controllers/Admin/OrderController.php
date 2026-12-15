<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status', 'all');
        if (! in_array($statusFilter, ['all', Order::STATUS_PENDING, Order::STATUS_PAID, Order::STATUS_REJECTED], true)) {
            $statusFilter = 'all';
        }

        $orders = Order::query()
            ->with(['user', 'module.secret'])
            ->when($statusFilter !== 'all', fn ($q) => $q->where('status', $statusFilter))
            ->latest()
            ->get();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('updateStatus', $order);

        $status = $request->validated('status');
        $note = $request->validated('admin_note');

        if ($status === Order::STATUS_PAID) {
            $order->markAsPaid($note);
            $message = 'Pesanan ' . $order->order_code . ' ditandai Lunas. Akses bahan ajar penuh telah dibuka untuk pembeli.';
        } else {
            $order->markAsRejected($note);
            $message = 'Pesanan ' . $order->order_code . ' ditandai Ditolak.';
        }

        Log::info('audit.order_status_updated', [
            'order_id' => $order->id,
            'order_code' => $order->order_code,
            'new_status' => $status,
            'admin_id' => $request->user()?->id,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.orders.index', ['status' => $request->query('status', 'all')])
            ->with('status', $message);
    }
}
