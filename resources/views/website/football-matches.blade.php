<x-layouts.app>
    @php
        $activeDateFilter = $dateFilter ?? 'all';
        $hasFilters = request()->hasAny(['league', 'team', 'opponent_team', 'category', 'date_filter', 'date', 'month', 'start_date', 'end_date']);
    @endphp

    <section class="relative overflow-hidden border-b border-[#d5d7dd] bg-[#eef1f4] pt-28 pb-12">
        <div class="pointer-events-none absolute -top-20 left-1/3 h-80 w-80 rounded-full bg-[#F97316]/20 blur-[100px]"></div>
        <div class="pointer-events-none absolute -bottom-24 right-10 h-64 w-64 rounded-full bg-[#1E3A8A]/10 blur-[100px]"></div>

        <div class="container mx-auto px-4 lg:px-6 relative z-10">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl">
                    <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#cfd3da] bg-white px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-[#191c1e]">
                        {{ __('Football') }}
                    </p>
                    <h1 class="font-['Plus_Jakarta_Sans'] text-4xl font-black italic leading-tight text-[#191c1e] md:text-6xl">
                        {{ __('Pick Your Match Day') }}
                    </h1>
                    <p class="mt-4 text-base text-[#44474d] md:text-lg">
                        {{ __('Filter by league, team, or date and book official tickets before they sell out.') }}
                    </p>
                </div>

                <div class="grid w-full gap-3 sm:grid-cols-3 lg:w-auto">
                    <div class="rounded-2xl border border-[#d5d7dd] bg-white px-4 py-3 text-center shadow-[0_8px_18px_rgba(25,28,30,0.06)]">
                        <div class="text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('Matches') }}</div>
                        <div class="mt-1 text-2xl font-black text-[#191c1e]">{{ $events->total() }}</div>
                    </div>
                    <div class="rounded-2xl border border-[#d5d7dd] bg-white px-4 py-3 text-center shadow-[0_8px_18px_rgba(25,28,30,0.06)]">
                        <div class="text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('Leagues') }}</div>
                        <div class="mt-1 text-2xl font-black text-[#191c1e]">{{ $leagues->count() }}</div>
                    </div>
                    <div class="rounded-2xl border border-[#d5d7dd] bg-white px-4 py-3 text-center shadow-[0_8px_18px_rgba(25,28,30,0.06)]">
                        <div class="text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('Teams') }}</div>
                        <div class="mt-1 text-2xl font-black text-[#191c1e]">{{ $teams->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="bg-[#ffffff] py-10 md:py-14">
        <div class="container mx-auto px-4 lg:px-6">
            <form method="GET" action="{{ route('football.matches') }}" class="mb-10 rounded-3xl border border-[#d5d7dd] bg-white p-5 md:p-7 shadow-[0_12px_28px_rgba(25,28,30,0.07)]">
                <div class="grid gap-4 lg:grid-cols-12">
                    <div class="lg:col-span-2">
                        <label for="league" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('League') }}</label>
                        <select id="league" name="league" class="fm-compact-select w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]">
                            <option value="">{{ __('All Leagues') }}</option>
                            @foreach($leagues as $league)
                                <option value="{{ $league->id }}" @selected((string) request('league') === (string) $league->id)>
                                    {{ $league->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="team" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('Team') }}</label>
                        <select id="team" name="team" class="fm-compact-select w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]">
                            <option value="">{{ __('All Teams') }}</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" @selected((string) request('team') === (string) $team->id)>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="opponent_team" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('Opponent Team') }}</label>
                        <select
                            id="opponent_team"
                            name="opponent_team"
                            class="fm-compact-select w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]"
                            data-opponents-map='@json($opponentOptionsByTeam ?? [])'
                            data-selected-value="{{ (string) request('opponent_team') }}"
                            @disabled(!request('team'))
                        >
                            @if(!request('team'))
                                <option value="">{{ __('Select team first') }}</option>
                            @else
                                <option value="">{{ __('Any Opponent') }}</option>
                                @foreach(($opponentTeams ?? collect()) as $team)
                                    <option value="{{ $team->id }}" @selected((string) request('opponent_team') === (string) $team->id)>
                                        {{ $team->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="category" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('Category') }}</label>
                        <select id="category" name="category" class="fm-compact-select w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]">
                            <option value="">{{ __('All Categories') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category['value'] }}" @selected((string) request('category') === (string) $category['value'])>
                                    {{ $category['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="date_filter" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('Date Filter') }}</label>
                        <select id="date_filter" name="date_filter" class="fm-compact-select w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]">
                            <option value="all" @selected($activeDateFilter === 'all')>{{ __('All') }}</option>
                            <option value="day" @selected($activeDateFilter === 'day')>{{ __('Specific Day') }}</option>
                            <option value="month" @selected($activeDateFilter === 'month')>{{ __('Month') }}</option>
                            <option value="range" @selected($activeDateFilter === 'range')>{{ __('Date Range') }}</option>
                        </select>
                    </div>

                    <div id="single-day-wrap" class="lg:col-span-2 {{ $activeDateFilter === 'day' ? '' : 'hidden' }}">
                        <label for="date" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('Date') }}</label>
                        <input id="date" name="date" type="date" value="{{ $selectedDate }}" class="w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]">
                    </div>

                    <div id="month-wrap" class="lg:col-span-2 {{ $activeDateFilter === 'month' ? '' : 'hidden' }}">
                        <label for="month" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('Month') }}</label>
                        <input id="month" name="month" type="month" value="{{ $selectedMonth }}" class="w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]">
                    </div>

                    <div id="range-start-wrap" class="lg:col-span-2 {{ $activeDateFilter === 'range' ? '' : 'hidden' }}">
                        <label for="start_date" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('Start Date') }}</label>
                        <input id="start_date" name="start_date" type="date" value="{{ $startDate }}" class="w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]">
                    </div>

                    <div id="range-end-wrap" class="lg:col-span-2 {{ $activeDateFilter === 'range' ? '' : 'hidden' }}">
                        <label for="end_date" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-[#6a6f77]">{{ __('End Date') }}</label>
                        <input id="end_date" name="end_date" type="date" value="{{ $endDate }}" class="w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]">
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-6 py-3 text-sm font-extrabold uppercase tracking-[0.14em] text-black transition hover:brightness-95">
                        {{ __('Apply Filters') }}
                    </button>
                    <a href="{{ route('football.matches') }}" class="inline-flex items-center justify-center rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-6 py-3 text-sm font-bold uppercase tracking-[0.12em] text-[#191c1e] transition hover:border-[#191c1e]">
                        {{ __('Reset') }}
                    </a>
                    @if($hasFilters)
                        <span class="text-xs font-medium text-[#6a6f77]">{{ __('Showing filtered results') }}</span>
                    @endif
                </div>
            </form>

            @if($events->count() > 0)
                <div class="mb-4 flex items-center justify-between text-sm text-[#44474d]">
                    <span>{{ $events->total() }} {{ __('events') }}</span>
                    <span class="font-bold text-[#1D4ED8]">{{ __('Nearest first') }}</span>
                </div>

                <div class="space-y-4">
                    @foreach($events as $event)
                        @php
                            $kickoff = ($event->full_date && strtotime($event->full_date)) ? \Carbon\Carbon::parse($event->full_date) : null;
                            $team1Name = ($event->team1 && method_exists($event->team1, 'getTranslation'))
                                ? ($event->team1?->getTranslation('name', app()->getLocale(), false) ?: $event->team1?->getTranslation('name', 'en', false) ?: __('TBD'))
                                : (optional($event->team1)->name ?? __('TBD'));
                            $team2Name = ($event->team2 && method_exists($event->team2, 'getTranslation'))
                                ? ($event->team2?->getTranslation('name', app()->getLocale(), false) ?: $event->team2?->getTranslation('name', 'en', false) ?: __('TBD'))
                                : (optional($event->team2)->name ?? __('TBD'));
                            $leagueName = ($event->league && method_exists($event->league, 'getTranslation'))
                                ? ($event->league?->getTranslation('name', app()->getLocale(), false) ?: $event->league?->getTranslation('name', 'en', false) ?: __('League'))
                                : (optional($event->league)->name ?? __('League'));
                            $startFrom = $event->starting_price;
                            $startCurrency = currency_symbol($event->ticket_currency_code ?? $event->currency_code ?? 'USD');
                        @endphp

                        <article class="match-list-card rounded-2xl border border-[#d5d7dd] bg-white p-4 shadow-[0_8px_20px_rgba(25,28,30,0.06)] transition hover:border-[#1D4ED8] hover:shadow-[0_14px_30px_rgba(25,28,30,0.1)]">
                            <div class="flex flex-col gap-4 md:flex-row md:items-center">
                                <div class="match-list-card__date flex min-w-[100px] flex-col items-center justify-center rounded-xl bg-[#eef1f4] px-3 py-3 text-center">
                                    <span class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#6a6f77]">{{ $kickoff ? $kickoff->format('Y') : '--' }}</span>
                                    <span class="mt-1 font-['Plus_Jakarta_Sans'] text-lg font-black text-[#191c1e]">{{ $kickoff ? strtoupper($kickoff->format('M d')) : __('TBA') }}</span>
                                    <span class="mt-1 rounded bg-white px-2 py-0.5 text-xs font-bold text-[#44474d]">{{ $kickoff ? $kickoff->format('H:i') : '--:--' }}</span>
                                </div>

                                <div class="match-list-card__content flex-1">
                                    <h3 class="match-list-card__title flex flex-wrap items-center gap-3 md:gap-4 font-['Plus_Jakarta_Sans'] text-xl font-black text-[#191c1e]">
                                        <span class="match-list-card__team">
                                            <img src="{{ optional($event->team1)->image ? url(optional($event->team1)->image) : asset('website-assets/assets/images/logo.png') }}" alt="{{ $team1Name }}" loading="lazy" decoding="async" class="match-list-card__team-logo h-7 w-7 rounded-full border border-[#d5d7dd] object-cover" />
                                            <span class="match-list-card__team-name">{{ $team1Name }}</span>
                                        </span>
                                        <span class="match-list-card__vs mx-2 inline-flex h-8 w-8 translate-y-[2px] items-center justify-center rounded-full border border-[#93c5fd] bg-gradient-to-br from-[#dbeafe] to-[#ffedd5] text-[#1d4ed8] shadow-[0_6px_14px_rgba(30,58,138,0.16)]" aria-label="versus">
                                            <span class="text-[11px] font-black uppercase leading-none tracking-[0.1em] text-[#f97316]">VS</span>
                                        </span>
                                        <span class="match-list-card__team">
                                            <img src="{{ optional($event->team2)->image ? url(optional($event->team2)->image) : asset('website-assets/assets/images/logo.png') }}" alt="{{ $team2Name }}" loading="lazy" decoding="async" class="match-list-card__team-logo h-7 w-7 rounded-full border border-[#d5d7dd] object-cover" />
                                            <span class="match-list-card__team-name">{{ $team2Name }}</span>
                                        </span>
                                    </h3>
                                    <p class="mt-1 text-sm text-[#44474d]">{{ optional($event->stadium)->name ?? __('Stadium TBA') }}</p>
                                    <span class="mt-2 inline-flex rounded-full border border-[#d5d7dd] px-3 py-1 text-xs font-bold uppercase tracking-[0.12em] text-[#44474d]">{{ $leagueName }}</span>
                                </div>

                                <div class="match-list-card__actions flex flex-wrap items-center gap-3 md:justify-end">
                                    <span class="inline-flex items-center rounded-full border border-[#93c5fd] bg-[#dbeafe] px-4 py-2 text-sm font-black text-[#1e3a8a]">
                                        <span class="mr-2 text-[11px] uppercase tracking-[0.14em] text-[#1d4ed8]">{{ __('Start From') }}</span>
                                        <span class="text-base leading-none">{{ $startFrom ? $startCurrency . number_format((float) $startFrom, 0) : __('TBA') }}</span>
                                    </span>
                                    <a href="{{ route('ticket.selection', $event) }}" class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-6 py-3 text-sm font-extrabold uppercase tracking-[0.12em] text-black transition hover:brightness-95">
                                        {{ __('Tickets') }}
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-12 border-t border-[#dfe2e7] pt-8">
                    {{ $events->links('pagination::tailwind') }}
                </div>
            @else
                <div class="rounded-3xl border border-dashed border-[#d5d7dd] bg-white px-6 py-14 text-center">
                    <h2 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic text-[#191c1e]">{{ __('No Matches Found') }}</h2>
                    <p class="mx-auto mt-3 max-w-2xl text-[#44474d]">
                        {{ __('Try adjusting your filters to discover more fixtures.') }}
                    </p>
                    <a href="{{ route('football.matches') }}" class="mt-7 inline-flex items-center justify-center rounded-xl bg-[#F97316] px-6 py-3 text-sm font-extrabold uppercase tracking-[0.14em] text-black transition hover:brightness-95">
                        {{ __('See All Matches') }}
                    </a>
                </div>
            @endif
        </div>
    </main>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const dateFilter = document.getElementById('date_filter');
                const teamSelect = document.getElementById('team');
                const opponentSelect = document.getElementById('opponent_team');
                const dayWrap = document.getElementById('single-day-wrap');
                const monthWrap = document.getElementById('month-wrap');
                const rangeStartWrap = document.getElementById('range-start-wrap');
                const rangeEndWrap = document.getElementById('range-end-wrap');
                const dayInput = document.getElementById('date');
                const monthInput = document.getElementById('month');
                const startInput = document.getElementById('start_date');
                const endInput = document.getElementById('end_date');
                const selectedOpponentValue = opponentSelect?.dataset.selectedValue || '';
                const opponentsMap = (() => {
                    if (!opponentSelect) {
                        return {};
                    }

                    try {
                        return JSON.parse(opponentSelect.dataset.opponentsMap || '{}');
                    } catch (error) {
                        return {};
                    }
                })();

                if (!dateFilter) {
                    return;
                }

                const setVisible = function (el, visible) {
                    if (!el) {
                        return;
                    }
                    el.classList.toggle('hidden', !visible);
                };

                const toggleDateInputs = function () {
                    const value = dateFilter.value;

                    setVisible(dayWrap, value === 'day');
                    setVisible(monthWrap, value === 'month');
                    setVisible(rangeStartWrap, value === 'range');
                    setVisible(rangeEndWrap, value === 'range');

                    if (dayInput) dayInput.disabled = value !== 'day';
                    if (monthInput) monthInput.disabled = value !== 'month';
                    if (startInput) startInput.disabled = value !== 'range';
                    if (endInput) endInput.disabled = value !== 'range';
                };

                toggleDateInputs();
                dateFilter.addEventListener('change', toggleDateInputs);

                const refreshOpponentOptions = function () {
                    if (!teamSelect || !opponentSelect) {
                        return;
                    }

                    const selectedTeamId = teamSelect.value;
                    const currentOpponent = opponentSelect.value;
                    const opponentRows = Array.isArray(opponentsMap[selectedTeamId]) ? opponentsMap[selectedTeamId] : [];

                    opponentSelect.innerHTML = '';

                    const placeholderOption = document.createElement('option');
                    placeholderOption.value = '';

                    if (!selectedTeamId) {
                        placeholderOption.textContent = @json(__('Select team first'));
                        opponentSelect.appendChild(placeholderOption);
                        opponentSelect.disabled = true;
                        return;
                    }

                    if (opponentRows.length === 0) {
                        placeholderOption.textContent = @json(__('No opponents available'));
                        opponentSelect.appendChild(placeholderOption);
                        opponentSelect.disabled = true;
                        return;
                    }

                    placeholderOption.textContent = @json(__('Any Opponent'));
                    opponentSelect.appendChild(placeholderOption);

                    const allowedIds = [];
                    opponentRows.forEach(function (row) {
                        const option = document.createElement('option');
                        option.value = String(row.id);
                        option.textContent = row.name;
                        opponentSelect.appendChild(option);
                        allowedIds.push(String(row.id));
                    });

                    opponentSelect.disabled = false;

                    const preservedValue = allowedIds.includes(String(currentOpponent))
                        ? String(currentOpponent)
                        : (allowedIds.includes(String(selectedOpponentValue)) ? String(selectedOpponentValue) : '');

                    opponentSelect.value = preservedValue;
                };

                if (teamSelect && opponentSelect) {
                    refreshOpponentOptions();
                    teamSelect.addEventListener('change', refreshOpponentOptions);
                }
            });
        </script>
    @endpush
</x-layouts.app>