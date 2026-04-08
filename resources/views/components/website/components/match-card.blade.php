@props(['event'])

@php
    $parsedDate = ($event->full_date && strtotime($event->full_date))
        ? \Carbon\Carbon::parse($event->full_date)
        : null;
    $dateDisplay = $parsedDate ? $parsedDate->format('M d Y') : ($event->date ?? 'TBA');
    $timeDisplay = $parsedDate ? $parsedDate->format('h:i A') : 'TBA';
    $startingPrice = isset($event->starting_price) ? number_format($event->starting_price, 0) : null;
    $currencySymbol = currency_symbol($event->ticket_currency_code ?? $event->currency_code ?? '');
@endphp

<div class="match-card item" data-event-date="{{ $event->date }}">
    <div class="match-card__header">
        <img src="{{ optional($event->league)->image ? url(optional($event->league)->image) : asset('website-assets/assets/images/ball.png') }}" alt="{{ $event->league?->name }}" class="img-fluid match-card__league-indicator js-skeleton-image">
        <span class="match-card__league-name">{{ $event->league?->name }}</span>
    </div>
    <div class="match-card__teams">
        <div class="match-card__team">
            <img src="{{ optional($event->team1)->image ? url(optional($event->team1)->image) : asset('website-assets/assets/images/logo.png') }}" alt="{{ optional($event->team1)->name }}" class="match-card__team-logo js-skeleton-image">
            <span class="match-card__team-name">{{ optional($event->team1)->name }}</span>
        </div>
        <div class="match-card__datetime">
            <div class="match-card__date">{{ $dateDisplay }}</div>
            <div class="match-card__time">{{ $timeDisplay }}</div>
        </div>
        <div class="match-card__team">
            <img src="{{ optional($event->team2)->image ? url(optional($event->team2)->image) : asset('website-assets/assets/images/logo.png') }}" alt="{{ optional($event->team2)->name }}" class="match-card__team-logo js-skeleton-image">
            <span class="match-card__team-name">{{ optional($event->team2)->name }}</span>
        </div>
    </div>
    <a href="{{ route('ticket.selection', $event) }}" class="btn match-card__book-btn">
        @if($startingPrice)
            Book Starting from {{ $currencySymbol }}{{ $startingPrice }}
        @else
            Book
        @endif
    </a>
</div>

