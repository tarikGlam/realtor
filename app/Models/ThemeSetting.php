<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThemeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'active_theme',
        'primary_color',
        'secondary_color',
        'accent_color',
        'font_family',
        'header_style',
        'footer_style',
        'button_radius',
        'map_marker_style',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];
}
