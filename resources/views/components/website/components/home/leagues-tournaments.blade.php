@props(['popularLeagues' => collect()])

@php
    $leaguesHref = Route::has('leagues.index') ? route('leagues.index') : '#';
@endphp

<section class="bg-[#ffffff] py-16">
    <div class="mx-auto w-full max-w-7xl px-6 md:px-10">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <h2 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic tracking-tight text-[#191c1e] md:text-4xl">LEAGUES & TOURNAMENTS</h2>
                <p class="mt-2 text-sm text-[#44474d]">Curated competitions across football, motorsport, and global events.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ $leaguesHref }}" class="inline-flex items-center justify-center rounded-xl border border-[#d5d7dd] bg-white px-4 py-2 text-xs font-extrabold uppercase tracking-[0.12em] text-[#191c1e] transition hover:border-[#191c1e]">
                    {{ __('View More') }}
                </a>
                <button type="button" class="home-leagues-prev inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#c5c6cd] bg-white text-[#191c1e] transition-all duration-300 hover:bg-[var(--color-accent-secondary)] hover:text-white">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <button type="button" class="home-leagues-next inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#c5c6cd] bg-white text-[#191c1e] transition-all duration-300 hover:bg-[var(--color-accent-secondary)] hover:text-white">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>
        </div>

        <div class="swiper home-leagues-swiper">
            <div class="swiper-wrapper">
                @foreach($popularLeagues as $league)
                    @php
                        $leagueName = method_exists($league, 'getTranslation')
                            ? ($league->getTranslation('name', app()->getLocale(), false) ?: $league->getTranslation('name', 'en', false))
                            : (data_get($league, 'name.' . app()->getLocale()) ?? data_get($league, 'name.en') ?? $league->name);
                    @endphp
                    <div class="swiper-slide pb-2">
                        <x-website.components.home.cards.league-card 
                            :label="$leagueName" 
                            :icon="$league->gameType?->name === 'Football' ? 'sports_soccer' : 'emoji_events'" 
                            :image="$league->image ? url($league->image) : null"
                            :href="route('leagues.show', $league->id)"
                        />
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
