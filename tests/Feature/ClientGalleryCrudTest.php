<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClientGalleryCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('role', 'superadmin')->firstOrFail());
    }

    // ---- Clients ------------------------------------------------------------

    public function test_client_store_generates_slug_and_stores_logo(): void
    {
        Storage::fake('public');

        $this->post(route('panel.clients.store'), [
            'name' => 'Klien Uji Otomatis',
            'category' => 'swasta',
            'website' => 'https://example.test',
            'is_active' => 1,
            'sort_order' => 3,
            'logo' => UploadedFile::fake()->image('logo.png')->size(300),
        ])->assertRedirect(route('panel.clients.index'));

        $client = Client::where('name', 'Klien Uji Otomatis')->firstOrFail();
        $this->assertSame('klien-uji-otomatis', $client->slug);
        $this->assertNotNull($client->logo);
        Storage::disk('public')->assertExists($client->logo);
    }

    public function test_client_logo_rejects_invalid_type(): void
    {
        Storage::fake('public');

        $this->post(route('panel.clients.store'), [
            'name' => 'Klien Logo Salah',
            'category' => 'bumn',
            'is_active' => 1,
            'logo' => UploadedFile::fake()->create('logo.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('logo');
    }

    public function test_active_client_appears_on_public_page(): void
    {
        $this->post(route('panel.clients.store'), [
            'name' => 'Klien Publik Tampil',
            'category' => 'pemerintah',
            'is_active' => 1,
            'sort_order' => 1,
        ])->assertRedirect();

        $this->get(route('clients'))->assertSee('Klien Publik Tampil');
    }

    // ---- Galleries ----------------------------------------------------------

    public function test_gallery_store_redirects_to_photos_screen(): void
    {
        $this->post(route('panel.galleries.store'), [
            'title' => 'Album Uji',
            'division' => 'event',
            'is_active' => 1,
            'sort_order' => 0,
        ])->assertRedirect();

        $gallery = Gallery::where('title', 'Album Uji')->firstOrFail();
        $this->assertSame('album-uji', $gallery->slug);
        $this->get(route('panel.galleries.photos', $gallery))->assertOk();
    }

    public function test_bulk_photo_upload_creates_ordered_photos(): void
    {
        Storage::fake('public');
        $gallery = $this->makeGallery();

        $this->post(route('panel.galleries.photos.store', $gallery), [
            'images' => [
                UploadedFile::fake()->image('1.jpg')->size(300),
                UploadedFile::fake()->image('2.jpg')->size(300),
            ],
        ])->assertRedirect(route('panel.galleries.photos', $gallery));

        $this->assertCount(2, $gallery->photos);
        $this->assertEquals([1, 2], $gallery->photos()->orderBy('sort_order')->pluck('sort_order')->all());
    }

    public function test_photo_upload_rejects_invalid_type(): void
    {
        Storage::fake('public');
        $gallery = $this->makeGallery();

        $this->post(route('panel.galleries.photos.store', $gallery), [
            'images' => [UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf')],
        ])->assertSessionHasErrors('images.0');
    }

    public function test_update_photos_saves_caption_and_order(): void
    {
        Storage::fake('public');
        $gallery = $this->makeGallery();
        $p1 = $gallery->photos()->create(['file_path' => 'galleries/a.jpg', 'sort_order' => 1]);
        $p2 = $gallery->photos()->create(['file_path' => 'galleries/b.jpg', 'sort_order' => 2]);

        $this->put(route('panel.galleries.photos.update', $gallery), [
            'captions' => [$p1->id => 'Foto Pertama', $p2->id => 'Foto Kedua'],
            'sort_orders' => [$p1->id => 5, $p2->id => 1],
        ])->assertRedirect(route('panel.galleries.photos', $gallery));

        $this->assertSame('Foto Pertama', $p1->fresh()->caption);
        $this->assertSame(5, $p1->fresh()->sort_order);
        $this->assertSame('Foto Kedua', $p2->fresh()->caption);
        $this->assertSame(1, $p2->fresh()->sort_order);
    }

    public function test_destroy_photo_removes_only_that_photo(): void
    {
        $gallery = $this->makeGallery();
        $p1 = $gallery->photos()->create(['file_path' => 'galleries/a.jpg', 'sort_order' => 1]);
        $p2 = $gallery->photos()->create(['file_path' => 'galleries/b.jpg', 'sort_order' => 2]);

        $this->delete(route('panel.galleries.photos.destroy', [$gallery, $p1]))
            ->assertRedirect(route('panel.galleries.photos', $gallery));

        $this->assertDatabaseMissing('gallery_photos', ['id' => $p1->id]);
        $this->assertDatabaseHas('gallery_photos', ['id' => $p2->id]);
    }

    public function test_album_photos_with_caption_show_on_public_gallery(): void
    {
        $gallery = $this->makeGallery(['is_active' => true]);
        $gallery->photos()->create(['file_path' => 'galleries/a.jpg', 'caption' => 'Keterangan Publik Unik', 'sort_order' => 1]);

        $this->get(route('gallery.show', $gallery->slug))->assertSee('Keterangan Publik Unik');
    }

    private function makeGallery(array $attrs = []): Gallery
    {
        static $n = 0;
        $n++;

        return Gallery::create(array_merge([
            'title' => "Album Foto {$n}",
            'slug' => "album-foto-{$n}",
            'division' => 'event',
            'is_active' => true,
            'sort_order' => $n,
        ], $attrs));
    }
}
