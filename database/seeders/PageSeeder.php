<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Page::create([
            'title' => 'Terms and Conditions',
            'slug' => 'terms-and-conditions',
            'content' => '<h1>Terms and Conditions</h1><p>These are our terms and conditions.</p>',
            'meta_title' => 'Terms and Conditions',
            'meta_description' => 'Read our terms and conditions.',
            'is_active' => true,
        ]);

        \App\Models\Page::create([
            'title' => 'Privacy Policy',
            'slug' => 'privacy-policy',
            'content' => '<h1>Privacy Policy</h1><p>This is our privacy policy.</p>',
            'meta_title' => 'Privacy Policy',
            'meta_description' => 'Read our privacy policy.',
            'is_active' => true,
        ]);
    }
}
