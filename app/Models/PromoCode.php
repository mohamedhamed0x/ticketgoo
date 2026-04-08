<?php

namespace App\Models;

use Stancl\Tenancy\Database\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromoCode extends Model
{
    use BelongsToTenant, SoftDeletes;
    protected $fillable = [
        'code',
        'discount_type',
        'discount_amount',
        'starts_at',
        'ends_at',
        'game_type_id',
        'league_id',
        'team_id',
        'max_uses',
        'used',
    ];

    protected $casts = [
        'discount_amount' => 'float',
        'starts_at' => 'date',
        'ends_at' => 'date',
    ];

    public function gameType(): BelongsTo
    {
        return $this->belongsTo(GameType::class);
    }

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function isValid(): bool
    {
        $now = now();
        if (($this->starts_at && $now->lt($this->starts_at)) ||
            ($this->ends_at && $now->gt($this->ends_at))) {
            return false;
        }

        if ($this->max_uses && $this->used >= $this->max_uses) {
            return false;
        }

        return true;
    }

    public function isApplicableTo(Event $event): bool
    {
        if ($this->team_id && !in_array($this->team_id, [$event->team1_id, $event->team2_id])) {
            return false;
        }
        
        // Assuming there could be league_id and game_type_id checks down the line,
        // this encapsulates the core 'is this event valid for this promo code' logic.
        return $this->isValid();
    }
}


