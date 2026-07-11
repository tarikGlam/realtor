<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Project;
use App\Models\Form;
use App\Models\Page;

class FrontendFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        // Seed the database to ensure we have required data like pages, menus, settings
        $this->artisan('db:seed', ['--class' => 'DemoDataSeeder']);
    }

    public function test_homepage_route_loads()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_cms_page_route_loads()
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
    }

    public function test_project_listing_loads()
    {
        $response = $this->get('/projects');
        $response->assertStatus(200);
    }

    public function test_project_detail_loads()
    {
        $project = Project::first();
        $this->assertNotNull($project);
        
        $response = $this->get(route('project.show', ['slug' => \Str::slug($project->title), 'id' => $project->id]));
        $response->assertStatus(200);
    }

    public function test_form_submission_creates_lead()
    {
        $form = Form::where('title', 'General Contact (Demo)')->first();
        $this->assertNotNull($form);

        $response = $this->post(route('forms.submit', $form->id), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'message' => 'Hello World'
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('leads', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
        ]);
    }

    public function test_sitemap_route_loads()
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
    }

    public function test_robots_route_loads()
    {
        $response = $this->get('/robots.txt');
        $response->assertStatus(200);
    }
}
