<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('role', 'superadmin')->firstOrFail());
    }

    public function test_index_filters_by_division(): void
    {
        $it = Service::create(['division' => 'it', 'title' => 'Layanan IT Khusus', 'slug' => 'layanan-it-khusus', 'is_active' => true, 'sort_order' => 1]);
        $interior = Service::create(['division' => 'interior', 'title' => 'Layanan Interior Khusus', 'slug' => 'layanan-interior-khusus', 'is_active' => true, 'sort_order' => 2]);

        $response = $this->get(route('panel.services.index', ['division' => 'it']));

        $response->assertSee($it->title);
        $response->assertDontSee($interior->title);
    }

    public function test_index_filters_by_status(): void
    {
        $active = Service::create(['division' => 'it', 'title' => 'Layanan Aktif Khusus', 'slug' => 'layanan-aktif-khusus', 'is_active' => true, 'sort_order' => 1]);
        $inactive = Service::create(['division' => 'it', 'title' => 'Layanan Nonaktif Khusus', 'slug' => 'layanan-nonaktif-khusus', 'is_active' => false, 'sort_order' => 2]);

        $this->get(route('panel.services.index', ['status' => 'active']))
            ->assertSee($active->title)
            ->assertDontSee($inactive->title);

        $this->get(route('panel.services.index', ['status' => 'inactive']))
            ->assertSee($inactive->title)
            ->assertDontSee($active->title);
    }

    public function test_index_searches_by_title(): void
    {
        $match = Service::create(['division' => 'it', 'title' => 'Kata Kunci Unik Zeta', 'slug' => 'kata-kunci-unik-zeta', 'is_active' => true, 'sort_order' => 1]);
        $other = Service::create(['division' => 'it', 'title' => 'Layanan Lainnya', 'slug' => 'layanan-lainnya', 'is_active' => true, 'sort_order' => 2]);

        $this->get(route('panel.services.index', ['q' => 'Zeta']))
            ->assertSee($match->title)
            ->assertDontSee($other->title);
    }

    public function test_cover_image_must_be_valid_type(): void
    {
        Storage::fake('public');

        $this->post(route('panel.services.store'), [
            'division' => 'it',
            'title' => 'Layanan Dengan PDF',
            'is_active' => 1,
            'sort_order' => 0,
            'cover_image' => UploadedFile::fake()->create('brosur.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('cover_image');
    }

    public function test_cover_image_rejects_files_over_2mb(): void
    {
        Storage::fake('public');

        $this->post(route('panel.services.store'), [
            'division' => 'it',
            'title' => 'Layanan Gambar Besar',
            'is_active' => 1,
            'sort_order' => 0,
            'cover_image' => UploadedFile::fake()->image('besar.jpg')->size(3000),
        ])->assertSessionHasErrors('cover_image');
    }

    public function test_valid_cover_image_is_stored(): void
    {
        Storage::fake('public');

        $this->post(route('panel.services.store'), [
            'division' => 'it',
            'title' => 'Layanan Gambar Valid',
            'is_active' => 1,
            'sort_order' => 0,
            'cover_image' => UploadedFile::fake()->image('cover.jpg')->size(500),
        ])->assertRedirect(route('panel.services.index'));

        $service = Service::where('title', 'Layanan Gambar Valid')->firstOrFail();
        $this->assertNotNull($service->cover_image);
        Storage::disk('public')->assertExists($service->cover_image);
    }

    public function test_active_service_appears_on_public_page_and_toggle_hides_it(): void
    {
        $service = Service::create(['division' => 'it', 'title' => 'Layanan Publik Tampil', 'slug' => 'layanan-publik-tampil', 'is_active' => true, 'sort_order' => 1]);

        $this->get(route('services.index'))->assertSee($service->title);

        // Toggle inactive via the admin update endpoint.
        $this->put(route('panel.services.update', $service), [
            'division' => 'it',
            'title' => $service->title,
            'slug' => $service->slug,
            'is_active' => 0,
            'sort_order' => 1,
        ])->assertRedirect(route('panel.services.index'));

        $this->assertFalse($service->fresh()->is_active);
        $this->get(route('services.index'))->assertDontSee($service->title);
    }
}
