<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SectionTranslation extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'tab',
        'heading',
        'content',
    ];
}
