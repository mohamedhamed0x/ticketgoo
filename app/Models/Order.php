<?php

namespace App\Models;

use Stancl\Tenancy\Database\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use BelongsToTenant, SoftDeletes;
    public const STATUSES = ['in_review', 'accepted', 'rejected', 'delivered'];
    public const PAY_STATUSES = ['unpaid', 'paid', 'refunded'];

    protected $fillable = [
        'event_id',
        'user_id',
        'promo_code_id',
        'status',
        'pay_status',
        'status_note',
        'ticket_file_path',
        'ticket_file_name',
        'ticket_uploaded_at',
        'total',
        'discount',
        'final_total',
        'stripe_transaction_id',
        'email',
        'phone',
        'first_name',
        'last_name',
        'address',
        'postcode',
        'city',
        'country',
        'address_type',
        'subscribe_newsletter',
        // Legacy fields (kept for backwards compatibility)
        'is_gift',
        'is_first_time',
        'seating_preference',
    ];

    protected $casts = [
        'total' => 'float',
        'discount' => 'float',
        'final_total' => 'float',
        'subscribe_newsletter' => 'boolean',
        'ticket_uploaded_at' => 'datetime',
        // Legacy fields
        'is_gift' => 'boolean',
        'is_first_time' => 'boolean',
        'seating_preference' => 'boolean',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(OrderTicket::class);
    }

    public function statusNotes(): HasMany
    {
        return $this->hasMany(OrderStatusNote::class);
    }

    public function isPaid(): bool
    {
        return $this->pay_status === 'paid';
    }

    public function isUnpaid(): bool
    {
        return $this->pay_status === 'unpaid';
    }

    public function canBePaid(): bool
    {
        return $this->isUnpaid();
    }
    
    public function markAsPaid(string $transactionId): void
    {
        $this->update(['pay_status' => 'paid', 'stripe_transaction_id' => $transactionId]);
    }

    public function belongsToUser(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    public function hasTicketFile(): bool
    {
        return filled($this->ticket_file_path);
    }
}


