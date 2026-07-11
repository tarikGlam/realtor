<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // ═══════════════════════════════════════
        // Amenities
        // ═══════════════════════════════════════
        $amenities = [
            ['title' => 'Lift'],
            ['title' => 'Generator'],
            ['title' => 'Fire Protection'],
            ['title' => 'Car Parking'],
            ['title' => 'Reception'],
            ['title' => 'Gym'],
            ['title' => 'Swimming Pool'],
        ];

        foreach ($amenities as $i => $amenity) {
            DB::table('amenities')->updateOrInsert(
                ['title' => $amenity['title']],
                [
                    'position' => $i,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $amenityMap = DB::table('amenities')->pluck('id', 'title')->toArray();

        // ═══════════════════════════════════════
        // Projects
        // ═══════════════════════════════════════
        $projects = [

            [
                'title' => 'A.K Aurora',
                'status' => 'ongoing',
                'type' => 'residential',
                'location' => 'South Khulshi',
                'featured_image' => 'images/projects/featured/medium/1.png',
                'is_featured' => true,
                'amenities' => ['Lift','Generator','Fire Protection']
            ],

            [
                'title' => 'Aziz Pristine',
                'status' => 'upcoming',
                'type' => 'residential',
                'location' => 'Forest R/A',
                'featured_image' => 'images/projects/featured/medium/2.jpg',
                'is_featured' => false,
                'amenities' => ['Lift','Generator']
            ],

            [
                'title' => 'Omeras',
                'status' => 'ongoing',
                'type' => 'mixed',
                'location' => 'North Khulshi',
                'featured_image' => 'images/projects/featured/medium/3.png',
                'is_featured' => true,
                'amenities' => ['Lift','Reception','Generator','Gym']
            ],

            [
                'title' => 'Zed Seventy',
                'status' => 'ongoing',
                'type' => 'commercial',
                'location' => 'Panchlaish',
                'featured_image' => 'images/projects/featured/medium/4.jpg',
                'is_featured' => false,
                'amenities' => ['Lift','Generator','Fire Protection']
            ],

            [
                'title' => 'Aura',
                'status' => 'ongoing',
                'type' => 'mixed',
                'location' => 'Khulshi',
                'featured_image' => 'images/projects/featured/medium/5.jpg',
                'is_featured' => true,
                'amenities' => ['Lift','Gym','Swimming Pool','Reception']
            ],

            // ───── Completed ─────

            [
                'title' => 'Novera',
                'status' => 'completed',
                'type' => 'residential',
                'location' => 'South Khulshi',
                'featured_image' => 'images/projects/featured/medium/6.jpg',
                'is_featured' => false,
                'amenities' => ['Lift','Generator']
            ],

            [
                'title' => "Queen's Park",
                'status' => 'completed',
                'type' => 'residential',
                'location' => 'Nasirabad',
                'featured_image' => 'images/projects/featured/medium/7.jpg',
                'is_featured' => false,
                'amenities' => ['Lift','Generator']
            ],

            [
                'title' => 'Greenwood',
                'status' => 'completed',
                'type' => 'commercial',
                'location' => 'Agrabad',
                'featured_image' => 'images/projects/featured/medium/8.jpg',
                'is_featured' => false,
                'amenities' => ['Lift','Car Parking']
            ],

        ];

        foreach ($projects as $data) {

            $amenities = $data['amenities'];
            unset($data['amenities']);

            $data['created_at'] = now();
            $data['updated_at'] = now();

            $projectId = DB::table('projects')->insertGetId($data);

            // sync amenities
            foreach ($amenities as $i => $title) {
                if (isset($amenityMap[$title])) {
                    DB::table('project_amenity')->insert([
                        'project_id' => $projectId,
                        'amenity_id' => $amenityMap[$title],
                        'position' => $i,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        $this->command->info('✅ Projects & Amenities Seeded Successfully!');
    }
}
