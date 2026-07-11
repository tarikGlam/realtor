<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'group',
        'key',
        'value',
    ];

    /**
     * Helper to get a setting value quickly
     */
    public static function getVal($key, $default = null)
    {
        return \Illuminate\Support\Facades\Cache::rememberForever("setting_{$key}", function () use ($key, $default) {
            $query = self::query();

            if (str_contains($key, '.')) {
                [$group, $settingKey] = explode('.', $key, 2);
                $query->where('group', $group)->where('key', $settingKey);
            } else {
                $query->where('key', $key);
            }

            $setting = $query->first();
            return $setting ? $setting->value : $default;
        });
    }
}
