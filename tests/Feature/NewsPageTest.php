<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsPageTest extends TestCase
{
    use RefreshDatabase;

    private function publishedPost(array $overrides = []): Post
    {
        return Post::create(array_merge([
            'title' => 'Berita Terbit',
            'slug' => 'berita-terbit',
            'excerpt' => 'Ringkasan berita.',
            'content' => 'Isi berita lengkap.',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ], $overrides));
    }

    public function test_news_index_shows_published_and_hides_unpublished(): void
    {
        $this->publishedPost(['title' => 'Berita Tampil', 'slug' => 'berita-tampil']);

        Post::create([
            'title' => 'Draft Tersembunyi',
            'slug' => 'draft-tersembunyi',
            'status' => 'draft',
            'published_at' => null,
        ]);

        Post::create([
            'title' => 'Terjadwal Masa Depan',
            'slug' => 'terjadwal-masa-depan',
            'status' => 'published',
            'published_at' => now()->addWeek(),
        ]);

        $response = $this->get(route('news.index'));

        $response->assertOk();
        $response->assertSee('Berita Tampil');
        $response->assertDontSee('Draft Tersembunyi');
        $response->assertDontSee('Terjadwal Masa Depan');
    }

    public function test_news_index_paginates_published_posts(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            $this->publishedPost([
                'title' => "Berita Nomor {$i}",
                'slug' => "berita-nomor-{$i}",
                'published_at' => now()->subDays($i),
            ]);
        }

        $response = $this->get(route('news.index'));

        $response->assertOk();
        $posts = $response->viewData('posts');
        $this->assertSame(8, $posts->total());
        $this->assertSame(6, $posts->perPage());
        $this->assertTrue($posts->hasMorePages());
    }

    public function test_news_show_renders_published_post(): void
    {
        $this->publishedPost([
            'title' => 'Judul Artikel Detail',
            'slug' => 'judul-artikel-detail',
            'content' => 'Paragraf konten artikel.',
        ]);

        $response = $this->get(route('news.show', 'judul-artikel-detail'));

        $response->assertOk();
        $response->assertSee('Judul Artikel Detail');
        $response->assertSee('Paragraf konten artikel.');
    }

    public function test_news_show_404_for_draft_post(): void
    {
        Post::create([
            'title' => 'Artikel Draft',
            'slug' => 'artikel-draft',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->get(route('news.show', 'artikel-draft'))->assertNotFound();
    }

    public function test_news_show_lists_related_posts_from_same_category(): void
    {
        $category = PostCategory::create(['name' => 'Teknologi', 'slug' => 'teknologi']);

        $this->publishedPost([
            'title' => 'Artikel Utama',
            'slug' => 'artikel-utama',
            'post_category_id' => $category->id,
        ]);

        $this->publishedPost([
            'title' => 'Artikel Terkait Satu',
            'slug' => 'artikel-terkait-satu',
            'post_category_id' => $category->id,
        ]);

        $response = $this->get(route('news.show', 'artikel-utama'));

        $response->assertOk();
        $response->assertSee('Artikel Terkait Satu');

        $related = $response->viewData('related');
        $this->assertTrue($related->contains('slug', 'artikel-terkait-satu'));
        $this->assertFalse($related->contains('slug', 'artikel-utama'), 'Related must exclude the current post.');
    }
}
