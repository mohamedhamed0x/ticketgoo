<header class="navbar fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex-shrink-0">
                <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="TicketGoo" class="h-8 w-auto filter drop-shadow">
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex gap-8 text-sm font-medium tracking-wide">
                <a href="{{ route('home') }}" class="hover:text-[var(--color-accent-primary)] transition-colors {{ request()->routeIs('home') ? 'text-[var(--color-accent-primary)]' : 'text-[var(--color-text-secondary)]' }}">{{ __('Home') }}</a>
                <a href="{{ route('football.matches') }}" class="hover:text-[var(--color-accent-primary)] transition-colors {{ request()->routeIs('football.matches') ? 'text-[var(--color-accent-primary)]' : 'text-[var(--color-text-secondary)]' }}">{{ __('Matches') }}</a>
                <a href="{{ route('news.index') }}" class="hover:text-[var(--color-accent-primary)] transition-colors {{ request()->routeIs('news.index') ? 'text-[var(--color-accent-primary)]' : 'text-[var(--color-text-secondary)]' }}">{{ __('News') }}</a>
            </nav>

            <!-- Actions -->
            <div class="flex items-center gap-4">
                <!-- Search Icon -->
                <button class="p-2 text-[var(--color-text-secondary)] hover:text-[var(--color-accent-secondary)] transition-colors" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>

                <!-- Language Toggle -->
                <a href="{{ url('lang/' . (app()->getLocale() == 'en' ? 'ar' : 'en')) }}" class="p-2 text-xs font-bold uppercase tracking-widest text-[var(--color-text-secondary)] hover:text-[var(--color-accent-secondary)] transition-colors">
                    {{ app()->getLocale() == 'en' ? 'AR' : 'EN' }}
                </a>

                <!-- Auth/Profile -->
                @guest
                    <a href="{{ route('website.login') }}" class="hidden md:inline-flex items-center justify-center px-5 py-2 text-sm font-semibold rounded-full bg-[var(--color-glass-border)] hover:bg-[var(--color-glass-bg-hover)] backdrop-blur-sm border border-[var(--color-glass-border)] transition-all">
                        {{ __('Sign In') }}
                    </a>
                @else
                    <div class="relative group hidden md:block">
                        <button class="flex items-center gap-2 text-sm font-medium hover:text-[var(--color-accent-primary)] transition-colors">
                            <span>{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                    </div>
                @endguest

                <!-- Mobile Menu Button -->
                <button class="md:hidden p-2 text-[var(--color-text-secondary)] hover:text-[var(--color-accent-secondary)]" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
        </div>
    </div>
</header>