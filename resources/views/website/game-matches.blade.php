<x-layouts.app>
    @php
        $matchesTitle = $selectedGameType?->name ? $selectedGameType->name . ' Matches' : 'Matches';
        $matchesDescription = $selectedGameType?->name
            ? 'Discover and book tickets for the most exciting ' . $selectedGameType->name . ' matches.'
            : 'Discover and book tickets for the most exciting upcoming matches.';
    @endphp

    <div class="bg-[#ffffff] pb-16 pt-24 text-[#191c1e]">
        <section class="px-6 md:px-10">
            <div class="mx-auto max-w-7xl overflow-hidden rounded-3xl bg-gradient-to-br from-[#1E3A8A] to-[#1D4ED8] px-7 py-10 text-white shadow-[0_24px_60px_rgba(25,28,30,0.22)] md:px-12">
                <div class="max-w-3xl space-y-4">
                    <span class="inline-flex rounded-full bg-[#F97316] px-4 py-1 text-xs font-black uppercase tracking-[0.2em] text-black">Ticket Discovery</span>
                    <h1 class="font-['Plus_Jakarta_Sans'] text-4xl font-black italic tracking-tight md:text-6xl">{{ $matchesTitle }}</h1>
                    <p class="text-base text-white/85 md:text-lg">{{ $matchesDescription }}</p>
                </div>
            </div>
        </section>

        <section class="mt-8 px-6 md:px-10">
            <div class="mx-auto max-w-7xl">
                <div class="scrollbar-hide mb-8 flex gap-2 overflow-x-auto pb-2">
                    <a href="{{ route('matches.index') }}" class="inline-flex rounded-full px-4 py-2 text-xs font-extrabold uppercase tracking-[0.14em] transition-all duration-300 {{ request()->missing('game') ? 'bg-[#F97316] text-black' : 'bg-white text-[#44474d] border border-[#c5c6cd]' }}">All</a>
                    @foreach($gameTypes as $gameType)
                        <a href="{{ route('matches.index', ['game' => $gameType->name]) }}" class="inline-flex rounded-full px-4 py-2 text-xs font-extrabold uppercase tracking-[0.14em] transition-all duration-300 {{ ($selectedGameType?->id === $gameType->id) ? 'bg-[#1E3A8A] text-white' : 'bg-white text-[#44474d] border border-[#c5c6cd] hover:bg-[#eef1f4]' }}">{{ $gameType->name }}</a>
                    @endforeach
                </div>

                @if($events->count() > 0)
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach($events as $event)
                            @php
                                $team1Name = data_get($event, 'team1.name.' . app()->getLocale())
                                    ?? data_get($event, 'team1.name.en')
                                    ?? $event->team1?->name
                                    ?? 'TBD';

                                $team2Name = data_get($event, 'team2.name.' . app()->getLocale())
                                    ?? data_get($event, 'team2.name.en')
                                    ?? $event->team2?->name
                                    ?? 'TBD';

                                $homeCode = strtoupper(\Illuminate\Support\Str::substr(trim($team1Name), 0, 3));
                                $awayCode = strtoupper(\Illuminate\Support\Str::substr(trim($team2Name), 0, 3));

                                $meta = $event->full_date
                                    ? \Illuminate\Support\Carbon::parse($event->full_date)->format('d M, H:i')
                                    : 'TBA';

                                $availableTickets = $event->tickets->count();
                                $badgeType = $availableTickets <= 0 ? 'sold' : ($availableTickets <= 2 ? 'low' : 'available');
                                $badge = $availableTickets <= 0 ? 'Sold Out' : ($availableTickets <= 2 ? 'Low Stock' : 'Available');

                                $priceValue = $event->starting_price ?? $event->tickets->min('final_price');
                                $currency = $event->tickets->first()?->currency_code ?? '$';
                                $price = $priceValue ? $currency . ' ' . number_format((float) $priceValue, 0) : 'TBA';
                            @endphp

                            <x-website.components.home.cards.event-card
                                :image="optional($event->league)->image ? url($event->league->image) : asset('website-assets/assets/images/banner.png')"
                                :title="$team1Name . ' vs ' . $team2Name"
                                :meta="$meta"
                                :location="$event->stadium?->name ?? 'Stadium TBA'"
                                :home-code="$homeCode"
                                :away-code="$awayCode"
                                :badge="$badge"
                                :badge-type="$badgeType"
                                :price="$price"
                                cta="Book Tickets"
                                :href="route('ticket.selection', ['event' => $event->id])"
                            />
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $events->links() }}
                    </div>
                @else
                    <div class="rounded-2xl border border-[#c5c6cd] bg-white px-6 py-16 text-center shadow-[0_14px_30px_rgba(25,28,30,0.08)]">
                        <h2 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic text-[#191c1e]">No Matches Found</h2>
                        <p class="mt-3 text-[#44474d]">Try switching the game type filter to explore other competitions.</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-layouts.app>
