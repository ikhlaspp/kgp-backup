<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Class ProjectSeeder
 *
 * Seeds the database with initial project records from a JSON file.
 */
class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Loads projects from the database/data/projects.json file
     * to facilitate easy data updates without modifying the seeder code.
     *
     * @return void
     */
    public function run(): void
    {
        $path = database_path('data/projects.json');

        if (! is_file($path)) {
            $this->command?->error("File data proyek tidak ditemukan: {$path}");

            return;
        }

        $projects = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        $clients = Client::pluck('id', 'name');
        $servicesByDivision = Service::query()
            ->where('is_active', true)
            ->get()
            ->groupBy('division')
            ->map(fn ($group) => $group->pluck('id')->all());

        foreach ($projects as $i => $data) {
            $division = $data['division'];
            $serviceIds = $servicesByDivision->get($division, []);

            $project = Project::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'client_id' => $clients[$data['client']] ?? null,
                    'service_id' => $serviceIds ? $serviceIds[$i % count($serviceIds)] : null,
                    'division' => $division,
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'contract_value' => $data['contract_value'] ?? null,
                    'location' => $data['location'] ?? null,
                    'year' => $data['year'] ?? null,
                    'completed_at' => isset($data['year']) ? $data['year'].'-12-01' : null,
                    'is_featured' => $data['is_featured'] ?? false,
                    'is_active' => true,
                    'sort_order' => $i + 1,
                ],
            );

            if ($project->images()->count() === 0) {
                for ($j = 1; $j <= 3; $j++) {
                    $project->images()->create([
                        'file_path' => "projects/sample-{$project->id}-{$j}.jpg",
                        'caption' => "Dokumentasi proyek {$j}",
                        'is_cover' => $j === 1,
                        'sort_order' => $j,
                    ]);
                }
            }
        }
    }
}
