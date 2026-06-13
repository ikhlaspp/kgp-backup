<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('role', 'superadmin')->firstOrFail());
    }

    private function makeProject(array $attrs = []): Project
    {
        static $n = 0;
        $n++;

        return Project::create(array_merge([
            'division' => 'it',
            'title' => "Proyek Uji {$n}",
            'slug' => "proyek-uji-{$n}",
            'year' => 2024,
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => $n,
        ], $attrs));
    }

    public function test_index_filters_by_division_year_and_featured(): void
    {
        $a = $this->makeProject(['title' => 'Alpha IT 2020', 'division' => 'it', 'year' => 2020, 'is_featured' => true]);
        $b = $this->makeProject(['title' => 'Beta Interior 2024', 'division' => 'interior', 'year' => 2024, 'is_featured' => false]);

        $this->get(route('panel.projects.index', ['division' => 'it']))
            ->assertSee($a->title)->assertDontSee($b->title);

        $this->get(route('panel.projects.index', ['year' => 2024]))
            ->assertSee($b->title)->assertDontSee($a->title);

        $this->get(route('panel.projects.index', ['featured' => '1']))
            ->assertSee($a->title)->assertDontSee($b->title);
    }

    public function test_store_uploads_multiple_images_with_cover_and_order(): void
    {
        Storage::fake('public');

        $this->post(route('panel.projects.store'), [
            'division' => 'it',
            'title' => 'Proyek Multi Foto',
            'is_featured' => 0,
            'is_active' => 1,
            'sort_order' => 0,
            'cover_index' => 1,
            'images' => [
                UploadedFile::fake()->image('a.jpg')->size(400),
                UploadedFile::fake()->image('b.jpg')->size(400),
                UploadedFile::fake()->image('c.jpg')->size(400),
            ],
        ])->assertRedirect(route('panel.projects.index'));

        $project = Project::where('title', 'Proyek Multi Foto')->firstOrFail();
        $this->assertCount(3, $project->images);

        // cover_index = 1 -> second uploaded image is cover, exactly one cover.
        $this->assertSame(1, $project->images()->where('is_cover', true)->count());
        $cover = $project->images()->where('is_cover', true)->first();
        $this->assertSame(2, $cover->sort_order);

        foreach ($project->images as $img) {
            Storage::disk('public')->assertExists($img->file_path);
        }
    }

    public function test_cover_falls_back_to_first_image_when_index_invalid(): void
    {
        Storage::fake('public');

        $this->post(route('panel.projects.store'), [
            'division' => 'it',
            'title' => 'Proyek Cover Fallback',
            'is_featured' => 0,
            'is_active' => 1,
            'sort_order' => 0,
            'cover_index' => 99, // out of range
            'images' => [
                UploadedFile::fake()->image('a.jpg')->size(400),
                UploadedFile::fake()->image('b.jpg')->size(400),
            ],
        ])->assertRedirect();

        $project = Project::where('title', 'Proyek Cover Fallback')->firstOrFail();
        $this->assertSame(1, $project->images()->where('is_cover', true)->count());
        $this->assertSame(1, $project->images()->where('is_cover', true)->first()->sort_order);
    }

    public function test_image_validation_rejects_bad_type_and_oversize(): void
    {
        Storage::fake('public');

        $this->post(route('panel.projects.store'), [
            'division' => 'it',
            'title' => 'Proyek Gambar Salah',
            'is_featured' => 0,
            'is_active' => 1,
            'images' => [UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf')],
        ])->assertSessionHasErrors('images.0');

        $this->post(route('panel.projects.store'), [
            'division' => 'it',
            'title' => 'Proyek Gambar Besar',
            'is_featured' => 0,
            'is_active' => 1,
            'images' => [UploadedFile::fake()->image('big.jpg')->size(3000)],
        ])->assertSessionHasErrors('images.0');
    }

    public function test_featured_active_project_drives_home_page(): void
    {
        // Mulai dari kondisi bersih agar 3 slot featured beranda deterministik.
        Project::query()->forceDelete();

        $featured = $this->makeProject(['title' => 'Proyek Unggulan Beranda', 'is_featured' => true, 'is_active' => true]);
        $hidden = $this->makeProject(['title' => 'Proyek Biasa Tersembunyi', 'is_featured' => false, 'is_active' => true]);
        $inactiveFeatured = $this->makeProject(['title' => 'Proyek Unggulan Nonaktif', 'is_featured' => true, 'is_active' => false]);

        $response = $this->get(route('home'));
        $response->assertSee($featured->title);
        $response->assertDontSee($hidden->title);
        $response->assertDontSee($inactiveFeatured->title);
    }
}
