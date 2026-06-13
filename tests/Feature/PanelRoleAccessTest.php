<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanelRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/kgp-panel')->assertRedirect(route('panel.login'));
        $this->get('/kgp-panel/layanan')->assertRedirect(route('panel.login'));
    }

    public function test_editor_can_only_reach_dashboard_and_news(): void
    {
        $this->actingAs($this->user('editor'));

        $this->get('/kgp-panel')->assertOk();              // dashboard
        $this->get('/kgp-panel/berita')->assertOk();       // news
        $this->get('/kgp-panel/berita/tambah')->assertOk();

        $this->get('/kgp-panel/layanan')->assertForbidden();      // content
        $this->get('/kgp-panel/dokumen')->assertForbidden();      // content
        $this->get('/kgp-panel/faq-chatbot')->assertForbidden();  // chatbot
        $this->get('/kgp-panel/pengaturan')->assertForbidden();   // system
        $this->get('/kgp-panel/admin-users')->assertForbidden();  // system
    }

    public function test_admin_can_reach_content_and_news_but_not_system(): void
    {
        $this->actingAs($this->user('admin'));

        $this->get('/kgp-panel')->assertOk();
        $this->get('/kgp-panel/layanan')->assertOk();
        $this->get('/kgp-panel/berita')->assertOk();
        $this->get('/kgp-panel/faq-chatbot')->assertOk();

        $this->get('/kgp-panel/pengaturan')->assertForbidden();
        $this->get('/kgp-panel/admin-users')->assertForbidden();
    }

    public function test_superadmin_can_reach_everything(): void
    {
        $this->actingAs($this->user('superadmin'));

        $this->get('/kgp-panel')->assertOk();
        $this->get('/kgp-panel/layanan')->assertOk();
        $this->get('/kgp-panel/berita')->assertOk();
        $this->get('/kgp-panel/faq-chatbot')->assertOk();
        $this->get('/kgp-panel/pengaturan')->assertOk();
        $this->get('/kgp-panel/admin-users')->assertOk();
    }

    public function test_editor_cannot_post_to_protected_module(): void
    {
        $this->actingAs($this->user('editor'));

        // Editor may create news...
        $this->post('/kgp-panel/berita', [])->assertStatus(302); // validation redirect, not 403

        // ...but cannot touch services.
        $this->post('/kgp-panel/layanan', [])->assertForbidden();
    }
}
