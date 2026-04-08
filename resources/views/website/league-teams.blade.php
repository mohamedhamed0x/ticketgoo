<x-layouts.app>
    <div class="bg-[#ffffff] pb-16 pt-24 text-[#191c1e]">
        <section class="px-6 md:px-10">
            <div class="mx-auto max-w-7xl overflow-hidden rounded-3xl bg-gradient-to-br from-[#1E3A8A] to-[#1D4ED8] px-7 py-10 text-white shadow-[0_24px_60px_rgba(25,28,30,0.22)] md:px-12 relative">
                @if($league->image)
                    <img src="{{ url($league->image) }}" class="absolute right-0 top-1/2 -translate-y-1/2 opacity-20 w-64 h-64 object-contain pointer-events-none" alt="" />
                @endif
                <div class="max-w-3xl space-y-4 relative z-10">
                    <span class="inline-flex rounded-full bg-[#F97316] px-4 py-1 text-xs font-black uppercase tracking-[0.2em] text-black">{{ $league->gameType?->name ?? 'League' }}</span>
                    <h1 class="font-['Plus_Jakarta_Sans'] text-4xl font-black italic tracking-tight md:text-6xl">{{ $league->name }}</h1>
                    <p class="text-base text-white/85 md:text-lg">Select a team to view their upcoming match tickets.</p>
                </div>
            </div>
        </section>

        <section class="mt-12 px-6 md:px-10">
            <div class="mx-auto max-w-7xl">
                <div class="mb-8 flex items-center justify-between border-b border-[#d5d7dd] pb-4">
                    <h2 class="font-['Plus_Jakarta_Sans'] text-2xl font-black italic text-[#191c1e]">{{ __('Participating Teams') }}</h2>
                    <span class="rounded-full bg-[#eef1f4] px-3 py-1 text-sm font-bold text-[#44474d]">{{ $teams->count() }} Teams</span>
                </div>

                @if($teams->count() > 0)
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:gap-6 xl:grid-cols-5">
                        @foreach($teams as $team)
                            <x-website.components.home.cards.team-card 
                                :name="$team->name" 
                                :short="strtoupper(substr($team->name, 0, 3))" 
                                :image="$team->image ? url($team->image) : null"
                                :href="route('football.matches', ['team' => $team->id, 'league' => $league->id])"
                            />
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-[#c5c6cd] bg-[#f8faff] px-6 py-16 text-center shadow-[0_14px_30px_rgba(25,28,30,0.08)]">
                        <svg class="mx-auto mb-4 h-16 w-16 text-[#6a6f77]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <h3 class="font-['Plus_Jakarta_Sans'] text-2xl font-black italic text-[#191c1e]">No Teams Found</h3>
                        <p class="mt-2 text-[#44474d]">There are currently no active teams with upcoming events for this league.</p>
                        <a href="{{ route('leagues.index') }}" class="mt-6 inline-flex rounded-xl bg-[#F97316] px-6 py-3 text-sm font-extrabold uppercase tracking-[0.14em] text-black hover:brightness-95">Browse Other Leagues</a>
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-layouts.app>
