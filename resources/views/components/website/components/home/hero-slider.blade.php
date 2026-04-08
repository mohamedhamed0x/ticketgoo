@props([
    'anticipatedEvent' => null,
    'hotEvents' => collect(),
    'useStadiumBackground' => false,
])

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
            return __('Featured Event');
        }

        if (method_exists($league, 'getTranslation')) {
            return $league->getTranslation('name', app()->getLocale(), false)
                ?: $league->getTranslation('name', 'en', false)
                ?: __('Featured Event');
        }

        return (string) (data_get($league, 'name.' . app()->getLocale()) ?? data_get($league, 'name.en') ?? $league->name ?? __('Featured Event'));
    };

    $heroEvents = collect($hotEvents)
        ->filter(fn ($event) => (bool) data_get($event, 'is_hot', false))
        ->values();

    $heroBackgroundEvent = $heroEvents->first() ?: $anticipatedEvent;
    $dynamicHeroBackgroundImage = optional(optional($heroBackgroundEvent)->stadium)->image
        ? url($heroBackgroundEvent->stadium->image)
        : (optional(optional($heroBackgroundEvent)->league)->image ? url($heroBackgroundEvent->league->image) : asset('website-assets/assets/images/header-img.png'));

    $heroBackgroundImage = $useStadiumBackground
        ? asset('website-assets/assets/images/stadium.webp')
        : $dynamicHeroBackgroundImage;

    $heroPrimaryHref = $heroBackgroundEvent && Route::has('ticket.selection')
        ? route('ticket.selection', $heroBackgroundEvent)
        : $eventsHref;
@endphp

