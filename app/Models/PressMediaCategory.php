<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PressMediaCategory extends Model
{
    use HasFactory;

    protected $table = 'press_media_categories';
    protected $fillable = ['name'];

    public function pressMedia()
    {
        return $this->hasMany(PressMedia::class, 'category_id');
    }
}
