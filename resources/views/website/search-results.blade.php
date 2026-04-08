<x-layouts.app>
    @section('title', __('Search Results'))

    <section class="bg-[#ffffff] pb-20" style="padding-top: calc(var(--site-nav-offset, 72px) + 50px);">
        <div class="container mx-auto px-4 lg:px-6">
            <section class="mb-8 rounded-3xl border border-[#d5d7dd] bg-[#f8faff] p-5 shadow-[0_12px_28px_rgba(25,28,30,0.08)] md:p-7">
                <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('Global Search') }}</p>
                        <h1 class="mt-2 font-['Plus_Jakarta_Sans'] text-3xl font-black italic text-[#191c1e] md:text-4xl">
                            {{ __('Search Results') }}
                        </h1>
                        <p class="mt-2 text-sm text-[#44474d]">
                            @if(strlen($query) >= 2)
                                {{ __('Showing results for') }}
                                <span class="font-bold text-[#191c1e]">"{{ $query }}"</span>
                            @else
                                {{ __('Type at least 2 characters to start searching events and matches.') }}
                            @endif
                        </p>
                    </div>

                    <form action="{{ route('search.global') }}" method="GET" class="w-full md:max-w-xl">
                        <div class="grid gap-2 md:grid-cols-[1fr_180px_auto]">
                            <input
                                type="text"
                                name="q"
                                value="{{ $query }}"
                                placeholder="{{ __('Team / Event / Match') }}"
                                class="w-full rounded-xl border border-[#d5d7dd] bg-white px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8]"
                            >
                            <input
                                type="text"
                                name="date"
                                value="{{ $date }}"
                                placeholder="{{ __('Any Date') }}"
                                class="w-full rounded-xl border border-[#d5d7dd] bg-white px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8]"
                            >
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-6 py-3 text-sm font-extrabold uppercase tracking-[0.12em] text-black transition hover:brightness-95"
                            >
                                {{ __('Search') }}
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-5 grid gap-3 sm:grid-cols-1 lg:w-[180px]">
                    <div class="rounded-2xl border border-[#d5d7dd] bg-white px-4 py-3 text-center">
                        <div class="text-xs font-bold uppercase tracking-[0.12em] text-[#6a6f77]">{{ __('Events / Matches') }}</div>
                        <div class="mt-1 text-2xl font-black text-[#191c1e]">{{ $events->count() }}</div>
                    </div>
                </div>
            </section>

            @if(strlen($query) < 2)
                <section class="rounded-3xl border border-dashed border-[#d5d7dd] bg-white p-10 text-center">
                    <h2 class="font-['Plus_Jakarta_Sans'] text-2xl font-black italic text-[#191c1e]">{{ __('Start Your Search') }}</h2>
                    <p class="mx-auto mt-2 max-w-2xl text-[#44474d]">{{ __('Use the search box above to find events and matches.') }}</p>
                </section>
            @elseif($events->isEmpty())
                <section class="rounded-3xl border border-dashed border-[#d5d7dd] bg-white p-10 text-center">
                    <h2 class="font-['Plus_Jakarta_Sans'] text-2xl font-black italic text-[#191c1e]">{{ __('No Results Found') }}</h2>
                    <p class="mx-auto mt-2 max-w-2xl text-[#44474d]">{{ __('Try another keyword, or remove date filtering to get more matches.') }}</p>
                </section>
            @else
                @if($events->isNotEmpty())
                    <section class="mb-8">
                        <div class="mb-4 flex items-center justify-between text-sm text-[#44474d]">
                            <span>{{ $events->count() }} {{ __('events') }}</span>
                            <span class="font-bold text-[#1D4ED8]">{{ __('Nearest first') }}</span>
                        </div>

                        <div class="space-y-4">
                            @foreach($events as $event)
                                <article class="rounded-2xl border border-[#d5d7dd] bg-white p-4 shadow-[0_8px_20px_rgba(25,28,30,0.06)] transition hover:border-[#1D4ED8] hover:shadow-[0_14px_30px_rgba(25,28,30,0.1)]">
                                    <div class="flex flex-col gap-4 md:flex-row md:items-center">
                                        <div class="flex min-w-[100px] flex-col items-center justify-center rounded-xl bg-[#eef1f4] px-3 py-3 text-center">
                                            <span class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#6a6f77]">{{ $event['kickoff_year'] ?? '--' }}</span>
                                            <span class="mt-1 font-['Plus_Jakarta_Sans'] text-lg font-black text-[#191c1e]">{{ $event['kickoff_day'] ?? __('TBA') }}</span>
                                            <span class="mt-1 rounded bg-white px-2 py-0.5 text-xs font-bold text-[#44474d]">{{ $event['kickoff_time'] ?? '--:--' }}</span>
                                        </div>

                                        <div class="flex-1">
                                            <h3 class="flex flex-wrap items-center gap-2 font-['Plus_Jakarta_Sans'] text-xl font-black text-[#191c1e]">
                                                <img src="{{ $event['team1_image'] ?? asset('website-assets/assets/images/logo.png') }}" alt="{{ $event['team1_name'] ?? __('TBD') }}" class="h-7 w-7 rounded-full border border-[#d5d7dd] object-cover" />
                                                <span>{{ $event['team1_name'] ?? __('TBD') }}</span>
                                                <span class="text-sm font-extrabold uppercase tracking-[0.18em] text-[#6a6f77]">vs</span>
                                                <img src="{{ $event['team2_image'] ?? asset('website-assets/assets/images/logo.png') }}" alt="{{ $event['team2_name'] ?? __('TBD') }}" class="h-7 w-7 rounded-full border border-[#d5d7dd] object-cover" />
                                                <span>{{ $event['team2_name'] ?? __('TBD') }}</span>
                                            </h3>
                                            <p class="mt-1 text-sm text-[#44474d]">{{ $event['stadium_name'] ?? __('Stadium TBA') }}</p>
                                            <span class="mt-2 inline-flex rounded-full border border-[#d5d7dd] px-3 py-1 text-xs font-bold uppercase tracking-[0.12em] text-[#44474d]">{{ $event['league_name'] ?? __('League') }}</span>
                                        </div>

                                        <div class="flex items-center md:justify-end">
                                            <a href="{{ $event['url'] }}" class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-6 py-3 text-sm font-extrabold uppercase tracking-[0.12em] text-black transition hover:brightness-95">
                                                {{ __('Tickets') }}
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endif
        </div>
    </section>
</x-layouts.app>
