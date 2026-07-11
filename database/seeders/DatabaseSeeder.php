<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // ProjectSeeder::class,
            // PressMediaSeeder::class,
            StorySeeder::class,
            PageSeeder::class,
        ]);
    }
}
