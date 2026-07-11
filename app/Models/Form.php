<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'fields',
        'success_message',
        'notification_email',
        'lead_type',
        'metadata_mapping',
        'is_active',
    ];

    protected $casts = [
        'fields' => 'array',
        'metadata_mapping' => 'array',
        'is_active' => 'boolean',
    ];
}
