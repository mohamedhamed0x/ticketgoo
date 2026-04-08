<x-layouts.app>
    <div class="bg-[#ffffff] pb-16 pt-24 text-[#191c1e]">
        <section class="px-6 md:px-10">
            <div class="mx-auto max-w-7xl overflow-hidden rounded-3xl bg-gradient-to-br from-[#1E3A8A] to-[#1D4ED8] px-7 py-10 text-white shadow-[0_24px_60px_rgba(25,28,30,0.22)] md:px-12">
                <div class="max-w-3xl space-y-4">
                    <span class="inline-flex rounded-full bg-[#F97316] px-4 py-1 text-xs font-black uppercase tracking-[0.2em] text-black">{{ __('Team Directory') }}</span>
                    <h1 class="font-['Plus_Jakarta_Sans'] text-4xl font-black italic tracking-tight md:text-6xl">{{ __('Teams') }}</h1>
                    <p class="text-base text-white/85 md:text-lg">{{ __('Browse all teams and narrow results by league.') }}</p>
                </div>
            </div>
        </section>

        <section class="mt-8 px-6 md:px-10">
            <div class="mx-auto max-w-7xl">
                <form method="GET" action="{{ route('teams.index') }}" class="mb-8 rounded-2xl border border-[#d5d7dd] bg-white p-4 shadow-[0_10px_24px_rgba(25,28,30,0.06)] sm:flex sm:items-end sm:gap-3">
                    <div class="flex-1">
                        <label for="league" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('League Filter') }}</label>
                        <select id="league" name="league" class="w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]">
                            <option value="">{{ __('All Leagues') }}</option>
                            @foreach($leagues as $league)
                                @php
                                    $leagueName = method_exists($league, 'getTranslation')
                                        ? ($league->getTranslation('name', app()->getLocale(), false) ?: $league->getTranslation('name', 'en', false))
                                        : (data_get($league, 'name.' . app()->getLocale()) ?? data_get($league, 'name.en') ?? $league->name);
                                @endphp
                                <option value="{{ $league->id }}" @selected((string) request('league') === (string) $league->id)>
                                    {{ $leagueName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-3 flex gap-2 sm:mt-0">
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-5 py-3 text-xs font-extrabold uppercase tracking-[0.14em] text-black transition hover:brightness-95">
                            {{ __('Filter') }}
                        </button>
                        <a href="{{ route('teams.index') }}" class="inline-flex items-center justify-center rounded-xl border border-[#d5d7dd] px-5 py-3 text-xs font-bold uppercase tracking-[0.12em] text-[#191c1e] transition hover:border-[#191c1e]">
                            {{ __('Reset') }}
                        </a>
                    </div>
                </form>

                @if($teams->count() > 0)
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach($teams as $team)
                            @php
                                $teamName = method_exists($team, 'getTranslation')
                                    ? ($team->getTranslation('name', app()->getLocale(), false) ?: $team->getTranslation('name', 'en', false))
                                    : (data_get($team, 'name.' . app()->getLocale()) ?? data_get($team, 'name.en') ?? $team->name);
                                $teamImage = $team->image ? url($team->image) : asset('website-assets/assets/images/banner.png');
                            @endphp

                            <a href="{{ route('football.matches', ['team' => $team->id, 'league' => request('league')]) }}" class="group relative block aspect-square overflow-hidden rounded-2xl border border-[#d5d7dd] bg-white p-4 shadow-[0_12px_28px_rgba(25,28,30,0.09)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_36px_rgba(25,28,30,0.16)]">
                                <div class="h-[76%] overflow-hidden rounded-xl border border-[#d5d7dd] bg-[#eef1f4]">
                                    <img src="{{ $teamImage }}" alt="{{ $teamName }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                </div>

                                <div class="flex h-[24%] items-center justify-center text-center">
                                    <div>
                                        <h3 class="line-clamp-1 font-['Plus_Jakarta_Sans'] text-lg font-black uppercase tracking-[0.1em] text-[#191c1e]">{{ $teamName }}</h3>
                                        <p class="mt-1 text-[11px] font-bold uppercase tracking-[0.12em] text-[#4f5e80]">{{ __('View Events') }}</p>
                                    </div>
                                </div>

                                <span class="pointer-events-none absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 bg-[#1D4ED8] transition-transform duration-500 group-hover:scale-x-100"></span>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $teams->links() }}
                    </div>
                @else
                    <div class="rounded-2xl border border-[#d5d7dd] bg-white px-6 py-14 text-center shadow-[0_10px_24px_rgba(25,28,30,0.08)]">
                        <h2 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic text-[#191c1e]">{{ __('No Teams Found') }}</h2>
                        <p class="mt-3 text-[#44474d]">{{ __('Try another league filter or check back after new teams are added.') }}</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-layouts.app>
