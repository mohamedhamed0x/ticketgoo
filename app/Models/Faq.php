<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Faq extends Model
{
    protected $table="faqs";

    use HasFactory,SoftDeletes,HasTranslations;

    public $timestamps = true;

    protected $guarded = ["id"];
    public $translatable = ['question','answer'];

}
