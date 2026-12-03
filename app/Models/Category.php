<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model implements TranslatableContract
{
    use HasFactory, Translatable;

    public $translatedAttributes = ['name', 'slug', 'content', 'title', 'description'];

    public $timestamps = true;

    public function User()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function Post()
    {
        return $this->hasMany(Post::class, 'category_id', 'id');
    }
    public function Option()
    {
        return $this->hasMany(Post::class, 'category_id', 'id');
    }

}
