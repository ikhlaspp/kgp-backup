<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InfoPagesTest extends TestCase
{
    use RefreshDatabase;

    // ---- Dokumen ----

    public function test_documents_page_shows_active_documents_and_hides_inactive(): void
    {
        $category = DocumentCategory::create(['name' => 'Legalitas', 'slug' => 'legalitas']);

        Document::create([
            'document_category_id' => $category->id,
            'title' => 'Sertifikat Badan Usaha',
            'file_path' => 'documents/sbu.pdf',
            'file_size_kb' => 500,
            'year' => 2024,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Document::create([
            'title' => 'Dokumen Rahasia',
            'file_path' => 'documents/rahasia.pdf',
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('documents'));

        $response->assertOk();
        $response->assertSee('Sertifikat Badan Usaha');
        $response->assertSee('Legalitas');
        $response->assertDontSee('Dokumen Rahasia');
    }

    public function test_document_download_increments_count_and_serves_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('documents/sbu.pdf', 'PDF-CONTENT');

        $document = Document::create([
            'title' => 'SBU',
            'file_path' => 'documents/sbu.pdf',
            'is_active' => true,
            'download_count' => 4,
            'sort_order' => 1,
        ]);

        $response = $this->get(route('documents.download', $document));

        $response->assertOk();
        $response->assertHeader('content-disposition');
        $this->assertSame(5, $document->fresh()->download_count);
    }

    public function test_document_download_404_for_inactive(): void
    {
        $document = Document::create([
            'title' => 'Nonaktif',
            'file_path' => 'documents/x.pdf',
            'is_active' => false,
            'sort_order' => 1,
        ]);

        $this->get(route('documents.download', $document))->assertNotFound();
        $this->assertSame(0, $document->fresh()->download_count);
    }

    // ---- Karir ----

    public function test_careers_page_marks_expired_as_closed(): void
    {
        Career::create([
            'division' => 'it',
            'title' => 'Lowongan Kedaluwarsa',
            'slug' => 'lowongan-kedaluwarsa',
            'deadline' => now()->subDay(),
            'is_active' => true,
        ]);

        $response = $this->get(route('careers'));

        $response->assertOk();
        $response->assertSee('Lowongan Kedaluwarsa');
        $response->assertSee('Ditutup');
    }

    public function test_careers_page_open_vacancy_not_marked_closed(): void
    {
        Career::create([
            'division' => 'it',
            'title' => 'Lowongan Terbuka',
            'slug' => 'lowongan-terbuka',
            'deadline' => now()->addWeek(),
            'is_active' => true,
        ]);

        $response = $this->get(route('careers'));

        $response->assertOk();
        $response->assertSee('Lowongan Terbuka');
        $response->assertDontSee('Ditutup');
    }

    public function test_careers_page_hides_inactive_vacancy(): void
    {
        Career::create([
            'division' => 'it',
            'title' => 'Lowongan Nonaktif',
            'slug' => 'lowongan-nonaktif',
            'deadline' => now()->addWeek(),
            'is_active' => false,
        ]);

        $this->get(route('careers'))->assertDontSee('Lowongan Nonaktif');
    }

    // ---- Kontak ----

    public function test_contact_page_shows_settings_and_map(): void
    {
        Setting::create(['key' => 'contact_address', 'value' => 'Jl. Margonda Raya, Depok', 'type' => 'text', 'group' => 'contact']);
        Setting::create(['key' => 'contact_phone', 'value' => '+62 21 555 0123', 'type' => 'text', 'group' => 'contact']);
        Setting::create(['key' => 'contact_email', 'value' => 'halo@kgp.co.id', 'type' => 'text', 'group' => 'contact']);

        $response = $this->get(route('contact'));

        $response->assertOk();
        $response->assertSee('Jl. Margonda Raya, Depok');
        $response->assertSee('+62 21 555 0123');
        $response->assertSee('halo@kgp.co.id');
        $response->assertSee('maps', false); // Google Maps embed iframe present
    }
}
