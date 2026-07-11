<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\ThemeSetting;
use App\Models\Page;
use App\Models\ContentBlock;
use App\Models\PageBlock;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Form;
use App\Models\Project;
use App\Models\ProjectSpecification;
use App\Models\ProjectAmenity;
use App\Models\ProjectProgressUpdate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Starting Demo Data Seeding...');

        // 1. Settings
        $this->seedSettings();
        
        // 2. Forms
        $this->seedForms();

        // 3. Pages
        $homePage = $this->seedPages();

        // 4. Projects (and dependencies)
        $projects = $this->seedProjects();

        // 5. Menus
        $this->seedMenus();

        // 6. Blocks
        if ($homePage) {
            $this->seedBlocks($homePage, $projects);
        }

        // Clear Caches
        Cache::forget('settings');
        Cache::forget('menu_primary');
        Cache::forget('menu_footer');
        Cache::flush(); // Safer to just flush during seeding

        $this->command->info('Demo Data Seeding Completed Successfully.');
    }

    private function seedSettings()
    {
        $settings = [
            'company' => [
                'name' => 'Demo Developer',
                'tagline' => 'Building Your Dreams',
            ],
            'contact' => [
                'email' => 'hello@demodeveloper.com',
                'phone' => '+1 (555) 123-4567',
                'address' => '123 Real Estate Blvd, NY 10001',
            ],
            'social' => [
                'facebook' => 'https://facebook.com',
                'instagram' => 'https://instagram.com',
            ],
            'seo' => [
                'meta_title_format' => '%s | Demo Developer',
                'default_meta_description' => 'We build the finest residential and commercial projects.',
            ]
        ];

        foreach ($settings as $group => $keys) {
            foreach ($keys as $key => $val) {
                Setting::updateOrCreate(['group' => $group, 'key' => $key], ['value' => $val]);
            }
        }

        ThemeSetting::updateOrCreate(
            ['active_theme' => 'default'],
            [
                'primary_color' => '#008140',
                'secondary_color' => '#111111',
                'accent_color' => '#005a2d',
                'font_family' => 'Inter',
            ]
        );
    }

    private function seedForms()
    {
        Form::updateOrCreate(
            ['title' => 'General Contact (Demo)'],
            [
                'lead_type' => 'contact',
                'is_active' => true,
                'fields' => [
                    ['name' => 'name', 'label' => 'Full Name', 'type' => 'text', 'required' => true, 'width' => 6],
                    ['name' => 'email', 'label' => 'Email Address', 'type' => 'email', 'required' => true, 'width' => 6],
                    ['name' => 'phone', 'label' => 'Phone Number', 'type' => 'text', 'required' => false, 'width' => 12],
                    ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'required' => true, 'width' => 12],
                ],
                'metadata_mapping' => [
                    'name' => 'name',
                    'email' => 'email',
                    'phone' => 'phone',
                    'message' => 'message'
                ],
                'success_message' => 'Thank you for reaching out. We will contact you soon.'
            ]
        );
    }

    private function seedPages()
    {
        $home = Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Home',
                'is_home' => true,
                'is_system' => true,
                'is_active' => true,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'title' => 'About Us',
                'content' => '<p>Welcome to Demo Developer. We have been building exceptional properties for over two decades.</p>',
                'is_active' => true,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'contact'],
            [
                'title' => 'Contact Us',
                'content' => '<p>Get in touch with us using the form below or visit our office.</p>',
                'is_active' => true,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'landowner-proposal'],
            [
                'title' => 'Landowner Proposal',
                'content' => '<p>Do you have a prime piece of land? Partner with us for a lucrative joint venture.</p>',
                'is_active' => true,
            ]
        );

        return $home;
    }

    private function seedProjects()
    {
        $projects = [];

        // Project 1
        $projects[] = Project::updateOrCreate(
            ['title' => 'Skyline Residences (Demo)'],
            [
                'location' => 'Downtown Ave',
                'type' => 'residential',
                'status' => 'ongoing',
                'is_featured' => true,
                'details' => 'A premier residential tower offering luxury living.',
                'land_area' => '10 Kathas',
                'number_of_units' => '40'
            ]
        );

        // Project 2
        $projects[] = Project::updateOrCreate(
            ['title' => 'Oasis Commercial (Demo)'],
            [
                'location' => 'Business District',
                'type' => 'commercial',
                'status' => 'completed',
                'is_featured' => true,
                'details' => 'State of the art commercial complex.',
                'land_area' => '15 Kathas',
                'number_of_units' => '80'
            ]
        );

        // Seed some relations for the first project
        if (isset($projects[0])) {
            ProjectSpecification::updateOrCreate(
                ['project_id' => $projects[0]->id, 'name' => 'Flooring'],
                ['group_name' => 'General', 'value' => 'Premium imported tiles.']
            );

            $amenity = \App\Models\Amenity::updateOrCreate(
                ['title' => 'Swimming Pool'],
                ['icon' => 'fa-swimmer']
            );
            $projects[0]->amenities()->syncWithoutDetaching([$amenity->id]);
            
            ProjectProgressUpdate::updateOrCreate(
                ['project_id' => $projects[0]->id, 'date' => now()->subDays(10)->toDateString()],
                ['title' => 'Roof casting completed.', 'description' => 'We successfully completed the roof casting.']
            );
        }

        return $projects;
    }

    private function seedMenus()
    {
        // Primary Menu
        $primary = Menu::updateOrCreate(['location' => 'primary'], ['name' => 'Main Navigation']);
        
        MenuItem::updateOrCreate(['menu_id' => $primary->id, 'title' => 'Home'], ['url' => '/', 'sort_order' => 1]);
        MenuItem::updateOrCreate(['menu_id' => $primary->id, 'title' => 'Projects'], ['url' => '/projects', 'sort_order' => 2]);
        MenuItem::updateOrCreate(['menu_id' => $primary->id, 'title' => 'About'], ['url' => '/about', 'sort_order' => 3]);
        MenuItem::updateOrCreate(['menu_id' => $primary->id, 'title' => 'Contact'], ['url' => '/contact', 'sort_order' => 4]);

        // Footer Menu
        $footer = Menu::updateOrCreate(['location' => 'footer'], ['name' => 'Footer Links']);
        MenuItem::updateOrCreate(['menu_id' => $footer->id, 'title' => 'About Us'], ['url' => '/about', 'sort_order' => 1]);
        MenuItem::updateOrCreate(['menu_id' => $footer->id, 'title' => 'Privacy Policy'], ['url' => '/privacy-policy', 'sort_order' => 2]);
    }

    private function seedBlocks($homePage, $projects)
    {
        $heroMedia = \App\Models\Media::updateOrCreate(
            ['file_name' => 'hero-1.jpeg'],
            [
                'path' => 'demo/hero-1.jpeg',
                'original_name' => 'hero-1.jpeg',
                'disk' => 'public',
                'mime_type' => 'image/jpeg',
                'size' => 1024,
                'alt_text' => 'Demo Hero Image'
            ]
        );

        $projectMedia = \App\Models\Media::updateOrCreate(
            ['file_name' => 'project-1.jpeg'],
            [
                'path' => 'demo/project-1.jpeg',
                'original_name' => 'project-1.jpeg',
                'disk' => 'public',
                'mime_type' => 'image/jpeg',
                'size' => 1024,
                'alt_text' => 'Demo Project Image'
            ]
        );

        $aboutMedia = \App\Models\Media::updateOrCreate(
            ['file_name' => 'about-1.jpeg'],
            [
                'path' => 'demo/about-1.jpeg',
                'original_name' => 'about-1.jpeg',
                'disk' => 'public',
                'mime_type' => 'image/jpeg',
                'size' => 1024,
                'alt_text' => 'Demo About Image'
            ]
        );

        // Update Projects with featured image
        foreach ($projects as $project) {
            $project->update(['featured_image' => $projectMedia->id]);
        }

        // 1. Hero Slider
        $hero = ContentBlock::updateOrCreate(
            ['name' => 'Demo Hero Slider'],
            [
                'type' => 'HeroSlider',
                'is_active' => true,
                'content' => [
                    'slides' => [
                        [
                            'title' => 'Redefining Urban Living',
                            'subtitle' => 'Experience the pinnacle of luxury.',
                            'button_text' => 'View Projects',
                            'button_url' => '/projects',
                            'image_id' => $heroMedia->id
                        ]
                    ]
                ]
            ]
        );

        // 2. Featured Projects
        $feat = ContentBlock::updateOrCreate(
            ['name' => 'Demo Featured Projects'],
            [
                'type' => 'FeaturedProjects',
                'is_active' => true,
                'content' => [
                    'heading' => 'Our Featured Properties',
                    'project_ids' => collect($projects)->pluck('id')->toArray(),
                    'button_text' => 'All Projects',
                    'button_url' => '/projects'
                ]
            ]
        );

        // 3. About
        $about = ContentBlock::updateOrCreate(
            ['name' => 'Demo About'],
            [
                'type' => 'About',
                'is_active' => true,
                'content' => [
                    'heading' => 'Who We Are',
                    'subheading' => 'A legacy of excellence.',
                    'description' => '<p>We are a leading real estate developer committed to building sustainable and modern spaces.</p>',
                    'button_text' => 'Read More',
                    'button_url' => '/about'
                ]
            ]
        );

        // 4. Contact Form
        $contactFormId = Form::where('title', 'General Contact (Demo)')->value('id');
        $contact = ContentBlock::updateOrCreate(
            ['name' => 'Demo Contact Form'],
            [
                'type' => 'ContactForm',
                'is_active' => true,
                'content' => [
                    'heading' => 'Get In Touch',
                    'subheading' => 'We would love to hear from you.',
                    'form_id' => $contactFormId
                ]
            ]
        );

        // Sync Blocks to Page
        // Instead of pure sync (which deletes user blocks), we just updateOrCreate pivots
        $blocks = [
            ['block_id' => $hero->id, 'sort_order' => 1],
            ['block_id' => $feat->id, 'sort_order' => 2],
            ['block_id' => $about->id, 'sort_order' => 3],
            ['block_id' => $contact->id, 'sort_order' => 4],
        ];

        foreach ($blocks as $b) {
            PageBlock::updateOrCreate(
                ['page_id' => $homePage->id, 'content_block_id' => $b['block_id']],
                ['sort_order' => $b['sort_order']]
            );
        }
    }
}
