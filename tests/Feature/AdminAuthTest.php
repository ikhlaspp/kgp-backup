<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_cannot_access_panel(): void
    {
        $this->get(route('panel.dashboard'))->assertRedirect(route('panel.login'));
    }

    public function test_admin_can_login_and_activity_is_logged(): void
    {
        $admin = User::where('role', 'superadmin')->firstOrFail();

        $this->post(route('panel.login.attempt'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('panel.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh()->last_login_at);

        $log = ActivityLog::where('action', 'login_success')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame($admin->id, $log->user_id);
        $this->assertNotNull($log->ip_address);
    }

    public function test_wrong_password_fails_and_is_logged(): void
    {
        $admin = User::where('role', 'superadmin')->firstOrFail();

        $this->post(route('panel.login.attempt'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertSame(1, ActivityLog::where('action', 'login_failed')->count());
    }

    public function test_inactive_user_cannot_login(): void
    {
        $admin = User::where('role', 'superadmin')->firstOrFail();
        $admin->forceFill(['is_active' => false])->save();

        $this->post(route('panel.login.attempt'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failures(): void
    {
        $admin = User::where('role', 'superadmin')->firstOrFail();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('panel.login.attempt'), [
                'email' => $admin->email,
                'password' => 'wrong-password',
            ]);
        }

        // 6th attempt — even with the correct password — must be locked out.
        $response = $this->post(route('panel.login.attempt'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertStringContainsString('menit', session('errors')->first('email'));
    }

    protected function tearDown(): void
    {
        RateLimiter::clear('');
        parent::tearDown();
    }
}
