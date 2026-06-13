<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\ChatConversation;
use App\Models\Client;
use App\Models\Document;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_admin_get_pages_render(): void
    {
        $admin = User::where('role', 'superadmin')->firstOrFail();
        $this->actingAs($admin);

        $conversation = ChatConversation::create([
            'session_id' => 'smoke-test-session',
            'visitor_ip' => '127.0.0.1',
            'started_at' => now(),
            'last_activity_at' => now(),
        ]);
        $conversation->logs()->create([
            'user_message' => 'Halo?',
            'bot_reply' => 'Halo juga!',
            'source' => 'faq',
        ]);

        $routes = [
            ['panel.dashboard'],
            ['panel.services.index'], ['panel.services.create'], ['panel.services.edit', Service::value('id')],
            ['panel.projects.index'], ['panel.projects.create'], ['panel.projects.edit', Project::value('id')],
            ['panel.clients.index'], ['panel.clients.create'], ['panel.clients.edit', Client::value('id')],
            ['panel.galleries.index'], ['panel.galleries.create'], ['panel.galleries.edit', Gallery::value('id')],
            ['panel.galleries.photos', Gallery::value('id')],
            ['panel.posts.index'], ['panel.posts.create'], ['panel.posts.edit', Post::value('id')],
            ['panel.post-categories.index'],
            ['panel.tags.index'],
            ['panel.documents.index'], ['panel.documents.create'], ['panel.documents.edit', Document::value('id')],
            ['panel.document-categories.index'],
            ['panel.careers.index'], ['panel.careers.create'], ['panel.careers.edit', Career::value('id')],
            ['panel.faqs.index'], ['panel.faqs.create'], ['panel.faqs.edit', Faq::value('id')],
            ['panel.chatlogs.index'], ['panel.chatlogs.show', $conversation->id],
            ['panel.settings.edit'],
            ['panel.users.index'], ['panel.users.create'], ['panel.users.edit', User::value('id')],
        ];

        foreach ($routes as $route) {
            $name = $route[0];
            $param = $route[1] ?? null;
            $url = $param !== null ? route($name, $param) : route($name);

            $response = $this->get($url);

            $this->assertLessThan(
                400,
                $response->status(),
                "Route {$name} returned HTTP {$response->status()}",
            );
        }
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('panel.dashboard'))->assertRedirect(route('panel.login'));
    }

    public function test_service_crud_lifecycle(): void
    {
        $this->actingAs(User::where('role', 'superadmin')->firstOrFail());

        // Store (slug auto-generated from title)
        $this->post(route('panel.services.store'), [
            'division' => 'it',
            'title' => 'Layanan Uji Otomatis',
            'is_active' => 1,
            'sort_order' => 5,
        ])->assertRedirect(route('panel.services.index'));

        $service = Service::where('title', 'Layanan Uji Otomatis')->firstOrFail();
        $this->assertSame('layanan-uji-otomatis', $service->slug);

        // Update
        $this->put(route('panel.services.update', $service), [
            'division' => 'interior',
            'title' => 'Layanan Uji Diperbarui',
            'slug' => $service->slug,
            'is_active' => 0,
            'sort_order' => 9,
        ])->assertRedirect(route('panel.services.index'));

        $service->refresh();
        $this->assertSame('interior', $service->division);
        $this->assertFalse($service->is_active);

        // Destroy
        $this->delete(route('panel.services.destroy', $service))->assertRedirect(route('panel.services.index'));
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_post_store_syncs_tags(): void
    {
        $this->actingAs(User::where('role', 'superadmin')->firstOrFail());

        $this->post(route('panel.posts.store'), [
            'title' => 'Berita Uji Tag',
            'status' => 'published',
            'tags' => ['Inovasi', 'Uji Coba'],
        ])->assertRedirect(route('panel.posts.index'));

        $post = Post::where('title', 'Berita Uji Tag')->firstOrFail();
        $this->assertCount(2, $post->tags);
        $this->assertNotNull($post->published_at);
    }

    public function test_store_validation_fails_without_required_fields(): void
    {
        $this->actingAs(User::where('role', 'superadmin')->firstOrFail());

        $this->post(route('panel.services.store'), [])
            ->assertSessionHasErrors(['division', 'title']);
    }
}
