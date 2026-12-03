<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model implements TranslatableContract
{
    use HasFactory, Translatable;

    public $translatedAttributes = ['name', 'slug'];

    public $timestamps = true;

    public function District()
    {
        return $this->hasMany(District::class, 'province_id', 'id');
    }
    public function Ward()
    {
        return $this->hasMany(Ward::class, 'province_id', 'id');
    }
    public function Street()
    {
        return $this->hasMany(Street::class, 'province_id', 'id');
    }
    public function Post()
    {
        return $this->hasMany(Post::class, 'province_id', 'id');
    }
}
