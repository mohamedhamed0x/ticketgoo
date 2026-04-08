<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class GameType extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected $table = 'game_types';

    protected $guarded = ['id'];

    public $translatable = ['name', 'main_text', 'sub_text'];

    protected $casts = [
        'home_league_ids' => 'array',
    ];

    public function leagues(){
        return $this->hasMany(League::class);
    }
}

