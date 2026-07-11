<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Page;

class SitemapController extends Controller
{
    public function sitemap()
    {
        $projects = Project::whereIn('status', ['upcoming', 'ongoing', 'completed', 'delivered'])->latest()->get();
        $pages = Page::where('is_active', true)->latest()->get();

        return response()->view('frontend.sitemap', [
            'projects' => $projects,
            'pages' => $pages
        ])->header('Content-Type', 'text/xml');
    }

    public function robots()
    {
        $content = "User-agent: *\nDisallow:\n\nSitemap: " . url('sitemap.xml');
        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
