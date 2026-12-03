<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostTranslation extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'name',
        'slug',
        'detail',
        'content',
        'address',
        'unit',
        'title',
        'description',
    ];
}
