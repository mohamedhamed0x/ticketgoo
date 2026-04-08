@props(['event'])

@php
    $parsedDate = ($event->full_date && strtotime($event->full_date))
        ? \Carbon\Carbon::parse($event->full_date)
        : null;
    $dateDisplay = $parsedDate ? $parsedDate->format('M d Y') : ($event->date ?? 'TBA');
    $timeDisplay = $parsedDate ? $parsedDate->format('h:i A') : 'TBA';
    $startingPrice = isset($event->starting_price) && $event->starting_price > 0 ? number_format($event->starting_price, 0) : null;
    $currencySymbol = currency_symbol($event->ticket_currency_code ?? $event->currency_code ?? '');
    $hasTickets = $event->total_tickets > 0;
    $image = optional($event->team1)->image ? url(optional($event->team1)->image) : asset('website-assets/assets/images/banner.png');
@endphp

<article class="group relative flex flex-col bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-xl overflow-hidden hover:-translate-y-1 hover:shadow-glow transition-all duration-300 will-change-transform">
    <!-- Link Overlay -->
    <a href="{{ route('ticket.selection', $event) }}" class="absolute inset-0 z-10" aria-label="{{ __('Book tickets for') }} {{ $event->name }}"></a>

    <!-- Top Bar -->
    <div class="flex justify-between items-center px-4 py-2 absolute top-0 left-0 right-0 z-20 bg-gradient-to-b from-[var(--color-bg-primary)]/80 to-transparent">
        <div class="flex items-center gap-2">
            <img src="{{ optional($event->league)->image ? url(optional($event->league)->image) : asset('website-assets/assets/images/ball.png') }}" alt="{{ $event->league?->name }}" class="w-5 h-5 object-contain">
        </div>
        <div class="flex items-center gap-2">
            @if($hasTickets)
                <span class="w-2 h-2 rounded-full bg-[var(--color-accent-success)] animate-pulse"></span>
            @else
                <span class="w-2 h-2 rounded-full bg-[var(--color-accent-error)]"></span>
            @endif
        </div>
    </div>

    <!-- Image Cover -->
    <div class="relative h-48 w-full overflow-hidden bg-[var(--color-glass-bg)]">
        <img src="{{ $image }}" alt="{{ $event->name ?? optional($event->team1)->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
        <div class="absolute inset-0 bg-gradient-to-t from-[var(--color-bg-surface-1)] via-transparent to-transparent"></div>
    </div>

    <!-- Content -->
    <div class="px-5 pt-2 pb-5 flex flex-col flex-1">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-[var(--color-accent-primary)] uppercase tracking-wider">{{ $event->league?->name ?? 'Event' }}</span>
            <div class="flex items-center gap-1 text-[var(--color-text-secondary)] text-xs">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>{{ $dateDisplay }}</span>
            </div>
        </div>

        <h3 class="font-black text-xl text-[var(--color-text-primary)] leading-tight mb-2 line-clamp-2">
            {{ $event->name ?? optional($event->team1)->name }}
        </h3>
        
        <p class="text-sm text-[var(--color-text-tertiary)] flex items-center gap-1 mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="truncate">{{ optional($event->stadium)->name ?? 'TBA' }}</span>
        </p>

        <!-- Bottom Row -->
        <div class="mt-auto flex items-end justify-between border-t border-[var(--color-glass-border)] pt-4">
            <div class="flex flex-col">
                <span class="text-[0.65rem] font-bold text-[var(--color-text-tertiary)] uppercase tracking-widest">{{ __('Starting From') }}</span>
                <span class="text-lg font-black text-[var(--color-text-primary)]">
                    @if($startingPrice)
                        {{ $currencySymbol }}{{ $startingPrice }}
                    @else
                        --
                    @endif
                </span>
            </div>
            
            <div class="h-10 px-4 flex items-center justify-center rounded font-bold text-sm bg-[var(--color-text-tertiary)]/20 text-[var(--color-text-primary)] group-hover:bg-[var(--color-accent-primary)] group-hover:text-black transition-colors duration-300">
                {{ __('Book') }}
            </div>
        </div>
    </div>
</article>
