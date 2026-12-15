<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Module;
use App\Models\Order;
use App\Models\PaymentSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, Module $module): RedirectResponse
    {
        if (! $module->is_published) {
            abort(404);
        }

        $user = $request->user();
        $validated = $request->validated();

        if ($user) {
            if ($user->hasPaidFor($module)) {
                return redirect()
                    ->route('orders.my-modules')
                    ->with('status', 'Anda sudah memiliki akses penuh untuk modul ini.');
            }

            $existingPending = Order::query()
                ->where('user_id', $user->id)
                ->where('module_id', $module->id)
                ->where('status', Order::STATUS_PENDING)
                ->latest()
                ->first();

            if ($existingPending) {
                $existingPending->payment_method = $validated['payment_method'];
                $existingPending->save();

                return redirect()
                    ->route('orders.show', $existingPending)
                    ->with('status', 'Pesanan Anda yang masih menunggu pembayaran telah dibuka kembali.');
            }
        } else {
            // Reuse existing pending guest order from this browser session if present.
            $sessionTokens = $this->sessionGuestTokens($request);

            if (count($sessionTokens) > 0) {
                $existingGuestPaid = Order::query()
                    ->whereNull('user_id')
                    ->where('module_id', $module->id)
                    ->where('status', Order::STATUS_PAID)
                    ->whereIn('guest_token', $sessionTokens)
                    ->latest()
                    ->first();

                if ($existingGuestPaid) {
                    return redirect()
                        ->to($existingGuestPaid->accessUrl())
                        ->with('status', 'Pesanan Anda untuk modul ini sudah Lunas. Berkas siap diunduh.');
                }

                $existingGuestPending = Order::query()
                    ->whereNull('user_id')
                    ->where('module_id', $module->id)
                    ->where('status', Order::STATUS_PENDING)
                    ->whereIn('guest_token', $sessionTokens)
                    ->latest()
                    ->first();

                if ($existingGuestPending) {
                    $existingGuestPending->payment_method = $validated['payment_method'];
                    $existingGuestPending->buyer_name = $validated['buyer_name'];
                    $existingGuestPending->buyer_whatsapp = $validated['buyer_whatsapp'];
                    $existingGuestPending->save();

                    return redirect()
                        ->to($existingGuestPending->accessUrl())
                        ->with('status', 'Pesanan Anda yang masih menunggu pembayaran telah dibuka kembali.');
                }
            }
        }

        $order = new Order([
            'order_code' => Order::generateOrderCode(),
            'user_id' => $user?->id,
            'buyer_name' => $validated['buyer_name'] ?? $user?->name,
            'buyer_whatsapp' => $validated['buyer_whatsapp'] ?? null,
            'module_id' => $module->id,
            'payment_method' => $validated['payment_method'],
        ]);

        // Server strictly controls authoritative amount, initial status, and secret guest_token.
        $order->amount = $module->price;
        $order->status = Order::STATUS_PENDING;
        $order->guest_token = Order::generateGuestToken();
        $order->save();

        if (! $user) {
            $this->rememberGuestToken($request, $order->guest_token);
        }

        return redirect()
            ->to($order->accessUrl())
            ->with('status', 'Pesanan berhasil dibuat! Selesaikan pembayaran lalu konfirmasi ke WhatsApp Admin. File otomatis terunduh setelah terverifikasi.');
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorizeOrderAccess($request, $order);

        if ($order->isGuestOrder() && filled($order->guest_token)) {
            $this->rememberGuestToken($request, $order->guest_token);
        }

        $order->load(['module', 'user']);
        $paymentSetting = PaymentSetting::current();

        $secret = null;
        $signedDownloadUrl = null;

        if ($order->isPaid() && $order->module) {
            $secret = $order->module->secret;

            if ($secret && $secret->hasFullFile()) {
                $signedDownloadUrl = $this->makeSignedDownloadUrl($order);
            }
        }

        $statusEndpoint = route('orders.status', array_filter([
            'order' => $order,
            'token' => $order->isGuestOrder() ? $order->guest_token : null,
        ]));

        return view('orders.show', [
            'order' => $order,
            'paymentSetting' => $paymentSetting,
            'whatsappUrl' => $order->whatsappConfirmationUrl($paymentSetting),
            'secret' => $secret,
            'signedDownloadUrl' => $signedDownloadUrl,
            'statusEndpoint' => $statusEndpoint,
        ]);
    }

    public function status(Request $request, Order $order): JsonResponse
    {
        $this->authorizeOrderAccess($request, $order);

        $order->load('module');

        $signedDownloadUrl = null;
        $fullLinkUrl = null;
        $deliveryNotes = null;

        if ($order->isPaid() && $order->module) {
            $secret = $order->module->secret;

            if ($secret) {
                if ($secret->hasFullFile()) {
                    $signedDownloadUrl = $this->makeSignedDownloadUrl($order);
                }

                if ($secret->hasSafeExternalLink()) {
                    $fullLinkUrl = $secret->full_link_url;
                }

                $deliveryNotes = $secret->delivery_notes;
            }
        }

        return response()->json([
            'status' => $order->status,
            'verified_at' => $order->verified_at?->format('d M Y, H:i'),
            'admin_note' => $order->admin_note,
            'signed_download_url' => $signedDownloadUrl,
            'full_link_url' => $fullLinkUrl,
            'delivery_notes' => $deliveryNotes,
        ]);
    }

    public function myModules(Request $request): View
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->with('module')
            ->latest()
            ->get();

        $unlockedSecrets = [];
        $downloadUrls = [];

        foreach ($orders as $order) {
            if ($order->isPaid() && $order->module) {
                $secret = $order->module->secret;
                $unlockedSecrets[$order->id] = $secret;

                if ($secret && $secret->hasFullFile()) {
                    $downloadUrls[$order->id] = $this->makeSignedDownloadUrl($order);
                }
            }
        }

        return view('orders.my-modules', [
            'orders' => $orders,
            'unlockedSecrets' => $unlockedSecrets,
            'downloadUrls' => $downloadUrls,
            'paymentSetting' => PaymentSetting::current(),
        ]);
    }

    private function authorizeOrderAccess(Request $request, Order $order): void
    {
        $user = $request->user();

        if ($user && ($user->isAdmin() || $order->user_id === $user->id)) {
            return;
        }

        $providedToken = $request->query('token');
        $sessionTokens = $this->sessionGuestTokens($request);

        if ($order->hasValidGuestToken(is_string($providedToken) ? $providedToken : null, $sessionTokens)) {
            return;
        }

        Log::warning('security.order_access_denied', [
            'order_id' => $order->id,
            'user_id' => $user?->id,
            'ip' => $request->ip(),
        ]);

        abort(403, 'Anda tidak memiliki izin untuk mengakses pesanan ini.');
    }

    private function makeSignedDownloadUrl(Order $order): string
    {
        $params = [
            'module' => $order->module->id,
            'order' => $order->id,
        ];

        if ($order->isGuestOrder() && filled($order->guest_token)) {
            $params['token'] = $order->guest_token;
        }

        return URL::temporarySignedRoute(
            'modules.download-full',
            now()->addMinutes(5),
            $params
        );
    }

    /**
     * @return array<int, string>
     */
    private function sessionGuestTokens(Request $request): array
    {
        $tokens = $request->session()->get('guest_order_tokens', []);

        return is_array($tokens) ? array_values(array_filter($tokens, 'is_string')) : [];
    }

    private function rememberGuestToken(Request $request, string $token): void
    {
        $tokens = $this->sessionGuestTokens($request);

        if (! in_array($token, $tokens, true)) {
            $tokens[] = $token;
            // Keep at most 30 recent guest order tokens in session
            $tokens = array_slice($tokens, -30);
            $request->session()->put('guest_order_tokens', $tokens);
        }
    }
}
