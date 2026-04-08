@php
    $cart = session('cart', []);
    $event = $event ?? null;
    $tickets = $tickets ?? collect();
    $total = $total ?? 0;
    $currencyCode = $currencyCode ?? null;
    $editable = $editable ?? true;
    $promoCode = $promoCode ?? null;
    $discount = $discount ?? 0;
    $finalTotal = $finalTotal ?? ($total - $discount);
    $showCouponInput = $showCouponInput ?? $editable;
    if (!$event) {
        $eventId = session('cart_event_id');
        if ($eventId) {
            $event = \App\Models\Event::with(['stadium', 'league', 'team1', 'team2'])->find($eventId);
        }
    }
    if (!$currencyCode && $event) {
        $currencyCode = $event->currency_code;
    }
    if ($tickets->isEmpty() && $event && $cart) {
        $tickets = \App\Models\Ticket::whereIn('id', array_keys($cart))
            ->get()
            ->map(function ($ticket) use ($cart, &$total, &$currencyCode) {
                $ticket->quantity = $cart[$ticket->id];
                $ticket->total_price = $ticket->final_price * $ticket->quantity;
                $total += $ticket->total_price;
                $currencyCode = $ticket->currency_code;
                return $ticket;
            });
    }
@endphp

@if($event && ($tickets->isNotEmpty() || count($cart)))
<div class="booking-summary">
    <div class="summary-header">
        <h2>Booking Summary</h2>
    </div>

    <img src="{{ optional($event->stadium)->image ? url($event->stadium->image) : asset('website-assets/assets/images/stadium.png') }}" alt="Stadium" class="stadium-image js-skeleton-image">

    <div class="match-info">
        <p class="competition">{{ $event->league?->name }}</p>
        <h3 class="teams">{{ optional($event->team1)->name }} vs {{ optional($event->team2)->name }}</h3>
        <div class="details">
            <div class="detail-item">
                <i class="far fa-calendar-alt mr-2"></i>
                <span>{{ $event->full_date ? \Carbon\Carbon::parse($event->full_date)->format('l, d F Y, h:i A') : 'TBA' }}</span>
            </div>
            <div class="detail-item">
                <i class="fas fa-map-marker-alt mr-2"></i>
                <span>{{ $event->stadium?->name }}</span>
            </div>
        </div>
    </div>

    @foreach ($tickets as $ticket)
        <div class="ticket-item" data-ticket-id="{{ $ticket->id }}" data-unit-price="{{ $ticket->final_price }}" data-max="{{ $ticket->available_tickets ?? '' }}">
            <div class="ticket-info">
                <h3>{{ $ticket->display_name }}</h3>
                <span class="ticket-type"><i class="{{ $ticket->type_icon }}"></i> {{ $ticket->type }}</span>
            </div>
            <div class="quantity-controls">
                @if($editable)
                    <button class="decrease">-</button>
                @endif
                <span class="quantity">{{ $ticket->quantity }}</span>
                @if($editable)
                    <button class="increase">+</button>
                @endif
            </div>
        </div>
    @endforeach

    <div class="seating-preference">
        <div class="preference-info">
            <img src="{{ asset('website-assets/assets/images/seat.png') }}">
            <div class="text">
                <h4>We want to be seated together</h4>
                <p>You will be seated together</p>
            </div>
        </div>
        <div class="toggle"></div>
        @if(($showSeatingInput ?? false) && ($formId ?? false))
            <input type="hidden" name="seating_preference" id="seating_preference" value="{{ $seatingPreference ?? 1 }}" form="{{ $formId }}">
        @endif
    </div>

    @if($showCouponInput || $promoCode)
    <div class="coupon-section">
        <h3 class="coupon-header">Coupon</h3>

        @if($showCouponInput)
            <div class="coupon-input align-items-center">
                <input type="text" id="coupon-input" placeholder="Enter coupon code">
                <button type="button" class="apply-btn" onclick="applyCoupon()">Apply</button>
            </div>
            <div class="coupon-item" id="applied-coupon" style="display: {{ $promoCode ? 'flex' : 'none' }};">
                <span class="coupon-code">{{ $promoCode }}</span>
                <button type="button" class="remove-btn" onclick="removeCoupon()">Remove</button>
            </div>
            @if(($formId ?? false))
                <input type="hidden" name="promo_code" id="promo_code" form="{{ $formId }}" value="{{ $promoCode }}">
            @endif
        @else
            @if($promoCode)
                <div class="coupon-item" id="applied-coupon" style="display:flex;">
                    <span class="coupon-code">{{ $promoCode }}</span>
                </div>
            @endif
        @endif
    </div>
    @endif

    <div class="price-breakdown">
        @foreach ($tickets as $ticket)
            <div class="price-item" data-ticket-id="{{ $ticket->id }}" data-unit-price="{{ $ticket->final_price }}" data-name="{{ $ticket->display_name }}" data-quantity="{{ $ticket->quantity }}">
                <span class="label">x{{ $ticket->quantity }} {{ $ticket->display_name }}</span>
                <span class="amount">{{ currency_symbol($ticket->currency_code) }}{{ number_format($ticket->total_price, 2) }}</span>
            </div>
        @endforeach
        <div class="price-item discount" id="discount-item" style="display: {{ $discount > 0 ? 'flex' : 'none' }};">
            <span class="label">Discount</span>
            <span class="amount" id="discount-amount">-{{ currency_symbol($currencyCode) }}{{ number_format($discount, 2) }}</span>
        </div>
        <div class="price-item total">
            <span class="label">Total</span>
            <span class="amount" id="total-amount">{{ currency_symbol($currencyCode) }}{{ number_format($finalTotal, 2) }}</span>
        </div>
        <p class="no-fees">No hidden fees</p>
    </div>

    @if(($showPayButton ?? false) && ($formId ?? false))
        <button id="pay-now-btn" type="submit" form="{{ $formId }}" class="btn proceed-btn">Pay Now</button>
    @endif
