<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'meta_title',
        'meta_description',
        'is_active',
        'status',
        'sort_order',
        'show_in_nav',
        'og_image',
        'canonical_url',
        'featured_image',
        'is_home',
        'is_system',
    ];

    public function blocks()
    {
        return $this->belongsToMany(ContentBlock::class, 'page_blocks')
                    ->using(PageBlock::class)
                    ->withPivot(['sort_order', 'section_key', 'visibility_settings'])
                    ->orderBy('page_blocks.sort_order');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($page) {
            if (empty($page->slug)) {
                $slug = \Illuminate\Support\Str::slug($page->title);
                $page->slug = self::generateUniqueSlug($slug, $page->id);
            } else {
                $page->slug = self::generateUniqueSlug(\Illuminate\Support\Str::slug($page->slug), $page->id);
            }
        });
    }

    protected static function generateUniqueSlug($slug, $ignoreId = null)
    {
        $reservedSlugs = [
            'admin', 'login', 'logout', 'register', 'projects', 'contact', 
            'sitemap.xml', 'robots.txt', 'api', 'storage'
        ];

        $originalSlug = $slug;
        $counter = 1;

        while (in_array($slug, $reservedSlugs) || static::where('slug', $slug)->where('id', '!=', $ignoreId)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
