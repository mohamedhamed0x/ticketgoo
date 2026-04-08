@php
    $hasAnticipatedEvent = isset($anticipatedEvent) && $anticipatedEvent;
    $matchesUrl = isset($gameType) && $gameType->name === 'Football'
        ? route('football.matches')
        : route('matches.index');

    $kickoffAt = null;
    if ($hasAnticipatedEvent && !empty($anticipatedEvent->full_date) && strtotime($anticipatedEvent->full_date)) {
        $kickoffAt = \Carbon\Carbon::parse($anticipatedEvent->full_date)->toIso8601String();
    }

    $heroImages = [];
    if ($hasAnticipatedEvent) {
        if (!empty(optional($anticipatedEvent->team1)->image)) $heroImages[] = url($anticipatedEvent->team1->image);
        if (!empty(optional($anticipatedEvent->team2)->image)) $heroImages[] = url($anticipatedEvent->team2->image);
        if (!empty(optional($anticipatedEvent->league)->image)) $heroImages[] = url($anticipatedEvent->league->image);
    }
    if (isset($gameType) && !empty(optional($gameType)->image)) {
        $heroImages[] = url($gameType->image);
    }
    $heroImages = array_values(array_unique(array_filter($heroImages)));
    $heroPrimaryImage = $heroImages[0] ?? asset('website-assets/assets/images/banner.png');

    $eventDateLabel = $hasAnticipatedEvent && $anticipatedEvent->full_date
        ? \Carbon\Carbon::parse($anticipatedEvent->full_date)->format('l, d F Y - h:i A')
        : null;
@endphp

<section class="relative w-full h-[85vh] min-h-[600px] flex items-center justify-center overflow-hidden">
    <!-- BG Image & Gradient Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="{{ $heroPrimaryImage }}" alt="Hero Background" class="w-full h-full object-cover opacity-30 mix-blend-overlay scale-105 transition-transform duration-[20s] ease-out hover:scale-110">
        <div class="absolute inset-0 bg-gradient-to-t from-[var(--color-bg-primary)] via-[var(--color-bg-primary)]/80 to-[var(--color-bg-primary)]/20"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10 w-full">
        <div class="max-w-4xl mx-auto text-center reveal-item">
            @if($hasAnticipatedEvent)
                <div class="mb-6 inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[var(--color-glass-bg)] border border-[var(--color-glass-border)] text-sm font-medium text-[var(--color-accent-primary)] shadow-glow">
                    <span class="w-2 h-2 rounded-full bg-[var(--color-accent-primary)] animate-pulse"></span>
                    {{ __('Most Anticipated Match') }}
                </div>
                
                <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tight leading-[1.1] mb-6">
                    {{ optional($anticipatedEvent->team1)->name }}
                    <span class="text-[var(--color-text-secondary)] font-normal text-4xl block md:inline md:mx-4 my-2 md:my-0 italic">vs</span>
                    {{ optional($anticipatedEvent->team2)->name }}
                </h1>
                
                <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-3 text-[var(--color-text-secondary)] text-lg mb-8">
                    @if(optional($anticipatedEvent->league)->name)
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-[var(--color-accent-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 4v12l-4-2-4 2V4M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span class="font-semibold text-white">{{ $anticipatedEvent->league->name }}</span>
                        </div>
                    @endif
                    @if(optional($anticipatedEvent->stadium)->name)
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>{{ $anticipatedEvent->stadium->name }}</span>
                        </div>
                    @endif
                    @if($eventDateLabel)
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>{{ $eventDateLabel }}</span>
                        </div>
                    @endif
                </div>

                @if($kickoffAt)
                    <div class="flex justify-center gap-4 mb-10 countdown-timer" data-kickoff="{{ $kickoffAt }}">
                        <div class="flex flex-col items-center justify-center w-20 h-24 bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-lg shadow-lg">
                            <span class="text-3xl font-bold text-white font-mono" data-part="days">00</span>
                            <span class="text-xs uppercase tracking-wider text-[var(--color-text-tertiary)] mt-1">{{ __('Days') }}</span>
                        </div>
                        <div class="flex flex-col items-center justify-center w-20 h-24 bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-lg shadow-lg">
                            <span class="text-3xl font-bold text-white font-mono" data-part="hours">00</span>
                            <span class="text-xs uppercase tracking-wider text-[var(--color-text-tertiary)] mt-1">{{ __('Hours') }}</span>
                        </div>
                        <div class="flex flex-col items-center justify-center w-20 h-24 bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-lg shadow-lg">
                            <span class="text-3xl font-bold text-white font-mono" data-part="minutes">00</span>
                            <span class="text-xs uppercase tracking-wider text-[var(--color-text-tertiary)] mt-1">{{ __('Mins') }}</span>
                        </div>
                        <div class="flex flex-col items-center justify-center w-20 h-24 bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-lg shadow-lg">
                            <span class="text-3xl font-bold text-[var(--color-accent-primary)] font-mono" data-part="seconds">00</span>
                            <span class="text-xs uppercase tracking-wider text-[var(--color-text-tertiary)] mt-1">{{ __('Secs') }}</span>
                        </div>
                    </div>
                @endif
                
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('ticket.selection', $anticipatedEvent) }}" class="btn-primary w-full sm:w-auto inline-flex justify-center items-center gap-2 bg-[var(--color-accent-primary)] text-black px-8 py-4 rounded-md font-bold text-lg hover:bg-opacity-90 transition-colors">
                        <span>{{ __('Book from') }} {{ currency_symbol($anticipatedEvent->ticket_currency_code ?? $anticipatedEvent->currency_code ?? '') }}{{ number_format($anticipatedEvent->starting_price ?? 0, 0) }}</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                    <a href="{{ $matchesUrl }}" class="w-full sm:w-auto inline-flex justify-center items-center px-8 py-4 rounded-md font-bold text-lg border border-[var(--color-text-tertiary)] text-white hover:border-[var(--color-accent-primary)] hover:text-[var(--color-accent-primary)] transition-colors">
                        {{ __('View All Matches') }}
                    </a>
                </div>
            @else
                <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tight leading-[1.1] mb-6">
                    {!! isset($gameType) ? nl2br($gameType->main_text) : 'Experience The Thrill' !!}
                </h1>
                <p class="text-xl text-[var(--color-text-secondary)] mb-8 max-w-2xl mx-auto">
                    {!! isset($gameType) ? nl2br($gameType->sub_text) : 'Get your tickets for the most exclusive events worldwide.' !!}
                </p>
                <div class="flex justify-center gap-4">
                    <a href="{{ $matchesUrl }}" class="btn-primary px-8 py-4 bg-[var(--color-accent-primary)] text-black font-bold rounded-md">{{ __('Discover Events') }}</a>
                </div>
            @endif
        </div>
    </div>
</section>
