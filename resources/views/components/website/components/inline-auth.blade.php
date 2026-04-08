@php
    $checkoutRedirect = (isset($event) && $event && \Illuminate\Support\Facades\Route::has('ticket.contact-info'))
        ? route('ticket.contact-info', $event)
        : null;

    $socialRedirectTo = $checkoutRedirect ?? url('/');
    $socialRedirectParams = ['redirect_to' => $socialRedirectTo];

    $inlineLoginUrl = \Illuminate\Support\Facades\Route::has('auth.inline-login')
        ? route('auth.inline-login')
        : null;
    $inlineVerifyUrl = \Illuminate\Support\Facades\Route::has('auth.inline-verify')
        ? route('auth.inline-verify')
        : null;
    $inlineMode = !empty($inlineLoginUrl) && !empty($inlineVerifyUrl);

    $classicLoginUrl = \Illuminate\Support\Facades\Route::has('login.attempt')
        ? route('login.attempt')
        : '#';
    $otpVerifyUrl = \Illuminate\Support\Facades\Route::has('otp.verify')
        ? route('otp.verify')
        : '#';
    $otpResendUrl = \Illuminate\Support\Facades\Route::has('otp.resend')
        ? route('otp.resend')
        : null;

    $googleEnabled = filled(config('services.google.client_id'))
        && filled(config('services.google.client_secret'))
        && filled(config('services.google.redirect'));
    $facebookEnabled = filled(config('services.facebook.client_id'))
        && filled(config('services.facebook.client_secret'))
        && filled(config('services.facebook.redirect'));

    $savedLoginEmail = (string) request()->cookie('ticketgoo_login_email', old('email', session('email')));
    $savedRemember = old('remember', request()->cookie('ticketgoo_login_remember', '1'));
    $rememberChecked = in_array((string) $savedRemember, ['1', 'true', 'on', 'yes'], true);
    $paidCheckoutToken = trim((string) request()->query('checkout_token', session('paid_checkout_token', '')));
    $paidCheckoutEmail = trim((string) request()->query('checkout_email', session('paid_checkout_email', '')));

    if ($savedLoginEmail === '' && $paidCheckoutEmail !== '') {
        $savedLoginEmail = $paidCheckoutEmail;
    }
@endphp

