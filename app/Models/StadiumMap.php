<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StadiumMap extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'stadium_id',
        'svg_url',
    ];

    public function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }

    public function sections()
    {
        return $this->hasMany(StadiumMapSection::class);
    }
}
