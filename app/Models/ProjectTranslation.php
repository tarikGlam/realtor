<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectTranslation extends Model
{
    protected $fillable = ['project_id', 'locale', 'title', 'location', 'type', 'status', 'description', 'features'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
