<?php

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use App\Models\ThemeSetting;

if (!function_exists('theme_view')) {
    /**
     * Resolve the view based on the active theme with fallback.
     * Order:
     * 1. themes/{active_theme}/{view}
     * 2. shared/{view}
     * 3. {view} (legacy fallback)
     */
    function theme_view($view, $data = [], $mergeData = [])
    {
        // For performance, we can cache the active theme setting
        $activeTheme = Cache::remember('theme_settings_active', 86400, function () {
            // Check if table exists to avoid errors during fresh migrations
            if (\Illuminate\Support\Facades\Schema::hasTable('theme_settings')) {
                $setting = ThemeSetting::first();
                return $setting ? $setting->active_theme : 'default';
            }
            return 'default';
        });

        // 1. Check active theme
        $themeViewPath = "frontend.themes.{$activeTheme}.{$view}";
        if (View::exists($themeViewPath)) {
            return view($themeViewPath, $data, $mergeData);
        }

        // 2. Check shared
        $sharedViewPath = "frontend.shared.{$view}";
        if (View::exists($sharedViewPath)) {
            return view($sharedViewPath, $data, $mergeData);
        }

        // 3. Fallback to default/legacy
        return view("frontend.{$view}", $data, $mergeData);
    }
}

if (!function_exists('theme_asset')) {
    /**
     * Resolve the asset path based on the active theme with fallback.
     */
    function theme_asset($path)
    {
        $activeTheme = Cache::remember('theme_settings_active', 86400, function () {
            if (\Illuminate\Support\Facades\Schema::hasTable('theme_settings')) {
                $setting = ThemeSetting::first();
                return $setting ? $setting->active_theme : 'default';
            }
            return 'default';
        });

        // Check if theme specific asset exists in public folder
        if (file_exists(public_path("themes/{$activeTheme}/{$path}"))) {
            return asset("themes/{$activeTheme}/{$path}");
        }

        // Fallback to default frontend assets
        return asset("frontend/{$path}");
    }
}

if (!function_exists('setting')) {
    /**
     * Retrieve a global setting value.
     */
    function setting($key, $default = null)
    {
        return \App\Models\Setting::getVal($key, $default);
    }
}

if (!function_exists('theme_view_path')) {
    /**
     * Get the correct fallback view path for a theme view (e.g. 'blocks.hero-slider').
     */
    function theme_view_path($view)
    {
        $themeManager = app(\App\Services\ThemeManager::class);
        $activeTheme = $themeManager->getActiveTheme();

        // 1. Check if view exists in the active theme
        if (view()->exists("frontend.themes.{$activeTheme}.{$view}")) {
            return "frontend.themes.{$activeTheme}.{$view}";
        }

        // 2. Check if view exists in shared
        if (view()->exists("frontend.shared.{$view}")) {
            return "frontend.shared.{$view}";
        }

        // 3. Check legacy frontend path
        if (view()->exists("frontend.{$view}")) {
            return "frontend.{$view}";
        }

        // Fallback to active theme to trigger native error if missing
        return "frontend.themes.{$activeTheme}.{$view}";
    }
}

if (!function_exists('media_url')) {
    /**
     * Resolve a Media ID to its public URL.
     */
    function media_url($id, $default = null)
    {
        if (!$id) return $default;
        
        $media = \App\Models\Media::find($id);
        if ($media && \Illuminate\Support\Facades\Storage::disk($media->disk)->exists($media->path)) {
            return \Illuminate\Support\Facades\Storage::disk($media->disk)->url($media->path);
        }
        
        return $default;
    }
}
