<?php

namespace App\Http\Controllers;

use App\Models\ThemeSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ThemeSettingController extends Controller
{
    public function index()
    {
        $setting = ThemeSetting::first() ?? new ThemeSetting();
        return view('admin.theme-settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'active_theme' => 'required|string',
            'primary_color' => 'required|string',
            'secondary_color' => 'required|string',
            'accent_color' => 'required|string',
            'font_family' => 'required|string',
            'button_radius' => 'required|string',
        ]);

        $setting = ThemeSetting::first();
        if ($setting) {
            $setting->update($request->all());
        } else {
            ThemeSetting::create($request->all());
        }

        Cache::forget('theme_settings_active');
        Cache::forget('theme_config_' . ($setting->active_theme ?? 'default'));

        return redirect()->back()->with('success', 'Theme settings updated successfully.');
    }
}
