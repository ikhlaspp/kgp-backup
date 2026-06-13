<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_page_shows_active_projects(): void
    {
        Project::create([
            'division' => 'it',
            'title' => 'Sistem Informasi Seskoal',
            'slug' => 'sistem-informasi-seskoal',
            'contract_value' => 4_900_000_000,
            'year' => 2019,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Project::create([
            'division' => 'interior',
            'title' => 'Proyek Disembunyikan',
            'slug' => 'proyek-disembunyikan',
            'year' => 2020,
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('portfolio.index'));

        $response->assertOk();
        $response->assertSee('Sistem Informasi Seskoal');
        $response->assertDontSee('Proyek Disembunyikan');
    }

    public function test_portfolio_page_is_paginated(): void
    {
        foreach (range(1, 10) as $i) {
            Project::create([
                'division' => 'it',
                'title' => sprintf('Proyek Alpha %02d', $i),
                'slug' => 'proyek-alpha-'.$i,
                'year' => 2020,
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }

        $page1 = $this->get(route('portfolio.index'));
        $page1->assertOk();
        $page1->assertSee('Proyek Alpha 01');
        $page1->assertSee('Proyek Alpha 09');
        $page1->assertDontSee('Proyek Alpha 10');

        $page2 = $this->get(route('portfolio.index', ['page' => 2]));
        $page2->assertOk();
        $page2->assertSee('Proyek Alpha 10');
        $page2->assertDontSee('Proyek Alpha 01');
    }

    public function test_portfolio_filters_by_division_year_and_search(): void
    {
        Project::create([
            'division' => 'it',
            'title' => 'Jaringan Komando Markas',
            'slug' => 'jaringan-komando',
            'year' => 2021,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Project::create([
            'division' => 'interior',
            'title' => 'Renovasi Ruang Rapat',
            'slug' => 'renovasi-ruang-rapat',
            'year' => 2023,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $byDivision = $this->get(route('portfolio.index', ['divisi' => 'it']));
        $byDivision->assertOk();
        $byDivision->assertSee('Jaringan Komando Markas');
        $byDivision->assertDontSee('Renovasi Ruang Rapat');

        $byYear = $this->get(route('portfolio.index', ['tahun' => 2023]));
        $byYear->assertOk();
        $byYear->assertSee('Renovasi Ruang Rapat');
        $byYear->assertDontSee('Jaringan Komando Markas');

        $bySearch = $this->get(route('portfolio.index', ['cari' => 'renovasi']));
        $bySearch->assertOk();
        $bySearch->assertSee('Renovasi Ruang Rapat');
        $bySearch->assertDontSee('Jaringan Komando Markas');
    }

    public function test_portfolio_has_grid_and_list_view_toggle(): void
    {
        Project::create([
            'division' => 'it',
            'title' => 'Proyek Dua Mode',
            'slug' => 'proyek-dua-mode',
            'year' => 2024,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->get(route('portfolio.index'));

        $response->assertOk();
        $response->assertSee('Mode tampilan');
        $response->assertSee('Tampilan grid');
        $response->assertSee('Tampilan list');
    }

    public function test_portfolio_ignores_unknown_division_filter(): void
    {
        Project::create([
            'division' => 'it',
            'title' => 'Proyek Tetap Tampil',
            'slug' => 'proyek-tetap-tampil',
            'year' => 2022,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->get(route('portfolio.index', ['divisi' => 'tidak-dikenal']));

        $response->assertOk();
        $response->assertSee('Proyek Tetap Tampil');
    }

    public function test_portfolio_card_formats_contract_value_as_rupiah(): void
    {
        Project::create([
            'division' => 'it',
            'title' => 'Proyek Bernilai',
            'slug' => 'proyek-bernilai',
            'contract_value' => 4_900_000_000,
            'year' => 2021,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->get(route('portfolio.index'));

        $response->assertOk();
        $response->assertSee('Rp 4.900.000.000');
    }

    public function test_portfolio_detail_shows_active_project_with_client(): void
    {
        $client = Client::create([
            'name' => 'TNI Angkatan Laut',
            'slug' => 'tni-al',
            'category' => 'militer',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $project = Project::create([
            'client_id' => $client->id,
            'division' => 'it',
            'title' => 'Sistem Terintegrasi',
            'slug' => 'sistem-terintegrasi',
            'description' => 'Deskripsi lengkap proyek terintegrasi.',
            'contract_value' => 1_250_000_000,
            'year' => 2022,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $project->images()->create([
            'file_path' => 'projects/sample.jpg',
            'caption' => 'Foto dokumentasi',
            'is_cover' => true,
            'sort_order' => 1,
        ]);

        $response = $this->get(route('portfolio.show', 'sistem-terintegrasi'));

        $response->assertOk();
        $response->assertSee('Sistem Terintegrasi');
        $response->assertSee('Deskripsi lengkap proyek terintegrasi.');
        $response->assertSee('TNI Angkatan Laut');
        $response->assertSee('Rp 1.250.000.000');
    }

    public function test_portfolio_detail_404_for_inactive_project(): void
    {
        Project::create([
            'division' => 'it',
            'title' => 'Proyek Nonaktif',
            'slug' => 'proyek-nonaktif',
            'is_active' => false,
            'sort_order' => 1,
        ]);

        $this->get(route('portfolio.show', 'proyek-nonaktif'))->assertNotFound();
    }
}
