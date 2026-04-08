<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NewsComment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'news_id',
        'name',
        'comment',
        'status',
    ];

    public function news()
    {
        return $this->belongsTo(News::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
