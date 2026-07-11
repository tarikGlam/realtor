<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PressMedia extends Model
{
    use HasFactory;

    protected $table = 'press_media';
    protected $fillable = ['image', 'title', 'description', 'category_id','link'];

    public function category()
    {
        return $this->belongsTo(PressMediaCategory::class, 'category_id');
    }
}
