<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use App\Models\Admin;
use App\Models\NewsComment;

class News extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected $fillable = ['title', 'description', 'image', 'reading_time', 'admin_id'];

    public $translatable = ['title', 'description'];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function comments()
    {
        return $this->hasMany(NewsComment::class);
    }
}
