<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'status',
        'type',
        'location',
        'hero_image',
        'featured_image',
        'details',
        'address',
        'land_area',
        'elevator',
        'stair',
        'consultant',
        'video',
        'floor_plan',
        'features',
        'is_featured',
        'building_height',
        'number_of_units',
        'unit_per_floor',
        'bedroom_option',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'number_of_units' => 'integer',
        'unit_per_floor' => 'integer',
    ];

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'project_amenity')
            ->withPivot('position')
            ->withTimestamps();
    }

    public function progressUpdates()
    {
        return $this->hasMany(ProjectProgressUpdate::class)->orderBy('sort_order');
    }

    public function specifications()
    {
        return $this->hasMany(ProjectSpecification::class)->orderBy('sort_order');
    }

    public function approvals()
    {
        return $this->hasMany(ProjectApproval::class)->orderBy('sort_order');
    }

    public function nearbyPlaces()
    {
        return $this->hasMany(ProjectNearbyPlace::class)->orderBy('sort_order');
    }


    public function imageBasePath(): string
    {
        return "project/images/{$this->id}";
    }
    public function currentImagesPath(): string
    {
        return $this->imageBasePath() . '/current';
    }
    public function promoImagesPath(): string
    {
        return $this->imageBasePath() . '/promo';
    }
    public function downloadsPath(): string
    {
        return $this->imageBasePath() . '/downloads';
    }

    public function projectImages()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('position');
    }

    public function currentImages()
    {
        return $this->hasMany(ProjectImage::class)
            ->where('type', 'current')->orderBy('position');
    }

    public function promoImages()
    {
        return $this->hasMany(ProjectImage::class)
            ->where('type', 'promo')->orderBy('position');
    }
}
