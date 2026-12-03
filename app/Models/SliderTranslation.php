<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SliderTranslation extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'name',
        'note',
        'content',
    ];
}