<section class="relative overflow-hidden border-b border-[#d5d7dd]">
    <div class="relative min-h-[88vh] md:min-h-[92vh]">
        <img src="{{ $heroBackgroundImage }}" alt="{{ __('Hero Background') }}" @class([
            'absolute inset-0 h-full w-full object-cover',
            'brightness-110 contrast-110 saturate-125' => $useStadiumBackground,
        ]) />
        @unless($useStadiumBackground)
            <img src="{{ asset('website-assets/assets/images/stadium.png') }}" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-15 mix-blend-soft-light" />
        @endunless
        @if($useStadiumBackground)
            <div class="absolute inset-0 bg-gradient-to-r from-[#020617]/78 via-[#020617]/52 to-[#020617]/28"></div>
            <div class="absolute inset-0 bg-black/10"></div>
        @else
            <div class="absolute inset-0 bg-gradient-to-r from-[#0a1020]/88 via-[#0e1628]/68 to-[#111827]/44"></div>
        @endif

        <div class="relative z-10 mx-auto grid min-h-[88vh] w-full max-w-7xl items-center gap-10 px-6 pb-16 pt-[calc(var(--site-nav-offset)+1.5rem)] md:min-h-[92vh] md:px-10 lg:grid-cols-[minmax(0,1fr)_390px]">
            <div @class([
                'max-w-2xl text-white',
                'rounded-3xl border border-white/20 bg-black/25 px-5 py-6 shadow-[0_20px_60px_rgba(0,0,0,0.38)] backdrop-blur-sm md:px-7 md:py-8' => $useStadiumBackground,
            ])>
                <p class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-white/90">{{ __('Kuwait\'s Premier Destination For') }}</p>
                <h1 class="font-['Plus_Jakarta_Sans'] text-4xl font-black italic leading-tight text-white md:text-6xl">{{ __('All Football Tickets') }}</h1>
                <p class="mt-5 max-w-xl text-base text-white/95 md:text-xl">{{ __('Find the biggest fixtures, compare ticket categories, and book your seat instantly.') }}</p>
                <p class="mt-3 max-w-2xl text-sm text-white/90 md:text-base">{{ __('TicketGoo gives you live access to top football events, clear pricing from trusted sources, and a fast booking flow designed for match-day fans.') }}</p>
                <p class="mt-2 max-w-2xl text-sm text-white/90 md:text-base">{{ __('Browse leagues, discover teams, and secure your place in minutes with a smooth and secure checkout experience.') }}</p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ $heroPrimaryHref }}" class="inline-flex items-center justify-center rounded-xl bg-[#1D4ED8] px-6 py-3 text-sm font-extrabold uppercase tracking-[0.12em] text-white transition hover:brightness-110">
                        {{ __('Book Hot Event') }}
                    </a>
                    <a href="{{ $eventsHref }}" class="inline-flex items-center justify-center rounded-xl border border-white/35 px-6 py-3 text-sm font-extrabold uppercase tracking-[0.12em] text-white transition hover:bg-white/15">
                        {{ __('View Events') }}
                    </a>
                </div>
            </div>

            <div class="relative w-full max-w-[390px] justify-self-end">
                @if($heroEvents->count() > 1)
                    <button type="button" class="hero-side-prev absolute -left-6 top-1/2 z-20 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/45 bg-black/45 text-white backdrop-blur transition hover:bg-black/65" aria-label="{{ __('Previous hot event') }}">
                        <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                    </button>
                    <button type="button" class="hero-side-next absolute -right-6 top-1/2 z-20 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/45 bg-black/45 text-white backdrop-blur transition hover:bg-black/65" aria-label="{{ __('Next hot event') }}">
                        <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                    </button>
                @endif

                <div class="group relative min-h-[350px] overflow-hidden rounded-2xl border border-[#d5d7dd] bg-white/95 p-5 shadow-[0_16px_40px_rgba(0,0,0,0.3)] backdrop-blur-sm">
                    @forelse($heroEvents as $index => $heroEvent)
                        @php
                            $heroTeam1 = $teamName(optional($heroEvent)->team1);
                            $heroTeam2 = $teamName(optional($heroEvent)->team2);
                            $heroLeague = $leagueName(optional($heroEvent)->league);
                            $heroDate = (!empty(optional($heroEvent)->full_date) && strtotime($heroEvent->full_date))
                                ? \Carbon\Carbon::parse($heroEvent->full_date)->format('d M Y')
                                : __('Date TBA');
                            $heroTime = (!empty(optional($heroEvent)->full_date) && strtotime($heroEvent->full_date))
                                ? \Carbon\Carbon::parse($heroEvent->full_date)->format('h:i A')
                                : __('Time TBA');
                            $heroPrice = $heroEvent->starting_price;
                            $heroCurrency = currency_symbol(optional($heroEvent)->ticket_currency_code ?? optional($heroEvent)->currency_code ?? 'USD');
                            $heroCtaHref = Route::has('ticket.selection') ? route('ticket.selection', $heroEvent) : $eventsHref;
                            $team1Logo = optional(optional($heroEvent)->team1)->image ? url($heroEvent->team1->image) : asset('website-assets/assets/images/logo.png');
                            $team2Logo = optional(optional($heroEvent)->team2)->image ? url($heroEvent->team2->image) : asset('website-assets/assets/images/logo.png');
                        @endphp

                        <article class="hero-side-card {{ $index === 0 ? '' : 'hidden' }}" data-hero-card>
                            <div class="mx-auto inline-flex h-9 min-w-[148px] items-center justify-center gap-1.5 rounded-lg border border-[#ea580c] bg-[#F97316] px-4 text-[11px] font-black uppercase tracking-[0.12em] text-black shadow-[0_10px_22px_rgba(249,115,22,0.34)]">
                                <span class="material-symbols-outlined text-[17px] leading-none">local_fire_department</span>
                                <span>{{ __('Hot Event') }}</span>
                            </div>

                            <div class="mt-3 rounded-full bg-[#eff6ff] px-3 py-1 text-center text-[10px] font-black uppercase tracking-[0.14em] text-[#1e3a8a]">{{ $heroLeague }}</div>

                            <div class="mt-4 grid grid-cols-[1fr_auto_1fr] items-center gap-3">
                                <div class="flex justify-center">
                                    <img src="{{ $team1Logo }}" alt="{{ $heroTeam1 }}" class="h-16 w-16 rounded-full border border-[#d5d7dd] bg-white object-contain p-1.5" />
                                </div>

                                <span class="text-xl font-black uppercase tracking-[0.16em] text-[#1D4ED8]">VS</span>

                                <div class="flex justify-center">
                                    <img src="{{ $team2Logo }}" alt="{{ $heroTeam2 }}" class="h-16 w-16 rounded-full border border-[#d5d7dd] bg-white object-contain p-1.5" />
                                </div>
                            </div>

                            <p class="mt-3 h-10 px-2 text-center text-[13px] font-black uppercase leading-5 tracking-[0.06em] text-[#191c1e] line-clamp-2">
                                {{ $heroTeam1 }} <span class="mx-1 text-[#1D4ED8]">VS</span> {{ $heroTeam2 }}
                            </p>

                            <div class="mt-3 flex items-center justify-center gap-2">
                                <span class="rounded-full border border-[#93c5fd] bg-[#dbeafe] px-3 py-1.5 text-[11px] font-black tracking-[0.1em] text-[#1e3a8a]">{{ $heroDate }}</span>
                                <span class="rounded-full border border-[#93c5fd] bg-[#eff6ff] px-3 py-1.5 text-[11px] font-black tracking-[0.1em] text-[#1e3a8a]">{{ $heroTime }}</span>
                            </div>

                            <a href="{{ $heroCtaHref }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-[#F97316] px-3 py-2.5 text-xs font-extrabold uppercase tracking-[0.12em] text-black transition hover:brightness-95">
                                {{ __('Starting From') }} {{ $heroPrice ? $heroCurrency . number_format((float) $heroPrice, 0) : __('TBA') }}
                            </a>
                        </article>
                    @empty
                        <article class="hero-side-card text-center">
                            <div class="mx-auto inline-flex h-9 min-w-[148px] items-center justify-center gap-1.5 rounded-lg border border-[#ea580c] bg-[#F97316] px-4 text-[11px] font-black uppercase tracking-[0.12em] text-black shadow-[0_10px_22px_rgba(249,115,22,0.34)]">
                                <span class="material-symbols-outlined text-[17px] leading-none">local_fire_department</span>
                                <span>{{ __('Hot Event') }}</span>
                            </div>
                            <p class="mt-4 text-sm font-semibold text-[#191c1e]">{{ __('No hot events available right now.') }}</p>
                            <p class="mt-2 text-xs text-[#4b5563]">{{ __('Mark events as hot from dashboard to show them here.') }}</p>
                            <a href="{{ $eventsHref }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-[#F97316] px-3 py-2.5 text-xs font-extrabold uppercase tracking-[0.12em] text-black transition hover:brightness-95">
                                {{ __('Browse Events') }}
                            </a>
                        </article>
                    @endforelse

                    <span class="pointer-events-none absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 bg-[#1D4ED8] transition-transform duration-500 group-hover:scale-x-100"></span>
                </div>

                @if($heroEvents->count() > 1)
                    <div class="mt-3 flex items-center justify-center gap-2">
                        @foreach($heroEvents as $index => $unused)
                            <button type="button" class="hero-side-dot h-2.5 w-8 rounded-full bg-white/35 transition-all duration-300" data-hero-dot-index="{{ $index }}" aria-label="{{ __('Hot event') }} {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
