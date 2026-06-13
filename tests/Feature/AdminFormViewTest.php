<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\Client;
use App\Models\Document;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminFormViewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'superadmin', 'is_active' => true]));
    }

    public static function createRoutes(): array
    {
        return [
            ['panel.services.create', 'Tambah Layanan'],
            ['panel.clients.create', 'Tambah Klien'],
            ['panel.careers.create', 'Tambah Lowongan'],
            ['panel.galleries.create', 'Tambah Album'],
            ['panel.projects.create', 'Tambah Proyek'],
            ['panel.posts.create', 'Tulis Berita'],
            ['panel.documents.create', 'Tambah Dokumen'],
            ['panel.users.create', 'Tambah Admin'],
            ['panel.faqs.create', 'Tambah FAQ'],
        ];
    }

    #[DataProvider('createRoutes')]
    public function test_create_form_renders(string $route, string $heading): void
    {
        $this->get(route($route))
            ->assertOk()
            ->assertSee($heading)
            ->assertSee('Batal');
    }

    public function test_edit_forms_render_with_existing_data(): void
    {
        $models = [
            'panel.services.edit' => Service::create(['division' => 'it', 'title' => 'Svc Edit', 'slug' => 'svc-edit']),
            'panel.clients.edit' => Client::create(['name' => 'Klien Edit', 'slug' => 'klien-edit', 'category' => 'swasta']),
            'panel.careers.edit' => Career::create(['division' => 'it', 'title' => 'Karir Edit', 'slug' => 'karir-edit', 'employment_type' => 'full_time', 'is_active' => true]),
            'panel.galleries.edit' => Gallery::create(['title' => 'Album Edit', 'slug' => 'album-edit', 'division' => 'it']),
            'panel.projects.edit' => Project::create(['division' => 'it', 'title' => 'Proyek Edit', 'slug' => 'proyek-edit']),
            'panel.posts.edit' => Post::create(['title' => 'Berita Edit', 'slug' => 'berita-edit', 'status' => 'draft']),
            'panel.documents.edit' => Document::create(['title' => 'Dokumen Edit', 'file_path' => 'documents/x.pdf']),
            'panel.users.edit' => User::factory()->create(['name' => 'User Edit']),
            'panel.faqs.edit' => Faq::create(['question' => 'Tanya Edit?', 'answer' => 'Jawab', 'is_active' => true]),
        ];

        foreach ($models as $route => $model) {
            $this->get(route($route, $model->id))
                ->assertOk()
                ->assertSee('Simpan Perubahan')
                ->assertSee('_method', false); // PUT spoofing present
        }
    }

    public function test_service_store_and_update_round_trip(): void
    {
        // CREATE via the shared form's store action.
        $this->post(route('panel.services.store'), [
            'division' => 'it',
            'title' => 'Layanan Baru',
            'is_active' => 1,
            'sort_order' => 0,
        ])->assertRedirect(route('panel.services.index'));

        $service = Service::firstWhere('title', 'Layanan Baru');
        $this->assertNotNull($service);

        // UPDATE via the shared form's update action.
        $this->put(route('panel.services.update', $service->id), [
            'division' => 'interior',
            'title' => 'Layanan Diubah',
            'is_active' => 1,
            'sort_order' => 5,
        ])->assertRedirect(route('panel.services.index'));

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'title' => 'Layanan Diubah',
            'division' => 'interior',
            'sort_order' => 5,
        ]);
    }
}
