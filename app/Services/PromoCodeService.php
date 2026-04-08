<?php

namespace App\Services;

use App\Models\Event;
use App\Models\PromoCode;

class PromoCodeService
{
    public function applyDiscount(?int $promoId, float $total): object
    {
        if (!$promoId) {
            return (object) ['promoCodeId' => null, 'amount' => 0];
        }

        $promo = PromoCode::find($promoId);

        if (!$promo || !$promo->isValid()) {
            return (object) ['promoCodeId' => null, 'amount' => 0];
        }

        // Calculate discount (assuming percentage for simplicity, but could be amount)
        $discountAmount = ($promo->discount / 100) * $total;

        return (object) [
            'promoCodeId' => $promo->id,
            'amount' => min($discountAmount, $total), // Cap discount to total
        ];
    }
}
