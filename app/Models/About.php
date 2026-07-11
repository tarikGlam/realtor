<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class About extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'abouts';

    /**
     * The attributes that are mass assignable.
     * যে properties গুলো mass assignment এ ব্যবহার করা যায়
     */
    protected $fillable = [
        'title',
        'subtitle',
        'image',
        'description',
        'features',
        'button_text',
        'button_link',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     * কোন attributes গুলো cast করতে হবে
     */
    protected $casts = [
        'is_active' => 'boolean',
        'features' => 'array', // JSON array
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [];

    /**
     * Get the active about section
     */
    public static function getActive()
    {
        return self::where('is_active', true)->first();
    }

    /**
     * Get image URL attribute
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return null;
    }

    /**
     * Scope to get only active records
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
