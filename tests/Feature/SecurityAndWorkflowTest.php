<?php

namespace Tests\Feature;

use App\Models\Module;
use App\Models\ModuleSecret;
use App\Models\Order;
use App\Models\PaymentSetting;
use App\Models\User;
use App\Services\SecurityIncidentService;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class SecurityAndWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $admin = User::factory()->create(['email' => 'admin-test@example.com']);
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        return $admin;
    }

    private function createPublishedModuleWithSecret(string $secretUrl = 'https://drive.google.com/secret-folder-xyz-999'): Module
    {
        $module = Module::query()->create([
            'slug' => 'modul-keamanan-siber-' . uniqid(),
            'title' => 'Modul Keamanan Siber',
            'subject' => 'Informatika',
            'description' => 'Materi keamanan aplikasi web dan otorisasi.',
            'format' => 'pdf',
            'price' => 50000,
            'preview_pages_info' => '2 halaman contoh PDF',
            'is_published' => true,
        ]);

        ModuleSecret::query()->create([
            'module_id' => $module->id,
            'full_link_url' => $secretUrl,
            'delivery_notes' => 'Catatan akses privat rahasia.',
        ]);

        return $module;
    }

    public function test_http_security_headers_are_present(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertNotEmpty($response->headers->get('Content-Security-Policy'));
    }

    public function test_regular_user_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/modules')->assertForbidden();
        $this->actingAs($user)->get('/admin/orders')->assertForbidden();
        $this->actingAs($user)->get('/admin/settings')->assertForbidden();
    }

    public function test_public_catalog_and_showcase_never_leak_module_secrets(): void
    {
        $secretLink = 'https://drive.google.com/ultra-secret-link-do-not-leak';
        $module = $this->createPublishedModuleWithSecret($secretLink);

        $catalogResponse = $this->get('/');
        $catalogResponse->assertOk();
        $catalogResponse->assertDontSee($secretLink);

        $jsonResponse = $this->getJson('/catalog/items');
        $jsonResponse->assertOk();
        $this->assertStringNotContainsString($secretLink, $jsonResponse->getContent());

        $showResponse = $this->get(route('modules.show', $module->slug));
        $showResponse->assertOk();
        $showResponse->assertDontSee($secretLink);
    }

    public function test_order_creation_enforces_server_price_and_pending_status(): void
    {
        $user = User::factory()->create();
        $module = $this->createPublishedModuleWithSecret();

        // Attacker attempts to spoof amount=1 and status=paid
        $response = $this->actingAs($user)->post(route('orders.store', $module), [
            'payment_method' => 'qris',
            'amount' => 1,
            'status' => 'paid',
        ]);

        $order = Order::query()->where('user_id', $user->id)->firstOrFail();

        $response->assertRedirect(route('orders.show', $order));
        $this->assertSame(50000, $order->amount);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
    }

    public function test_user_cannot_view_another_users_order_idor_protection(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $module = $this->createPublishedModuleWithSecret();

        $orderOfB = new Order([
            'order_code' => Order::generateOrderCode(),
            'user_id' => $userB->id,
            'module_id' => $module->id,
            'payment_method' => 'qris',
        ]);
        $orderOfB->amount = $module->price;
        $orderOfB->status = Order::STATUS_PENDING;
        $orderOfB->save();

        $this->actingAs($userA)
            ->get(route('orders.show', $orderOfB))
            ->assertForbidden();
    }

    public function test_pending_order_hides_secret_and_blocks_signed_download_until_admin_marks_paid(): void
    {
        Storage::fake('local');
        PaymentSetting::query()->create([
            'whatsapp_number' => '628111222333',
            'bank_accounts' => [],
        ]);

        $admin = $this->createAdmin();
        $buyer = User::factory()->create();
        $otherUser = User::factory()->create();

        $secretLink = 'https://drive.google.com/paid-module-access-token';
        $module = $this->createPublishedModuleWithSecret($secretLink);

        Storage::disk('local')->put('module-full/private-doc.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");
        $module->secret->update([
            'full_storage_path' => 'module-full/private-doc.pdf',
            'full_original_extension' => 'pdf',
        ]);

        // Buyer creates pending order
        $this->actingAs($buyer)->post(route('orders.store', $module), [
            'payment_method' => 'bank_transfer',
        ]);

        $order = Order::query()->where('user_id', $buyer->id)->firstOrFail();

        // While pending: secret link is hidden, WhatsApp confirmation URL is shown
        $pendingPage = $this->actingAs($buyer)->get(route('orders.show', $order));
        $pendingPage->assertOk();
        $pendingPage->assertDontSee($secretLink);
        $pendingPage->assertSee('https://wa.me/628111222333?text=', false);

        // Even with a valid signed URL, buyer cannot download before order is paid
        $signedUrl = URL::temporarySignedRoute('modules.download-full', now()->addMinutes(5), ['module' => $module->id]);
        $this->actingAs($buyer)->get($signedUrl)->assertForbidden();

        // Admin marks order as paid
        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => Order::STATUS_PAID,
                'admin_note' => 'Mutasi BCA cocok',
            ])
            ->assertRedirect();

        // Now buyer sees the full link and can download via temporary signed URL
        $paidPage = $this->actingAs($buyer)->get(route('orders.show', $order));
        $paidPage->assertOk();
        $paidPage->assertSee($secretLink);

        $this->actingAs($buyer)->get($signedUrl)->assertOk();

        // Another user borrowing the exact same signed URL is still blocked (403)
        $this->actingAs($otherUser)->get($signedUrl)->assertForbidden();
    }

    public function test_admin_upload_rejects_php_svg_html_and_unsafe_urls(): void
    {
        Storage::fake('local');
        $admin = $this->createAdmin();

        $phpPayload = UploadedFile::fake()->createWithContent('shell.php', '<?php echo "pwned"; ?>');
        $this->actingAs($admin)->post(route('admin.modules.store'), [
            'title' => 'Test RCE',
            'description' => 'Testing upload rejection.',
            'format' => 'pdf',
            'price' => 10000,
            'preview_file' => $phpPayload,
        ])->assertSessionHasErrors('preview_file');

        $svgPayload = UploadedFile::fake()->createWithContent('xss.svg', '<svg onload="alert(1)"></svg>');
        $this->actingAs($admin)->post(route('admin.modules.store'), [
            'title' => 'Test SVG XSS',
            'description' => 'Testing SVG rejection.',
            'format' => 'pdf',
            'price' => 10000,
            'thumbnail' => $svgPayload,
        ])->assertSessionHasErrors('thumbnail');

        $this->actingAs($admin)->post(route('admin.modules.store'), [
            'title' => 'Test Javascript URL',
            'description' => 'Testing URL scheme validation.',
            'format' => 'pdf',
            'price' => 10000,
            'full_link_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('full_link_url');
    }

    public function test_user_role_cannot_be_escalated_via_mass_assignment(): void
    {
        $user = User::factory()->create();
        $user->fill(['role' => User::ROLE_ADMIN]);
        $user->save();

        $this->assertFalse($user->fresh()->isAdmin());
    }

    public function test_guest_can_purchase_without_login_and_auto_download_unlocks_when_paid_with_anti_idor(): void
    {
        Storage::fake('local');
        PaymentSetting::current()->update(['whatsapp_number' => '628111222333']);

        $admin = $this->createAdmin();
        $secretLink = 'https://drive.google.com/guest-paid-secret';
        $module = $this->createPublishedModuleWithSecret($secretLink);

        Storage::disk('local')->put('module-full/guest-doc.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");
        $module->secret->update([
            'full_storage_path' => 'module-full/guest-doc.pdf',
            'full_original_extension' => 'pdf',
        ]);

        // 1. Guest creates order directly without logging in
        $response = $this->post(route('orders.store', $module), [
            'buyer_name' => 'Ibu Rina',
            'buyer_whatsapp' => '081234567890',
            'payment_method' => 'qris',
            'amount' => 1,
            'status' => Order::STATUS_PAID,
        ]);

        $order = Order::query()->whereNull('user_id')->firstOrFail();
        $this->assertSame($module->price, $order->amount);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame('Ibu Rina', $order->buyer_name);
        $this->assertNotEmpty($order->guest_token);
        $response->assertRedirect($order->accessUrl());

        // 2. Anti-IDOR: another unauthenticated visitor without token or session gets 403
        $this->flushSession();
        $this->get(route('orders.show', $order))->assertForbidden();
        $this->get(route('orders.status', $order))->assertForbidden();
        $this->get(route('orders.show', ['order' => $order, 'token' => 'wrong-token']))->assertForbidden();

        // 3. Guest with valid token sees pending status and NO secret/download URL
        $statusPending = $this->getJson(route('orders.status', ['order' => $order, 'token' => $order->guest_token]));
        $statusPending->assertOk()->assertJson([
            'status' => Order::STATUS_PENDING,
            'signed_download_url' => null,
            'full_link_url' => null,
        ]);

        // 4. Admin marks guest order as paid
        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => Order::STATUS_PAID,
                'admin_note' => 'QRIS diterima',
            ])
            ->assertRedirect();

        // 5. Guest polling endpoint now returns paid + signed_download_url + full_link_url
        auth()->logout();
        $this->flushSession();
        $statusPaid = $this->getJson(route('orders.status', ['order' => $order, 'token' => $order->guest_token]));
        $statusPaid->assertOk()->assertJson([
            'status' => Order::STATUS_PAID,
            'full_link_url' => $secretLink,
        ]);

        $signedDownloadUrl = $statusPaid->json('signed_download_url');
        $this->assertNotEmpty($signedDownloadUrl);

        // 6. Guest can download the private file using the temporary signed URL
        $this->get($signedDownloadUrl)->assertOk();
    }

    public function test_waf_blocks_env_git_traversal_sqli_and_xss_probes(): void
    {
        $this->get('/.env')->assertForbidden();
        $this->get('/.git/config')->assertForbidden();
        $this->get('/wp-login.php')->assertForbidden();
        $this->get('/?q=1+UNION+SELECT+password+FROM+users')->assertForbidden();
        $this->get('/?q=<script>alert(1)</script>')->assertForbidden();
    }

    public function test_admin_2fa_totp_enforces_challenge_before_entering_admin_panel(): void
    {
        $admin = $this->createAdmin();
        $totp = app(TotpService::class);
        $secret = $totp->generateSecret();

        $admin->two_factor_secret = $secret;
        $admin->two_factor_confirmed_at = now();
        $admin->save();

        // Even after password login, Admin with 2FA enabled is redirected to 2FA challenge
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.2fa.challenge'));

        // Wrong OTP is rejected
        $this->actingAs($admin)->post(route('admin.2fa.verify'), ['code' => '000000'])
            ->assertSessionHasErrors('code');
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.2fa.challenge'));

        // Valid 6-digit TOTP unlocks Admin panel
        $validCode = $totp->currentCode($secret);
        $this->actingAs($admin)->post(route('admin.2fa.verify'), ['code' => $validCode])
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_unsigned_or_tampered_download_url_cannot_leak_paid_files_for_free(): void
    {
        Storage::fake('local');
        $module = $this->createPublishedModuleWithSecret('https://drive.google.com/paid-only');

        Storage::disk('local')->put('module-full/paid.pdf', "%PDF-1.4\n%%EOF");
        $module->secret->update([
            'full_storage_path' => 'module-full/paid.pdf',
            'full_original_extension' => 'pdf',
        ]);

        // Unsigned direct download attempt -> 403
        $this->get(route('modules.download-full', ['module' => $module->id]))->assertForbidden();

        // Tampered signature -> 403
        $signed = URL::temporarySignedRoute('modules.download-full', now()->addMinutes(5), ['module' => $module->id]);
        $this->get($signed . 'tampered')->assertForbidden();
    }

    public function test_soar_adaptive_ips_auto_bans_attacker_ip_after_repeated_probes(): void
    {
        $attackerIp = '203.0.113.77';

        // 5 malicious probes from same IP trigger SOAR auto-ban
        for ($i = 0; $i < 5; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $attackerIp])
                ->get('/.env')
                ->assertForbidden();
        }

        // Now even a normal homepage request from the banned IP is blocked 403 at perimeter
        $this->withServerVariables(['REMOTE_ADDR' => $attackerIp])
            ->get('/')
            ->assertForbidden();

        // After Admin unblocks IP, normal traffic works again
        SecurityIncidentService::unblockIp($attackerIp);
        $this->withServerVariables(['REMOTE_ADDR' => $attackerIp])
            ->get('/')
            ->assertOk();
    }

    public function test_identity_guard_revokes_session_on_version_change_or_user_agent_hijack(): void
    {
        $admin = $this->createAdmin();

        // Legitimate session binds UA & token version
        $this->actingAs($admin)
            ->withHeader('User-Agent', 'Mozilla/5.0 LegitAdminBrowser')
            ->get(route('admin.dashboard'))
            ->assertOk();

        // Simulated stolen cookie replayed from a different User-Agent -> immediately revoked!
        $this->actingAs($admin)
            ->withHeader('User-Agent', 'curl/8.5.0 AttackerReplay')
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }
}
