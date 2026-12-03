<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingTranslation extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'name',
        'address',
        'title',
        'description',
        'footer',
        'header',
        'content_cart',
        'register',
    ];
}
