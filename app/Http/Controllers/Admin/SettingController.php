<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Show the settings page.
     */
    public function index()
    {
        $settings = Setting::all()->groupBy('group')->mapWithKeys(function ($items, $group) {
            return [$group => $items->pluck('value', 'key')->toArray()];
        })->toArray();

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Store or update settings.
     */
    public function store(Request $request)
    {
        $request->validate([
            'branding.logo' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'branding.admin_logo' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'branding.favicon' => 'nullable|file|mimes:ico,png,svg|max:512',
            'seo.default_og_image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $groups = $request->except('_token');

        foreach ($groups as $group => $keys) {
            if (is_array($keys)) {
                foreach ($keys as $key => $value) {
                    // Handle file uploads (e.g., logos)
                    if ($request->hasFile("$group.$key")) {
                        $existing = Setting::where('group', $group)->where('key', $key)->value('value');
                        $file = $request->file("$group.$key");
                        $path = $file->store('settings', 'public');
                        $value = $path;

                        if ($existing && Storage::disk('public')->exists($existing)) {
                            Storage::disk('public')->delete($existing);
                        }
                    }

                    // Handle array values (e.g., dynamic repeaters)
                    if (is_array($value)) {
                        $value = json_encode(array_values(array_filter($value, function($item) {
                            if (is_array($item)) return count(array_filter($item)) > 0;
                            return !empty($item);
                        })));
                    }

                    Setting::updateOrCreate(
                        ['group' => $group, 'key' => $key],
                        ['value' => $value]
                    );

                    // Flush specific cache
                    Cache::forget("setting_{$key}");
                    Cache::forget("setting_{$group}.{$key}");
                }
            }
        }

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully.');
    }
}
