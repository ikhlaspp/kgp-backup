<?php

namespace Tests\Feature;

use App\Models\Gallery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_gallery_index_shows_active_albums(): void
    {
        $album = Gallery::create([
            'title' => 'Dokumentasi Proyek ETLE',
            'slug' => 'dokumentasi-etle',
            'division' => 'it',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        $album->photos()->create(['file_path' => 'galleries/a.jpg', 'sort_order' => 1]);

        Gallery::create([
            'title' => 'Album Disembunyikan',
            'slug' => 'album-disembunyikan',
            'division' => 'interior',
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('gallery.index'));

        $response->assertOk();
        $response->assertSee('Dokumentasi Proyek ETLE');
        $response->assertDontSee('Album Disembunyikan');
    }

    public function test_gallery_index_is_paginated(): void
    {
        foreach (range(1, 10) as $i) {
            Gallery::create([
                'title' => sprintf('Album Beta %02d', $i),
                'slug' => 'album-beta-'.$i,
                'division' => 'event',
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }

        $page1 = $this->get(route('gallery.index'));
        $page1->assertOk();
        $page1->assertSee('Album Beta 01');
        $page1->assertSee('Album Beta 09');
        $page1->assertDontSee('Album Beta 10');

        $page2 = $this->get(route('gallery.index', ['page' => 2]));
        $page2->assertOk();
        $page2->assertSee('Album Beta 10');
        $page2->assertDontSee('Album Beta 01');
    }

    public function test_gallery_index_filters_by_division(): void
    {
        Gallery::create([
            'title' => 'Album Divisi IT',
            'slug' => 'album-divisi-it',
            'division' => 'it',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Gallery::create([
            'title' => 'Album Acara Kantor',
            'slug' => 'album-acara-kantor',
            'division' => 'event',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('gallery.index', ['divisi' => 'it']));

        $response->assertOk();
        $response->assertSee('Album Divisi IT');
        $response->assertDontSee('Album Acara Kantor');
    }

    public function test_gallery_show_displays_photos(): void
    {
        $album = Gallery::create([
            'title' => 'Album Aktif',
            'slug' => 'album-aktif',
            'division' => 'it',
            'description' => 'Deskripsi album dokumentasi.',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        $album->photos()->create(['file_path' => 'galleries/foto-satu.jpg', 'caption' => 'Foto Pertama', 'sort_order' => 1]);
        $album->photos()->create(['file_path' => 'galleries/foto-dua.jpg', 'caption' => 'Foto Kedua', 'sort_order' => 2]);

        $response = $this->get(route('gallery.show', 'album-aktif'));

        $response->assertOk();
        $response->assertSee('Album Aktif');
        $response->assertSee('Deskripsi album dokumentasi.');
        $response->assertSee('galleries/foto-satu.jpg');
        $response->assertSee('Foto Kedua');
    }

    public function test_gallery_show_404_for_inactive_album(): void
    {
        Gallery::create([
            'title' => 'Album Nonaktif',
            'slug' => 'album-nonaktif',
            'division' => 'it',
            'is_active' => false,
            'sort_order' => 1,
        ]);

        $this->get(route('gallery.show', 'album-nonaktif'))->assertNotFound();
    }
}