</div>
@endif

@if($event && $editable && ($tickets->isNotEmpty() || count($cart)))
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const currencySymbol = '{{ currency_symbol($currencyCode) }}';
    const notify = (message, type = 'error') => {
        if (window.appToast) {
            window.appToast(message, type);
            return;
        }
        alert(message);
    };

    document.querySelectorAll('.booking-summary .ticket-item').forEach(function (item) {
        const minus = item.querySelector('.decrease');
        const plus = item.querySelector('.increase');
        const quantityEl = item.querySelector('.quantity');
        const ticketId = item.dataset.ticketId;
        const priceItem = document.querySelector('.price-item[data-ticket-id="' + ticketId + '"]');
        const max = parseInt(item.dataset.max);

        function updateDisplay(quantity) {
            if (quantity === 0) {
                if (priceItem) {
                    priceItem.remove();
                }
                item.remove();
            } else {
                quantityEl.textContent = quantity;
                if (priceItem) {
                    priceItem.dataset.quantity = quantity;
                    const name = priceItem.dataset.name;
                    const unit = parseFloat(priceItem.dataset.unitPrice);
                    priceItem.querySelector('.label').textContent = 'x' + quantity + ' ' + name;
                    priceItem.querySelector('.amount').textContent = currencySymbol + (unit * quantity).toFixed(2);
                }
            }

            let total = 0;
            document.querySelectorAll('.price-item[data-ticket-id]').forEach(function (pi) {
                const unit = parseFloat(pi.dataset.unitPrice);
                const q = parseInt(pi.dataset.quantity);
                total += unit * q;
            });
            const totalEl = document.querySelector('.price-item.total .amount');
            if (totalEl) {
                totalEl.textContent = currencySymbol + total.toFixed(2);
            }
            if (total === 0) {
                window.location.href = '{{ route('home') }}';
            }
        }

        function send(quantity) {
            fetch('{{ route('cart.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ ticket_id: ticketId, quantity: quantity })
            })
            .then(response => {
                if (response.status === 401 || response.status === 419) {
                    window.location.href = '{{ route('website.login') }}';
                    return null;
                }

                const contentType = response.headers.get('content-type') || '';
                const parse = contentType.includes('application/json')
                    ? response.json()
                    : Promise.resolve({});

                return parse.then(data => ({ ok: response.ok, data, status: response.status }));
            })
            .then(result => {
                if (!result) {
                    return;
                }

                if (!result.ok) {
                    throw new Error(result.data.message || `HTTP ${result.status}`);
                }

                const q = result.data.quantity !== undefined ? result.data.quantity : quantity;
                updateDisplay(q);
            })
            .catch(error => {
                notify(error.message || '{{ __('Unable to update cart') }}');
            });
        }

        if (minus) {
            minus.addEventListener('click', function () {
                let q = parseInt(quantityEl.textContent);
                if (q > 0) {
                    q--;
                    send(q);
                }
            });
        }

        if (plus) {
            plus.addEventListener('click', function () {
                let q = parseInt(quantityEl.textContent);
                if (isNaN(max) || q < max) {
                    q++;
                    send(q);
                }
            });
        }
    });
});
</script>
@endpush
@endif
