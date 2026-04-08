@props(['league', 'events'])

<section class="py-12 md:py-16 border-b border-[var(--color-glass-border)] last:border-b-0 reveal-item">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="flex items-end justify-between mb-8">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-[var(--color-bg-surface-2)] border border-[var(--color-glass-border)] flex items-center justify-center p-2 md:p-3 shadow-md">
                    <img src="{{ $league->image ? url($league->image) : asset('website-assets/assets/images/ball.png') }}" alt="{{ $league->name }}" class="max-w-full max-h-full object-contain">
                </div>
                <div>
                    <h2 class="text-2xl md:text-4xl font-extrabold text-[var(--color-text-primary)] tracking-tight uppercase">{{ $league->name }}</h2>
                    <p class="text-[var(--color-text-secondary)] text-sm md:text-base font-medium">{{ __('Upcoming Matches') }}</p>
                </div>
            </div>
            <a href="{{ route('matches.index', ['league' => $league->slug ?? $league->id]) }}" class="hidden sm:inline-flex items-center gap-2 text-sm font-bold text-[var(--color-accent-primary)] hover:text-[var(--color-accent-secondary)] transition-colors duration-300">
                {{ __('See All') }}
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

        <!-- Carousel -->
        @if($events && $events->count() > 0)
            <x-ui.carousel>
                @foreach($events as $event)
                    <div class="w-[85vw] sm:w-[350px] flex-shrink-0 pb-4">
                        @if(isset($event->team1) && isset($event->team2))
                            <x-website.components.match-card :event="$event" />
                        @else
                            <x-website.components.race-card :event="$event" />
                        @endif
                    </div>
                @endforeach
            </x-ui.carousel>
        @else
            <div class="py-12 text-center bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-xl">
                <p class="text-[var(--color-text-secondary)]">{{ __('No upcoming events for this league.') }}</p>
            </div>
        @endif

        <!-- Mobile See All -->
        <div class="mt-6 text-center sm:hidden">
            <a href="{{ route('matches.index', ['league' => $league->slug ?? $league->id]) }}" class="inline-flex border border-[var(--color-accent-primary)] text-[var(--color-accent-primary)] px-6 py-3 rounded font-bold w-full justify-center text-sm">
                {{ __('See All Matches') }}
            </a>
        </div>
    </div>
</section>
