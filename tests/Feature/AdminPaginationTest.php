<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPaginationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'superadmin', 'is_active' => true]));
    }

    private function makeServices(int $count, string $division = 'it'): void
    {
        for ($i = 1; $i <= $count; $i++) {
            Service::create([
                'division' => $division,
                'title' => "Layanan {$division} {$i}",
                'slug' => "layanan-{$division}-{$i}",
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }
    }

    public function test_pagination_renders_working_next_and_page_links(): void
    {
        // Page size is 15 → 20 rows means 2 pages.
        $this->makeServices(20);

        $response = $this->get('/kgp-panel/layanan');

        $response->assertOk()
            ->assertSee('Menampilkan')
            ->assertSee('dari')
            // Real navigation links exist (not dead buttons).
            ->assertSee('layanan?page=2', false);
    }

    public function test_second_page_shows_different_records(): void
    {
        $this->makeServices(20);

        $page1 = $this->get('/kgp-panel/layanan');
        $page2 = $this->get('/kgp-panel/layanan?page=2');

        $page1->assertOk();
        $page2->assertOk();

        // 20 rows, ordered by id; page 2 holds rows 16-20 ("... 16".."20").
        $page2->assertSee('Layanan it 16');
        $page2->assertDontSee('Layanan it 1<', false); // row 1 not on page 2
    }

    public function test_pagination_preserves_filter_query_string(): void
    {
        $this->makeServices(20, 'it');
        $this->makeServices(3, 'interior');

        $response = $this->get('/kgp-panel/layanan?division=it');

        $response->assertOk()
            // Next/page links must keep the division filter.
            ->assertSee('division=it', false)
            ->assertSee('page=2', false);
    }

    public function test_no_nav_links_when_single_page(): void
    {
        $this->makeServices(3);

        $response = $this->get('/kgp-panel/layanan');

        $response->assertOk()
            ->assertSee('Menampilkan')        // summary still shown
            ->assertDontSee('?page=2', false); // but no navigation
    }

    /**
     * Every paginated admin index must render without error, even when empty —
     * this exercises the shared pagination component on all 10 modules.
     */
    public function test_all_admin_index_pages_render(): void
    {
        $routes = [
            'panel.services.index',
            'panel.projects.index',
            'panel.clients.index',
            'panel.galleries.index',
            'panel.posts.index',
            'panel.documents.index',
            'panel.careers.index',
            'panel.faqs.index',
            'panel.chatlogs.index',
            'panel.users.index',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee('Menampilkan');
        }
    }
}
