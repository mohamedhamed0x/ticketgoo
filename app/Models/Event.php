<?php

namespace App\Models;

use Stancl\Tenancy\Database\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use App\Models\Ticket;

class Event extends Model
{
    use BelongsToTenant;
    use SoftDeletes;
    use HasTranslations;

    protected $table = 'events';
    protected $fillable = [
        'football_ticket_net_id', 'name', 'date', 'full_date',
        'link', 'currency_code', 'stadium_id', 'league_id',
        'team1_id', 'team2_id', 'terms_and_conditions', 'about_event', 'is_popular', 'is_hot'
    ];

    protected $attributes = [
        'is_popular' => true,
        'is_hot' => false,
    ];

    protected $casts = [
        'is_popular' => 'boolean',
        'is_hot' => 'boolean',
    ];

    public $translatable = ['name', 'terms_and_conditions', 'about_event'];
    protected static function booted()
    {
        static::saving(function ($event) {
            $translations = $event->getTranslations('about_event');
            if (is_array($translations) && class_exists(\Mews\Purifier\Facades\Purifier::class)) {
                foreach ($translations as $locale => $value) {
                    if ($value) {
                        $event->setTranslation('about_event', $locale, \Mews\Purifier\Facades\Purifier::clean($value));
                    }
                }
            }
        });
    }
    public function scopeWithoutFootballTicketNetId($query)
    {
        return $query->whereNull('football_ticket_net_id');
    }

    public function stadium() {
        return $this->belongsTo(Stadium::class);
    }

    public function league() {
        return $this->belongsTo(League::class);
    }

    public function team1() {
        return $this->belongsTo(Team::class, 'team1_id');
    }

    public function team2() {
        return $this->belongsTo(Team::class, 'team2_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}


