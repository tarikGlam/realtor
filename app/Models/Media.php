<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'disk',
        'path',
        'file_name',
        'original_name',
        'mime_type',
        'size',
        'width',
        'height',
        'alt_text',
        'title',
        'caption',
        'folder',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];
}
