@php
    $homeHref = Route::has('home') ? route('home') : '/';
    $teamsHref = Route::has('teams.index') ? route('teams.index') : '#';
    $leaguesHref = Route::has('leagues.index') ? route('leagues.index') : '#';
    $eventsHref = Route::has('football.matches') ? route('football.matches') : (Route::has('matches.index') ? route('matches.index') : '#');
    $accountHref = auth()->check()
        ? (Route::has('website.profile') ? route('website.profile') : '#')
        : (Route::has('website.login') ? route('website.login') : (Route::has('login') ? route('login') : '#'));
    $registerHref = Route::has('website.register') ? route('website.register') : (Route::has('register') ? route('register') : '#');

    $siteName = tenant_setting('site_name', config('app.name', 'TicketGoo'));
    $siteLogo = asset('logo.webp');

    $navItems = [
        ['label' => 'Home', 'href' => $homeHref, 'active' => request()->routeIs('home')],
        ['label' => 'Team', 'href' => $teamsHref, 'active' => request()->routeIs('teams.*', 'league-teams.*')],
        ['label' => 'Leagues', 'href' => $leaguesHref, 'active' => request()->routeIs('leagues.*')],
        ['label' => 'Event', 'href' => $eventsHref, 'active' => request()->routeIs('matches.*', 'football.matches*', 'ticket.*')],
    ];
@endphp

<nav class="site-header fixed top-0 z-50 w-full bg-white/80 backdrop-blur-xl shadow-sm">
    <div class="site-header__inner mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-3 sm:px-6 sm:py-4 md:px-10">
        <a href="{{ $homeHref }}" class="site-header__brand inline-flex items-center gap-3 font-['Plus_Jakarta_Sans'] text-xl font-black italic tracking-tight text-[#191c1e] sm:text-2xl">
            <span class="inline-flex h-14 w-14 items-center justify-center overflow-hidden rounded-lg border border-[#d5d7dd] bg-white shadow-[0_6px_12px_rgba(25,28,30,0.1)] sm:h-16 sm:w-16">
                <img src="{{ $siteLogo }}" alt="{{ $siteName }}" class="h-full w-full object-contain p-[2px]" onerror="this.style.display='none'">
            </span>
            <span>{{ $siteName }}</span>
        </a>

        <div class="hidden items-center space-x-8 md:flex">
            @foreach($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    class="pb-1 font-['Plus_Jakarta_Sans'] text-sm tracking-wide transition-colors {{ $item['active'] ? 'border-b-2 border-[#1D4ED8] font-bold text-[#191c1e]' : 'font-medium text-[#44474d] hover:text-[#191c1e]' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>

        <div class="site-header__actions flex items-center space-x-2 sm:space-x-3">
            @guest
                <a href="{{ $accountHref }}" class="site-header__icon-btn inline-flex items-center gap-1 rounded-lg border border-[#d5d7dd] px-2.5 py-1.5 text-xs font-bold uppercase tracking-[0.12em] text-[#191c1e] transition-colors hover:bg-[#eef1f4] sm:text-sm" aria-label="Login">
                    <span class="material-symbols-outlined text-[18px]">login</span>
                    <span>{{ __('Login') }}</span>
                </a>
                <a href="{{ $registerHref }}" class="site-header__icon-btn inline-flex items-center gap-1 rounded-lg bg-[#F97316] px-2.5 py-1.5 text-xs font-bold uppercase tracking-[0.12em] text-black transition hover:brightness-95 sm:text-sm" aria-label="Register">
                    <span class="material-symbols-outlined text-[18px]">app_registration</span>
                    <span>{{ __('Register') }}</span>
                </a>
            @else
                <a href="{{ $accountHref }}" class="site-header__icon-btn inline-flex items-center gap-1 rounded-lg p-1.5 text-[#4f5e80] transition-colors hover:bg-[#eef1f4] hover:text-[#191c1e] sm:p-2" aria-label="Account">
                    <span class="material-symbols-outlined">person</span>
                </a>
            @endguest
        </div>
    </div>

    <div class="md:hidden border-t border-[#dfe2e7] bg-white/95 px-4 py-2">
        <div class="flex gap-2 overflow-x-auto whitespace-nowrap">
            @foreach($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    class="inline-flex rounded-full px-3 py-1.5 text-xs font-extrabold uppercase tracking-[0.12em] {{ $item['active'] ? 'bg-[#1D4ED8] text-white' : 'border border-[#d5d7dd] text-[#44474d]' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</nav>
