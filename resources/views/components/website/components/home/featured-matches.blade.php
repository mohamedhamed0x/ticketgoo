@props(['events' => collect()])

@php
    $eventsHref = Route::has('football.matches') ? route('football.matches') : (Route::has('matches.index') ? route('matches.index') : '#');

    $teamName = function ($team): string {
        if (!$team) {
            return __('TBD');
        }

        if (method_exists($team, 'getTranslation')) {
            return $team->getTranslation('name', app()->getLocale(), false)
                ?: $team->getTranslation('name', 'en', false)
                ?: __('TBD');
        }

        return (string) (data_get($team, 'name.' . app()->getLocale()) ?? data_get($team, 'name.en') ?? $team->name ?? __('TBD'));
    };

    $leagueName = function ($league): string {
        if (!$league) {
            return __('League TBA');
        }

        if (method_exists($league, 'getTranslation')) {
            return $league->getTranslation('name', app()->getLocale(), false)
                ?: $league->getTranslation('name', 'en', false)
                ?: __('League TBA');
        }

        return (string) (data_get($league, 'name.' . app()->getLocale()) ?? data_get($league, 'name.en') ?? $league->name ?? __('League TBA'));
    };
@endphp

<section class="bg-[#eef1f4] py-16">
    <div class="mx-auto w-full max-w-7xl px-6 md:px-10">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <h2 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic tracking-tight text-[#191c1e] md:text-4xl">{{ __('Event Highlights') }}</h2>
                <p class="mt-2 text-sm text-[#44474d]">{{ __('Hot, popular, most bought, and almost sold out matches in one section.') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ $eventsHref }}" class="inline-flex items-center justify-center rounded-xl border border-[#d5d7dd] bg-white px-4 py-2 text-xs font-extrabold uppercase tracking-[0.12em] text-[#191c1e] transition hover:border-[#191c1e]">
                    {{ __('View More') }}
                </a>
                <button type="button" class="home-featured-prev inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#c5c6cd] bg-white text-[#191c1e] transition-all duration-300 hover:bg-[var(--color-accent-secondary)] hover:text-white">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <button type="button" class="home-featured-next inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#c5c6cd] bg-white text-[#191c1e] transition-all duration-300 hover:bg-[var(--color-accent-secondary)] hover:text-white">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>
        </div>

        <div class="swiper home-featured-swiper">
            <div class="swiper-wrapper">
                @foreach($events as $event)
                    @php
                        $team1Name = $teamName(optional($event)->team1);
                        $team2Name = $teamName(optional($event)->team2);
                        $leagueDisplayName = $leagueName(optional($event)->league);
                        $kickoffDate = (!empty(optional($event)->full_date) && strtotime($event->full_date))
                            ? \Carbon\Carbon::parse($event->full_date)->format('d M Y')
                            : __('Date TBA');
                        $kickoffTime = (!empty(optional($event)->full_date) && strtotime($event->full_date))
                            ? \Carbon\Carbon::parse($event->full_date)->format('h:i A')
                            : __('Time TBA');
                        $lowestPrice = $event->starting_price ?? optional($event->tickets)->min('final_price');
                        $currency = currency_symbol($event->ticket_currency_code ?? optional($event)->currency_code ?? 'USD');
                        $priceLabel = $lowestPrice ? ($currency . ' ' . number_format((float) $lowestPrice, 0)) : __('TBA');
                        $ticketCount = optional($event->tickets)->count() ?? 0;
                        $minAvailable = optional($event->tickets)
                            ->map(fn ($ticket) => $ticket->available_tickets)
                            ->filter(fn ($value) => $value !== null)
                            ->min();
                        $isNearSoldOut = $minAvailable !== null && $minAvailable <= 10;
                        $isMostBought = (int) ($event->paid_orders_count ?? 0) >= 5;
                        $isHotEvent = (bool) ($event->is_hot ?? false);
                        $isPopularEvent = (bool) ($event->is_popular ?? false);

                        if ($isHotEvent) {
                            $badgeType = 'hot';
                            $badge = __('Hot');
                        } elseif ($isPopularEvent) {
                            $badgeType = 'popular';
                            $badge = __('Popular');
                        } elseif ($isMostBought) {
                            $badgeType = 'demand';
                            $badge = __('Most Bought');
                        } elseif ($ticketCount <= 0) {
                            $badgeType = 'sold';
                            $badge = __('Sold Out');
                        } elseif ($isNearSoldOut) {
                            $badgeType = 'low';
                            $badge = __('Almost Sold Out');
                        } else {
                            $badgeType = 'available';
                            $badge = __('Available');
                        }

                        $eventLink = Route::has('ticket.selection') ? route('ticket.selection', $event) : $eventsHref;
                    @endphp

                    <div class="swiper-slide pb-2">
                        <x-website.components.home.cards.event-card
                            :image="optional(optional($event)->league)->image ? url($event->league->image) : asset('website-assets/assets/images/banner.png')"
                            :title="$team1Name . ' vs ' . $team2Name"
                            :meta="$kickoffDate . ' - ' . $kickoffTime"
                            :date-label="$kickoffDate"
                            :time-label="$kickoffTime"
                            :league-name="$leagueDisplayName"
                            :location="optional(optional($event)->stadium)->name ?? __('Stadium TBA')"
                            :team1-image="optional(optional($event)->team1)->image ? url($event->team1->image) : asset('website-assets/assets/images/logo.png')"
                            :team2-image="optional(optional($event)->team2)->image ? url($event->team2->image) : asset('website-assets/assets/images/logo.png')"
                            :team1-name="$team1Name"
                            :team2-name="$team2Name"
                            :home-code="strtoupper(\Illuminate\Support\Str::substr($team1Name, 0, 3))"
                            :away-code="strtoupper(\Illuminate\Support\Str::substr($team2Name, 0, 3))"
                            :badge="$badge"
                            :badge-type="$badgeType"
                            :price="$priceLabel"
                            :cta="__('View Tickets')"
                            :href="$eventLink"
                        />
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
