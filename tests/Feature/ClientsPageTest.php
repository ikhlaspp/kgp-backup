<?php

namespace Tests\Feature;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_clients_page_shows_active_clients_grouped_by_category(): void
    {
        Client::create([
            'name' => 'TNI Angkatan Laut',
            'slug' => 'tni-al',
            'category' => 'militer',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Client::create([
            'name' => 'PT Telkom Indonesia',
            'slug' => 'telkom',
            'category' => 'bumn',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('clients'));

        $response->assertOk();
        $response->assertSee('TNI Angkatan Laut');
        $response->assertSee('PT Telkom Indonesia');
        $response->assertSee('Militer & Keamanan');
        $response->assertSee('BUMN');
    }

    public function test_clients_page_hides_inactive_clients(): void
    {
        Client::create([
            'name' => 'Klien Aktif',
            'slug' => 'klien-aktif',
            'category' => 'swasta',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Client::create([
            'name' => 'Klien Nonaktif',
            'slug' => 'klien-nonaktif',
            'category' => 'swasta',
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('clients'));

        $response->assertOk();
        $response->assertSee('Klien Aktif');
        $response->assertDontSee('Klien Nonaktif');
    }

    public function test_clients_page_hides_empty_categories(): void
    {
        Client::create([
            'name' => 'Hanya Pemerintah',
            'slug' => 'hanya-pemerintah',
            'category' => 'pemerintah',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->get(route('clients'));

        $response->assertOk();
        $response->assertSee('Pemerintahan');
        $response->assertDontSee('Militer & Keamanan');
        $response->assertDontSee('BUMN');
    }
}
