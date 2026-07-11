<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectProgressImage extends Model
{
    protected $fillable = ['project_progress_update_id', 'image', 'caption', 'sort_order'];

    public function progressUpdate()
    {
        return $this->belongsTo(ProjectProgressUpdate::class, 'project_progress_update_id');
    }
}
