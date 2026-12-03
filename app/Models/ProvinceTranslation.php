<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProvinceTranslation extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'name',
        'slug',
    ];
}
