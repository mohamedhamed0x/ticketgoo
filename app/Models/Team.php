<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;

use App\Models\Event;

class Team extends Model
{
    use HasTranslations, SoftDeletes;

    protected $table = 'teams';
    protected $fillable = ['football_ticket_net_id', 'name', 'nice_name', 'image', 'is_popular'];
    public $translatable = ['name', 'nice_name'];

    protected $attributes = [
        'is_popular' => true,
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

    public function eventsAsTeam1()
    {
        return $this->hasMany(Event::class, 'team1_id')->whereNull('football_ticket_net_id');
    }

    public function eventsAsTeam2()
    {
        return $this->hasMany(Event::class, 'team2_id')->whereNull('football_ticket_net_id');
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
