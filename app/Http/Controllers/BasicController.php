<?php

namespace App\Http\Controllers;
use App\Models\Project;
use App\Models\Slider;
use App\Models\Story;
use App\Models\PressMedia;
use App\Models\GalleryImage;
use App\Models\Amenity;

class BasicController extends Controller
{
    public function dashboard ()
    {
        // ── Projects ──────────────────────────────────────────────
        $totalProjects    = Project::count();
        $ongoingProjects  = Project::where('status', 'ongoing')->count();
        $upcomingProjects = Project::where('status', 'upcoming')->count();
        $deliveredProjects= Project::where('status', 'delivered')->count();
        $featuredProjects = Project::where('is_featured', true)->count();

        // Projects by type
        $commercialCount  = Project::where('type', 'commercial')->count();
        $residentialCount = Project::where('type', 'residential')->count();
        $mixedCount       = Project::where('type', 'mixed')->count();

        // Latest 5 projects
        $recentProjects   = Project::latest()->take(5)->get();

        // Monthly project additions (last 6 months)
        $monthlyProjects  = collect(range(5, 0))->map(function ($i) {
            $date = now()->subMonths($i);
            return [
                'month' => $date->format('M'),
                'count' => Project::whereYear('created_at', $date->year)
                                  ->whereMonth('created_at', $date->month)
                                  ->count(),
            ];
        });

        // ── Sliders ───────────────────────────────────────────────
        $totalSliders  = Slider::count();
        $activeSliders = Slider::where('is_active', true)->count();

        // ── Stories ───────────────────────────────────────────────
        $totalStories  = Story::count();
        $recentStories = Story::with('category')->latest()->take(4)->get();

        // ── Press & Media ─────────────────────────────────────────
        $totalPress    = PressMedia::count();

        // ── Gallery ───────────────────────────────────────────────
        $totalGallery  = GalleryImage::count();
        $activeGallery = GalleryImage::where('is_active', true)->count();

        // ── Amenities ─────────────────────────────────────────────
        $totalAmenities = Amenity::count();

        return view('admin.dashboard', compact(
            // projects
            'totalProjects', 'ongoingProjects', 'upcomingProjects', 'deliveredProjects',
            'featuredProjects', 'commercialCount', 'residentialCount', 'mixedCount',
            'recentProjects', 'monthlyProjects',
            // others
            'totalSliders',  'activeSliders',
            'totalStories',  'recentStories',
            'totalPress',
            'totalGallery',  'activeGallery',
            'totalAmenities'
        ));
    }


}
