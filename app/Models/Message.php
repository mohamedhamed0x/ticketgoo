<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder;
use Spatie\Translatable\HasTranslations;

class Message extends Model
{
    protected $table="messages";

    use HasFactory,SoftDeletes;

    public $timestamps = true;

    protected $guarded = ["id"];


    // Define constants for user types
    public const TYPE_PROBLEM = 'problem';
    public const TYPE_FEEDBACK = 'feedback';

    /**
     * Scope a query to return only users of a specific type.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
