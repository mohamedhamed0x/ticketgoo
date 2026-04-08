<x-layouts.app>
    @section('title', __('Sign Up'))
    @php
        $googleEnabled = filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled(config('services.google.redirect'));
        $facebookEnabled = filled(config('services.facebook.client_id'))
            && filled(config('services.facebook.client_secret'))
            && filled(config('services.facebook.redirect'));
    @endphp

    <main class="min-h-[85vh] flex relative" style="padding-top: 50px;">
        <!-- Left Side: Form Container -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 md:p-12 relative z-10 bg-[var(--color-bg-base)]">
            <div class="w-full max-w-lg">
                
                <div class="mb-10 lg:hidden text-center block">
                    <h2 class="text-3xl font-bold font-heading text-[var(--color-text-primary)]">Ticket<span class="text-[var(--color-accent-primary)]">Goo</span></h2>
                </div>

                <div class="mb-8">
                    <h1 class="text-3xl lg:text-4xl font-bold font-heading text-[var(--color-text-primary)] mb-2">{{ __('Create an Account') }}</h1>
                    <p class="text-[var(--color-text-secondary)]">{{ __('Get access to exclusive tickets and faster checkout.') }}</p>
                </div>

                @if(session('error'))
                    <div class="mb-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('social_error'))
                    <div class="mb-6 rounded-xl border border-[#fdba74] bg-[#fff7ed] px-4 py-3 text-sm font-semibold text-[#9a3412]">
                        {{ session('social_error') }}
                    </div>
                @endif

                @if($errors->has('name') || $errors->has('g-recaptcha-response'))
                    <div class="mb-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first('name') ?: $errors->first('g-recaptcha-response') }}
                    </div>
                @endif

                <!-- Social Login Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 mb-8">
                    @if($facebookEnabled)
                        <a href="{{ route('social.redirect', ['provider' => 'facebook']) }}" class="flex-1 flex items-center justify-center gap-3 bg-[var(--color-bg-surface-1)] hover:bg-[var(--color-bg-surface-2)] border border-[var(--color-glass-border)] px-4 py-3 rounded-xl transition-colors duration-300 group">
                    @else
                        <div class="flex-1 flex cursor-not-allowed items-center justify-center gap-3 bg-[#f8fafc] border border-[#e5e7eb] px-4 py-3 rounded-xl opacity-60">
                    @endif
                        <svg class="w-5 h-5 text-blue-500 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.324V1.325C24 .593 23.407 0 22.675 0z"/></svg>
                        <span class="font-bold text-[var(--color-text-primary)]">{{ __('Facebook') }}</span>
                        @if(! $facebookEnabled)
                            <span class="rounded-full bg-[#e2e8f0] px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.08em] text-[#475569]">{{ __('Soon') }}</span>
                        @endif
                    @if($facebookEnabled)
                        </a>
                    @else
                        </div>
                    @endif

                    @if($googleEnabled)
                        <a href="{{ route('social.redirect', ['provider' => 'google']) }}" class="flex-1 flex items-center justify-center gap-3 bg-[var(--color-bg-surface-1)] hover:bg-[var(--color-bg-surface-2)] border border-[var(--color-glass-border)] px-4 py-3 rounded-xl transition-colors duration-300 group">
                    @else
                        <div class="flex-1 flex cursor-not-allowed items-center justify-center gap-3 bg-[#f8fafc] border border-[#e5e7eb] px-4 py-3 rounded-xl opacity-60">
                    @endif
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                        <span class="font-bold text-[var(--color-text-primary)]">{{ __('Google') }}</span>
                        @if(! $googleEnabled)
                            <span class="rounded-full bg-[#e2e8f0] px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.08em] text-[#475569]">{{ __('Soon') }}</span>
                        @endif
                    @if($googleEnabled)
                        </a>
                    @else
                        </div>
                    @endif
                </div>

                @if(! $facebookEnabled || ! $googleEnabled)
                    <p class="-mt-4 mb-6 text-xs font-semibold text-[#9a3412]">
                        {{ __('Google/Facebook login is not configured yet. Please continue with email registration.') }}
                    </p>
                @endif

                <div class="flex items-center justify-center gap-4 mb-8">
                    <div class="h-px bg-[var(--color-glass-border)] flex-1"></div>
                    <span class="text-[var(--color-text-tertiary)] text-xs font-bold uppercase tracking-wider">{{ __('Or register with email') }}</span>
                    <div class="h-px bg-[var(--color-glass-border)] flex-1"></div>
                </div>

                <!-- Registration Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-5 bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] p-6 md:p-8 rounded-2xl shadow-[var(--shadow-glass)]">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-1">{{ __('First Name') }}</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required autofocus class="block w-full px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-primary)] placeholder-[var(--color-text-tertiary)] focus:outline-none focus:border-[var(--color-accent-primary)] focus:ring-1 focus:ring-[var(--color-accent-primary)] transition-colors">
                            @error('first_name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-1">{{ __('Last Name') }}</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" required class="block w-full px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-primary)] placeholder-[var(--color-text-tertiary)] focus:outline-none focus:border-[var(--color-accent-primary)] focus:ring-1 focus:ring-[var(--color-accent-primary)] transition-colors">
                            @error('last_name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-1">{{ __('Email Address') }}</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="block w-full px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-primary)] placeholder-[var(--color-text-tertiary)] focus:outline-none focus:border-[var(--color-accent-primary)] focus:ring-1 focus:ring-[var(--color-accent-primary)] transition-colors">
                        @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-1">{{ __('Phone Number') }}</label>
                        <div class="flex">
                            <span class="inline-flex items-center px-4 rounded-l-xl border border-r-0 border-[var(--color-glass-border)] bg-[var(--color-bg-surface-2)] text-[var(--color-text-secondary)] sm:text-sm">
                                +20
                            </span>
                            <input type="tel" name="phone" value="{{ old('phone') }}" required class="block w-full flex-1 px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-r-xl text-[var(--color-text-primary)] placeholder-[var(--color-text-tertiary)] focus:outline-none focus:border-[var(--color-accent-primary)] focus:ring-1 focus:ring-[var(--color-accent-primary)] transition-colors">
                        </div>
                        @error('phone')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-1">{{ __('Password') }}</label>
                            <input type="password" name="password" required autocomplete="new-password" class="block w-full px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-primary)] placeholder-[var(--color-text-tertiary)] focus:outline-none focus:border-[var(--color-accent-primary)] focus:ring-1 focus:ring-[var(--color-accent-primary)] transition-colors" placeholder="********">
                            @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-1">{{ __('Confirm Password') }}</label>
                            <input type="password" name="password_confirmation" required autocomplete="new-password" class="block w-full px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-primary)] placeholder-[var(--color-text-tertiary)] focus:outline-none focus:border-[var(--color-accent-primary)] focus:ring-1 focus:ring-[var(--color-accent-primary)] transition-colors" placeholder="********">
                        </div>
                    </div>

                    <!-- Replace plain password with OTP logic depending on your exact implementation later -->
                    <div class="text-xs text-[var(--color-text-tertiary)] mt-2">
                        {{ __('By signing up, you agree to our Terms of Service and Privacy Policy.') }}
                    </div>

                    <!-- Invisble reCaptcha v3 -> (Implemented globally normally) -->

                    <button type="submit" class="w-full flex items-center justify-center gap-2 bg-[var(--color-accent-primary)] hover:bg-[var(--color-accent-hover)] text-black font-bold py-3 px-4 rounded-xl transition-all duration-300 shadow-[var(--shadow-glow)] mt-4">
                        <span>{{ __('Create Account / Send OTP') }}</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                    
                </form>

                <div class="mt-8 text-center">
                    <p class="text-[var(--color-text-secondary)] text-sm">
                        {{ __('Already have an account?') }} 
                        <a href="{{ Route::has('website.login') ? route('website.login') : (Route::has('login') ? route('login') : '#') }}" class="text-[var(--color-accent-primary)] font-bold hover:underline transition-colors">{{ __('Sign in') }}</a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Side: Visual Split -->
        <div class="hidden lg:block lg:w-1/2 relative bg-[var(--color-bg-surface-1)] overflow-hidden">
            <!-- Background Image -->
            <img src="{{ asset('website-assets/assets/images/header-img.png') }}" alt="Stadium Night" class="absolute inset-0 w-full h-full object-cover">
            
            <!-- Dark Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#020617]/92 via-[#020617]/76 to-[#020617]/48"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#020617]/84 via-[#020617]/20 to-[#020617]/50"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(249,115,22,0.22),transparent_52%)]"></div>

            <div class="pointer-events-none absolute -right-20 -top-16 h-72 w-72 rounded-full bg-[#F97316]/25 blur-3xl auth-float-slow"></div>
            <div class="pointer-events-none absolute bottom-12 left-6 h-52 w-52 rounded-full bg-[#1D4ED8]/20 blur-3xl auth-float-fast"></div>
            <div class="absolute right-16 top-20 rounded-2xl border border-white/40 bg-white/85 px-4 py-3 shadow-[0_16px_34px_rgba(25,28,30,0.2)] backdrop-blur-md auth-ticket-float">
                <p class="text-xs font-bold uppercase tracking-[0.12em] text-[#1D4ED8]">{{ __('Fast Onboarding') }}</p>
                <p class="mt-1 text-sm font-black text-[#191c1e]">{{ __('Create account in seconds') }}</p>
            </div>

            <!-- Visual Content -->
            <div class="absolute inset-0 flex flex-col justify-end p-16">
                <div class="reveal-item">
                    <h2 class="text-4xl xl:text-5xl font-bold font-heading text-white mb-4 leading-tight drop-shadow-[0_8px_22px_rgba(0,0,0,0.45)]">
                        {{ __('Join the Community.') }}
                    </h2>
                    <p class="text-lg text-white/90 max-w-lg drop-shadow-[0_5px_16px_rgba(0,0,0,0.38)]">
                        {{ __('Check out faster, track your orders in real-time, and transfer tickets securely to friends.') }}
                    </p>

                    <div class="mt-8 flex items-center gap-4">
                        <div class="flex -space-x-4">
                            <div class="w-10 h-10 rounded-full border-2 border-[var(--color-bg-base)] bg-[var(--color-bg-surface-3)]"></div>
                            <div class="w-10 h-10 rounded-full border-2 border-[var(--color-bg-base)] bg-[var(--color-bg-surface-2)]"></div>
                            <div class="w-10 h-10 rounded-full border-2 border-[var(--color-bg-base)] bg-[var(--color-accent-primary)] flex items-center justify-center font-bold text-black text-xs">+10k</div>
                        </div>
                        <span class="text-sm font-bold text-white">{{ __('Fans trusted TicketGoo this week') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @push('styles')
        <style>
            @keyframes auth-float-slow {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-16px); }
            }

            @keyframes auth-float-fast {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(12px); }
            }

            @keyframes auth-ticket-float {
                0%, 100% { transform: translate3d(0, 0, 0) rotate(0deg); }
                50% { transform: translate3d(0, -10px, 0) rotate(-1deg); }
            }

            .auth-float-slow {
                animation: auth-float-slow 7s ease-in-out infinite;
            }

            .auth-float-fast {
                animation: auth-float-fast 5.5s ease-in-out infinite;
            }

            .auth-ticket-float {
                animation: auth-ticket-float 6s ease-in-out infinite;
            }
        </style>
    @endpush
</x-layouts.app>