<div class="inline-auth-component reveal-item rounded-2xl border border-[#d5d7dd] bg-white p-6 shadow-[0_10px_24px_rgba(25,28,30,0.08)] md:p-8" id="{{ $inlineMode ? 'inlineCheckoutAuth' : 'classicCheckoutAuth' }}" @if($inlineMode) data-otp-required="{{ session('otp_required') ? 1 : 0 }}" @endif>
    <div class="mb-6 text-center">
        <h3 class="font-['Plus_Jakarta_Sans'] mb-2 text-2xl font-black italic text-[#191c1e]">{{ __('Sign in to continue checkout') }}</h3>
        <p class="text-[#44474d]">{{ __('Keep your selected tickets and complete payment safely.') }}</p>
    </div>

    @if(session('social_error'))
        <div class="mb-5 rounded-xl border border-[#fdba74] bg-[#fff7ed] px-4 py-3 text-sm font-semibold text-[#9a3412]">
            {{ session('social_error') }}
        </div>
    @endif

    <div class="mb-8 flex flex-col gap-4 sm:flex-row">
        @if($facebookEnabled)
            <a href="{{ route('social.redirect', array_merge(['provider' => 'facebook'], $socialRedirectParams)) }}" class="group flex flex-1 items-center justify-center gap-3 rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 transition-colors duration-300 hover:border-[#191c1e]">
        @else
            <div class="group flex flex-1 cursor-not-allowed items-center justify-center gap-3 rounded-xl border border-[#e5e7eb] bg-[#f8fafc] px-4 py-3 opacity-60">
        @endif
            <svg class="h-5 w-5 text-blue-600 transition-transform group-hover:scale-110" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.324V1.325C24 .593 23.407 0 22.675 0z"/></svg>
            <span class="font-bold text-[#191c1e]">{{ __('Facebook') }}</span>
            @if(! $facebookEnabled)
                <span class="rounded-full bg-[#e2e8f0] px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.08em] text-[#475569]">{{ __('Soon') }}</span>
            @endif
        @if($facebookEnabled)
            </a>
        @else
            </div>
        @endif

        @if($googleEnabled)
            <a href="{{ route('social.redirect', array_merge(['provider' => 'google'], $socialRedirectParams)) }}" class="group flex flex-1 items-center justify-center gap-3 rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 transition-colors duration-300 hover:border-[#191c1e]">
        @else
            <div class="group flex flex-1 cursor-not-allowed items-center justify-center gap-3 rounded-xl border border-[#e5e7eb] bg-[#f8fafc] px-4 py-3 opacity-60">
        @endif
            <svg class="h-5 w-5 transition-transform group-hover:scale-110" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
            <span class="font-bold text-[#191c1e]">{{ __('Google') }}</span>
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
            {{ __('Google/Facebook login is not configured yet. Please use email login for now.') }}
        </p>
    @endif

    <div class="mb-8 flex items-center justify-center gap-4">
        <div class="h-px flex-1 bg-[#dfe2e7]"></div>
        <span class="text-xs font-bold uppercase tracking-wider text-[#6a6f77]">{{ __('Or continue with email') }}</span>
        <div class="h-px flex-1 bg-[#dfe2e7]"></div>
    </div>

    @if($inlineMode)
        <form id="inline-login-form" method="POST" action="{{ $inlineLoginUrl }}" class="space-y-4">
            @csrf

            @if($paidCheckoutToken !== '')
                <input type="hidden" name="paid_checkout_token" value="{{ $paidCheckoutToken }}">
            @endif

            @if($paidCheckoutEmail !== '')
                <input type="hidden" name="paid_checkout_email" value="{{ $paidCheckoutEmail }}">
            @endif

            <div>
                <label for="inline-email" class="mb-1 block text-sm font-medium text-[#44474d]">{{ __('Email Address') }}</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-[#6a6f77]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <input type="email" name="email" id="inline-email" required class="block w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] py-3 pl-10 pr-3 text-[#191c1e] placeholder-[#6a6f77] transition-colors focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]" placeholder="user@example.com">
                </div>
                <p class="mt-1 hidden text-xs text-red-500" id="inline-email-error"></p>
            </div>

            <button type="submit" id="btn-inline-submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#F97316] px-4 py-3 font-bold text-black shadow-[0_0_16px_rgba(29,78,216,0.28)] transition-all duration-300 hover:brightness-95">
                <span>{{ __('Send Magic Link / OTP') }}</span>
                <svg class="hidden h-5 w-5 animate-spin" id="inline-spinner" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </button>
        </form>

        <div id="inline-otp-step" class="mt-6 hidden border-t border-[#dfe2e7] pt-6">
            <h4 class="mb-2 text-center font-bold text-[#191c1e]">{{ __('Verify Your Email') }}</h4>
            <p class="mb-4 text-center text-sm text-[#44474d]">{{ __('We sent a 6-digit code to your email.') }}</p>

            <form id="inline-otp-form" method="POST" action="{{ $inlineVerifyUrl }}" class="space-y-4">
                @csrf
                <div class="flex justify-center gap-2" id="otp-inputs">
                    @for($i = 1; $i <= 6; $i++)
                        <input type="text" maxlength="1" class="otp-char h-12 w-10 cursor-text rounded-lg border border-[#d5d7dd] bg-[#ffffff] text-center text-xl font-bold text-[#191c1e] transition-colors focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8] md:h-14 md:w-12">
                    @endfor
                    <input type="hidden" name="otp" id="inline-otp-full">
                </div>
                <p class="hidden text-center text-xs text-red-500" id="inline-otp-error"></p>

                <button type="submit" id="btn-otp-submit" class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-[#F97316] px-4 py-3 font-bold text-black transition-all duration-300 hover:brightness-95">
                    {{ __('Verify & Continue') }}
                </button>
            </form>
        </div>
    @else
        @if(session('otp_required'))
            <div class="mb-4 rounded-xl border border-[#F97316]/40 bg-[#F97316]/10 p-3 text-sm text-[#0f5132]">
                {{ __('Enter the verification code sent to') }} {{ session('email') }}
            </div>

            <form method="POST" action="{{ $otpVerifyUrl }}" class="space-y-4">
                @csrf
                <div>
                    <label for="inline-code" class="mb-1 block text-sm font-medium text-[#44474d]">{{ __('Verification Code') }}</label>
                    <input id="inline-code" name="code" type="text" required class="block w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-[#191c1e] placeholder-[#6a6f77] transition-colors focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]" placeholder="123456">
                    @error('code')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-[#F97316] px-4 py-3 font-bold text-black transition-all duration-300 hover:brightness-95">
                    {{ __('Verify & Continue') }}
                </button>
            </form>

            @if($otpResendUrl)
                <form method="POST" action="{{ $otpResendUrl }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm font-semibold text-[#191c1e] transition hover:border-[#191c1e]">
                        {{ __('Resend OTP') }}
                    </button>
                </form>
            @endif
        @else
            <form method="POST" action="{{ $classicLoginUrl }}" class="space-y-4">
                @csrf

                @if($checkoutRedirect)
                    <input type="hidden" name="redirect_to" value="{{ $checkoutRedirect }}">
                @endif

                @if($paidCheckoutToken !== '')
                    <input type="hidden" name="paid_checkout_token" value="{{ $paidCheckoutToken }}">
                @endif

                @if($paidCheckoutEmail !== '')
                    <input type="hidden" name="paid_checkout_email" value="{{ $paidCheckoutEmail }}">
                @endif

                <div>
                    <label for="classic-email" class="mb-1 block text-sm font-medium text-[#44474d]">{{ __('Email Address') }}</label>
                    <input id="classic-email" name="email" type="email" value="{{ $savedLoginEmail }}" required class="block w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-[#191c1e] placeholder-[#6a6f77] transition-colors focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]" placeholder="user@example.com">
                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="classic-password" class="mb-1 block text-sm font-medium text-[#44474d]">{{ __('Password') }}</label>
                    <input id="classic-password" name="password" type="password" required class="block w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-[#191c1e] placeholder-[#6a6f77] transition-colors focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]" placeholder="********">
                    @error('password')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-[#44474d]">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-[#d5d7dd] text-[#1D4ED8]" @checked($rememberChecked)>
                    <span>{{ __('Remember me for 30 days') }}</span>
                </label>

                <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-[#F97316] px-4 py-3 font-bold text-black transition-all duration-300 hover:brightness-95">
                    {{ __('Sign In') }}
                </button>
            </form>
        @endif
    @endif
</div>