<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StadiumMapSection extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'stadium_map_id',
        'name',
        'svg_path',
        'map_section_ids',
    ];

    protected $casts = [
        'map_section_ids' => 'array',
    ];

    public function stadiumMap()
    {
        return $this->belongsTo(StadiumMap::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'stadium_map_section_id');
    }

}
