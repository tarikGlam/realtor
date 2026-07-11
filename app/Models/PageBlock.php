<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PageBlock extends Pivot
{
    protected $table = 'page_blocks';

    protected $fillable = [
        'page_id',
        'content_block_id',
        'sort_order',
        'section_key',
        'visibility_settings',
    ];

    protected $casts = [
        'visibility_settings' => 'array',
    ];
}
