<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Image URL accessor — public/sliders/ ফোল্ডার থেকে সার্ভ করে
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path($this->image))) {
            return asset($this->image);
        }
        return asset('images/placeholder.png');
    }

    /**
     * সব active slider গুলো নতুন থেকে পুরনো ক্রমে
     */
    public static function getActive()
    {
        return self::where('is_active', true)
                   ->select('id', 'image')
                   ->latest()
                   ->get();
    }

    /**
     * Scope: শুধু active
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Model delete হলে image ফাইলও মুছবে
     */
    protected static function booted(): void
    {
        static::deleting(function (Slider $slider) {
            if ($slider->image && file_exists(public_path($slider->image))) {
                @unlink(public_path($slider->image));
            }
        });
    }
}
