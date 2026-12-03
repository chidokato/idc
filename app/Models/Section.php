<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model implements TranslatableContract
{
    use HasFactory, Translatable;

    public $translatedAttributes = ['tab', 'heading', 'content'];

    public $timestamps = true;
    
    public function Post()
    {
        return $this->hasOne(Post::class, 'id', 'post_id');
    }
    public function Images()
    {
        return $this->hasMany(Images::class, 'section_id', 'id');
    }
}
