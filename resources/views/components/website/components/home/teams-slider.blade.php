@props(['popularTeams' => collect()])

@php
    $teamsHref = Route::has('teams.index') ? route('teams.index') : '#';
@endphp

<section class="bg-[#eef1f4] py-16">
    <div class="mx-auto w-full max-w-7xl px-6 md:px-10">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <h2 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic tracking-tight text-[#191c1e] md:text-4xl">TEAMS</h2>
                <p class="mt-2 text-sm text-[#44474d]">Quick access to your favorite clubs and team schedules.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ $teamsHref }}" class="inline-flex items-center justify-center rounded-xl border border-[#d5d7dd] bg-white px-4 py-2 text-xs font-extrabold uppercase tracking-[0.12em] text-[#191c1e] transition hover:border-[#191c1e]">
                    {{ __('View More') }}
                </a>
                <button type="button" class="home-teams-prev inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#c5c6cd] bg-white text-[#191c1e] transition-all duration-300 hover:bg-[var(--color-accent-secondary)] hover:text-white">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <button type="button" class="home-teams-next inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#c5c6cd] bg-white text-[#191c1e] transition-all duration-300 hover:bg-[var(--color-accent-secondary)] hover:text-white">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>
        </div>

        <div class="swiper home-teams-swiper">
            <div class="swiper-wrapper">
                @foreach($popularTeams as $team)
                    @php
                        $teamName = method_exists($team, 'getTranslation')
                            ? ($team->getTranslation('name', app()->getLocale(), false) ?: $team->getTranslation('name', 'en', false))
                            : (data_get($team, 'name.' . app()->getLocale()) ?? data_get($team, 'name.en') ?? $team->name);
                    @endphp
                    <div class="swiper-slide pb-2">
                        <x-website.components.home.cards.team-card 
                            :name="$teamName" 
                            :short="strtoupper(substr($teamName, 0, 3))" 
                            :image="$team->image ? url($team->image) : null"
                            :href="route('football.matches', ['team' => $team->id])"
                        />
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
