<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;

class ThemeManager
{
    /**
     * Get the active theme name.
     */
    public function getActiveTheme()
    {
        return Cache::remember('theme_settings_active', 86400, function () {
            if (\Illuminate\Support\Facades\Schema::hasTable('theme_settings')) {
                $setting = \App\Models\ThemeSetting::first();
                return $setting ? $setting->active_theme : 'default';
            }
            return 'default';
        });
    }

    /**
     * Get configuration for a specific theme from its theme.json file.
     */
    public function getThemeConfig($themeName)
    {
        $path = resource_path("views/frontend/themes/{$themeName}/theme.json");

        if (File::exists($path)) {
            $content = File::get($path);
            return json_decode($content, true);
        }

        return null;
    }

    /**
     * Get configuration for the currently active theme.
     */
    public function getActiveThemeConfig()
    {
        $activeTheme = $this->getActiveTheme();
        return Cache::rememberForever("theme_config_{$activeTheme}", function () use ($activeTheme) {
            return $this->getThemeConfig($activeTheme);
        });
    }

    /**
     * Discover all installed themes by scanning the themes directory for theme.json.
     */
    public function discoverThemes()
    {
        $themes = [];
        $themesPath = resource_path('views/frontend/themes');

        if (File::exists($themesPath)) {
            $directories = File::directories($themesPath);

            foreach ($directories as $directory) {
                $themeName = basename($directory);
                $config = $this->getThemeConfig($themeName);
                
                if ($config) {
                    $config['folder'] = $themeName;
                    $config['preview_image'] = asset("themes/{$themeName}/preview.jpg");
                    $themes[] = $config;
                }
            }
        }

        return $themes;
    }
}
