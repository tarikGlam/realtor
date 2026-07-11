<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'category',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ── Image URL ─────────────────────────────────────────────
    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path($this->image))) {
            return asset($this->image);
        }
        return asset('images/placeholder.png');
    }

    // ── Scopes ────────────────────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }

    // ── Static helpers ────────────────────────────────────────
    public static function getActive()
    {
        return self::active()->select('id', 'image', 'title')->ordered()->get();
    }

    public static function getAllCategories(): array
    {
        return self::whereNotNull('category')
                   ->where('category', '!=', '')
                   ->distinct()
                   ->pluck('category')
                   ->toArray();
    }

    // ── Auto-delete image file on model delete ─────────────────
    protected static function booted(): void
    {
        static::deleting(function (GalleryImage $image) {
            if ($image->image && file_exists(public_path($image->image))) {
                @unlink(public_path($image->image));
            }
        });
    }
}
