<?php

namespace App\Models;

use Stancl\Tenancy\Database\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use BelongsToTenant;
    use SoftDeletes;

    protected $fillable = [
        'event_id',
        'football_ticket_net_id',
        'price',
        'currency_code',
        'fee',
        'max_tickets',
        'is_singles',
        'is_sold_out',
        'type',
        'split_type',
        'link',
        'description',
        'category',
        'fee_for_quantities',
        'custom_price',
        'stadium_map_section_id',
        'color',
    ];

    protected $casts = [
        'category' => 'array',
        'fee_for_quantities' => 'array',
        'is_singles' => 'boolean',
        'is_sold_out' => 'boolean',
        'price' => 'float',
        'fee' => 'float',
        'custom_price' => 'float',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function stadiumSection()
    {
        return $this->belongsTo(StadiumMapSection::class, 'stadium_map_section_id');
    }

    public function orderTickets()
    {
        return $this->hasMany(OrderTicket::class);
    }

    public function getAvailableTicketsAttribute(): ?int
    {
        if ($this->max_tickets === null) {
            return null;
        }

        $ordered = $this->ordered_quantity ?? $this->orderTickets()
            ->whereHas('order', fn($q) => $q->where('status', '!=', 'rejected')
                                            ->where('pay_status', '!=', 'refunded'))
            ->sum('quantity');

        return max($this->max_tickets - $ordered, 0);
    }

    public function getFinalPriceAttribute()
    {
        return $this->custom_price ?? $this->price;
    }

    public function getCategoryLabelAttribute(): ?string
    {
        $category = $this->category;

        if (is_string($category)) {
            $label = trim($category);
            return $label !== '' ? $label : null;
        }

        if (is_array($category)) {
            $locale = app()->getLocale();
            $label = trim((string) ($category[$locale] ?? $category['en'] ?? $category['ar'] ?? ''));
            return $label !== '' ? $label : null;
        }

        return null;
    }

    public function getDisplayNameAttribute()
    {
        return collect([
            $this->category_label ?? $this->stadiumSection?->name,
            $this->description ?: 'Ticket #' . $this->id,
        ])->filter()->unique()->implode(' - ');
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'Electronic Ticket' => 'fas fa-envelope-open',
            'Mobile Ticket' => 'fas fa-mobile-alt',
            'Physical Ticket' => 'fas fa-ticket-alt',
            default => 'fas fa-ticket-alt',
        };
    }
}


