<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Option extends \Appstract\Options\Option
{
    use SoftDeletes;

    const GROUP=[
        'general',
        'social',
        'flash_sale',
    ];
}
