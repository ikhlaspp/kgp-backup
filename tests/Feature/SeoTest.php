<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_is_accessible_and_lists_public_routes(): void
    {
        $project = Project::create([
            'division' => 'it',
            'title' => 'Proyek Sitemap',
            'slug' => 'proyek-sitemap',
            'is_active' => true,
        ]);

        $category = PostCategory::create(['name' => 'Umum', 'slug' => 'umum']);
        $author = User::factory()->create();

        $post = Post::create([
            'post_category_id' => $category->id,
            'user_id' => $author->id,
            'title' => 'Berita Sitemap',
            'slug' => 'berita-sitemap',
            'content' => 'Isi berita.',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee(route('home'), false);
        $response->assertSee(route('portfolio.show', $project->slug), false);
        $response->assertSee(route('news.show', $post->slug), false);
    }

    public function test_home_has_meta_description_og_tags_and_json_ld(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('property="og:title"', false);
        $response->assertSee('rel="canonical"', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"@type": "Organization"', false);
    }

    public function test_robots_txt_is_accessible(): void
    {
        $this->assertFileExists(public_path('robots.txt'));
        $this->assertStringContainsString('Sitemap:', file_get_contents(public_path('robots.txt')));
    }
}
