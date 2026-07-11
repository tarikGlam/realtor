<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectProgressUpdate extends Model
{
    protected $fillable = ['project_id', 'title', 'date', 'description', 'image', 'sort_order', 'progress_percentage'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function images()
    {
        return $this->hasMany(ProjectProgressImage::class, 'project_progress_update_id')->orderBy('sort_order');
    }
}
