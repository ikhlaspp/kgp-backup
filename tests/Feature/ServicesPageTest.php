<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_layanan_page_shows_active_services_grouped_by_division(): void
    {
        Service::create([
            'division' => 'it',
            'title' => 'Pengembangan Perangkat Lunak',
            'slug' => 'pengembangan-perangkat-lunak',
            'excerpt' => 'Aplikasi web custom.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Service::create([
            'division' => 'interior',
            'title' => 'Desain Interior Kantor',
            'slug' => 'desain-interior-kantor',
            'excerpt' => 'Ruang kerja modern.',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('services.index'));

        $response->assertOk();
        $response->assertSee('Pengembangan Perangkat Lunak');
        $response->assertSee('Desain Interior Kantor');
        $response->assertSee('Divisi IT');
        $response->assertSee('Divisi Interior');
    }

    public function test_layanan_page_hides_inactive_services(): void
    {
        Service::create([
            'division' => 'it',
            'title' => 'Layanan Aktif',
            'slug' => 'layanan-aktif',
            'excerpt' => 'Tampil.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Service::create([
            'division' => 'it',
            'title' => 'Layanan Nonaktif',
            'slug' => 'layanan-nonaktif',
            'excerpt' => 'Tersembunyi.',
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('services.index'));

        $response->assertOk();
        $response->assertSee('Layanan Aktif');
        $response->assertDontSee('Layanan Nonaktif');
    }

    public function test_layanan_detail_shows_active_service(): void
    {
        Service::create([
            'division' => 'it',
            'title' => 'Sistem Keamanan',
            'slug' => 'sistem-keamanan',
            'excerpt' => 'CCTV & access control.',
            'description' => 'Deskripsi lengkap layanan keamanan.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->get(route('services.show', 'sistem-keamanan'));

        $response->assertOk();
        $response->assertSee('Sistem Keamanan');
        $response->assertSee('Deskripsi lengkap layanan keamanan.');
    }

    public function test_layanan_detail_404_for_inactive_service(): void
    {
        Service::create([
            'division' => 'it',
            'title' => 'Layanan Nonaktif',
            'slug' => 'layanan-nonaktif',
            'is_active' => false,
            'sort_order' => 1,
        ]);

        $this->get(route('services.show', 'layanan-nonaktif'))->assertNotFound();
    }
}
