<x-layouts.app>
    @php
        $leaguesTitle = $selectedGameType?->name ? $selectedGameType->name . ' Leagues' : 'All Leagues';
        $leaguesDescription = $selectedGameType?->name
            ? 'Explore top ' . $selectedGameType->name . ' leagues and competitions.'
            : 'Explore all leagues and competitions available in our database.';
    @endphp

    <div class="bg-[#ffffff] pb-16 pt-24 text-[#191c1e]">
        <section class="px-6 md:px-10">
            <div class="mx-auto max-w-7xl overflow-hidden rounded-3xl bg-gradient-to-br from-[#1E3A8A] to-[#1D4ED8] px-7 py-10 text-white shadow-[0_24px_60px_rgba(25,28,30,0.22)] md:px-12">
                <div class="max-w-3xl space-y-4">
                    <span class="inline-flex rounded-full bg-[#F97316] px-4 py-1 text-xs font-black uppercase tracking-[0.2em] text-black">Competition Hub</span>
                    <h1 class="font-['Plus_Jakarta_Sans'] text-4xl font-black italic tracking-tight md:text-6xl">{{ $leaguesTitle }}</h1>
                    <p class="text-base text-white/85 md:text-lg">{{ $leaguesDescription }}</p>
                </div>
            </div>
        </section>

        <section class="mt-8 px-6 md:px-10">
            <div class="mx-auto max-w-7xl">
                <div class="scrollbar-hide mb-8 flex gap-2 overflow-x-auto pb-2">
                    <a href="{{ route('leagues.index') }}" class="inline-flex rounded-full px-4 py-2 text-xs font-extrabold uppercase tracking-[0.14em] transition-all duration-300 {{ request()->missing('game') ? 'bg-[#F97316] text-black' : 'bg-white text-[#44474d] border border-[#c5c6cd]' }}">All</a>
                    @foreach($gameTypes as $gameType)
                        <a href="{{ route('leagues.index', ['game' => $gameType->name]) }}" class="inline-flex rounded-full px-4 py-2 text-xs font-extrabold uppercase tracking-[0.14em] transition-all duration-300 {{ ($selectedGameType?->id === $gameType->id) ? 'bg-[#1E3A8A] text-white' : 'bg-white text-[#44474d] border border-[#c5c6cd] hover:bg-[#eef1f4]' }}">{{ $gameType->name }}</a>
                    @endforeach
                </div>

                @if($leagues->count() > 0)
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach($leagues as $league)
                            <x-website.components.home.cards.league-card
                                :label="data_get($league, 'name.' . app()->getLocale()) ?? data_get($league, 'name.en') ?? $league->name"
                                icon="emoji_events"
                                :image="$league->image ? url($league->image) : null"
                                :href="route('football.matches', ['league' => $league->id])"
                            />
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $leagues->links() }}
                    </div>
                @else
                    <div class="rounded-2xl border border-[#c5c6cd] bg-white px-6 py-16 text-center shadow-[0_14px_30px_rgba(25,28,30,0.08)]">
                        <h2 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic text-[#191c1e]">No Leagues Found</h2>
                        <p class="mt-3 text-[#44474d]">Try selecting another game category.</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-layouts.app>
