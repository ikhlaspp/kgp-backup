<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Class DatabaseSeeder
 *
 * The main database seeder that calls all other seeders.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ServiceSeeder::class,
            ClientSeeder::class,
            ProjectSeeder::class,
            GallerySeeder::class,
            PostSeeder::class,
            DocumentSeeder::class,
            CareerSeeder::class,
            SettingSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
