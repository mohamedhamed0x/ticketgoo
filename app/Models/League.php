<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;

class League extends Model
{
    use HasTranslations, SoftDeletes;

    protected $table = 'leagues';
    protected $guarded = ['id'];
    public $translatable = ['name', 'nice_name'];
    protected $attributes = [
        'game_type_id' => 1,
        'is_popular'   => true,
    ];

    protected $casts = [
        'is_popular' => 'boolean',
    ];

    public function getImageAttribute($value): mixed
    {
        return $this->normalizeImagePath($value);
    }

    public function setImageAttribute($value): void
    {
        $this->attributes['image'] = $this->normalizeImagePath($value);
    }


    public function events(){
        return $this->hasMany(Event::class)->whereNull('football_ticket_net_id');
    }

    public function gameType(){
        return $this->belongsTo(GameType::class);
    }

    private function normalizeImagePath($value): mixed
    {
        if (!is_string($value) || $value === '') {
            return $value;
        }

        if (!Str::startsWith($value, ['http://', 'https://'])) {
            return $value;
        }

        $host = strtolower((string) parse_url($value, PHP_URL_HOST));
        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));

        $allowedHosts = array_filter([$appHost, 'localhost', '127.0.0.1']);
        if ($host !== '' && !in_array($host, $allowedHosts, true)) {
            return $value;
        }

        $path = parse_url($value, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            return $value;
        }

        return '/' . ltrim($path, '/');
    }
}
