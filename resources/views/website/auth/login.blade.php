<x-layouts.app>
    @section('title', __('Sign In'))

    @php
        $paidCheckoutEmail = trim((string) request()->query('checkout_email', session('paid_checkout_email', '')));
        $showPaidCheckoutPopup = session('checkout_paid_requires_login') || request()->boolean('checkout_paid');
    @endphp

    @if($showPaidCheckoutPopup)
        <div id="paid-checkout-login-popup" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/55 px-4">
            <div class="w-full max-w-md rounded-2xl border border-[#d5d7dd] bg-white p-6 shadow-[0_16px_46px_rgba(0,0,0,0.28)]">
                <div class="mb-4 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#dcfce7] text-[#16a34a]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h3 class="font-['Plus_Jakarta_Sans'] text-lg font-black text-[#191c1e]">{{ __('Payment Confirmed') }}</h3>
                </div>

                <p class="text-sm text-[#44474d]">
                    {{ __('Your ticket is booked successfully. Sign in to track your order details and updates.') }}
                </p>

                @if($paidCheckoutEmail !== '')
                    <p class="mt-3 rounded-lg bg-[#f4f5f7] px-3 py-2 text-xs font-semibold text-[#191c1e]">
                        {{ __('Checkout email') }}: {{ $paidCheckoutEmail }}
                    </p>
                @endif

                <div class="mt-5 text-right">
                    <button type="button" id="close-paid-checkout-popup" class="rounded-xl bg-[#F97316] px-4 py-2 text-sm font-bold text-black transition hover:brightness-95">
                        {{ __('Continue to Sign In') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <main class="min-h-[85vh] flex relative" style="padding-top: 50px;">
        <!-- Left Side: Form Container -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 md:p-12 relative z-10 bg-[var(--color-bg-base)]">
            <div class="w-full max-w-md">
                
                <div class="mb-10 lg:hidden text-center block">
                    <!-- Mobile Logo if needed -->
                    <h2 class="text-3xl font-bold font-heading text-[var(--color-text-primary)]">Ticket<span class="text-[var(--color-accent-primary)]">Goo</span></h2>
                </div>

                <div class="mb-8">
                    <h1 class="text-3xl lg:text-4xl font-bold font-heading text-[var(--color-text-primary)] mb-2">{{ __('Welcome Back') }}</h1>
                    <p class="text-[var(--color-text-secondary)]">{{ __('Sign in to access your tickets and fast checkout.') }}</p>
                </div>

                @if(session('cart'))
                    <div class="mb-6 bg-[var(--color-success)]/10 border border-[var(--color-success)]/20 rounded-xl p-4 flex items-start gap-3">
                        <svg class="w-5 h-5 text-[var(--color-success)] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <div class="text-sm text-[var(--color-success)]">
                            <p class="font-bold">{{ __('Cart Preserved') }}</p>
                            <p class="opacity-80">{{ __('Your selected tickets are saved. Sign in to complete your purchase.') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Inline Auth Component matching the design tokens (S5-08 logic reused) -->
                <!-- We can re-use our robust inline-auth component for consistency, but passing context -->
                <x-website.components.inline-auth />

                <div class="mt-8 text-center">
                    <p class="text-[var(--color-text-secondary)] text-sm">
                        {{ __('Don\'t have an account?') }} 
                        <a href="{{ route('register') }}" class="text-[var(--color-accent-primary)] font-bold hover:underline transition-colors">{{ __('Sign up for free') }}</a>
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
                <p class="text-xs font-bold uppercase tracking-[0.12em] text-[#1D4ED8]">{{ __('Live Access') }}</p>
                <p class="mt-1 text-sm font-black text-[#191c1e]">{{ __('Secure Ticket Checkout') }}</p>
            </div>

            <!-- Visual Content -->
            <div class="absolute inset-0 flex flex-col justify-end p-16">
                <div class="reveal-item">
                    <h2 class="text-4xl xl:text-5xl font-bold font-heading text-white mb-4 leading-tight drop-shadow-[0_8px_22px_rgba(0,0,0,0.45)]">
                        {{ __('Never miss a moment of the action.') }}
                    </h2>
                    <p class="text-lg text-white/90 max-w-lg drop-shadow-[0_5px_16px_rgba(0,0,0,0.38)]">
                        {{ __('Secure your spots for the biggest derbies and finals instantly. 100% safe, verified, and guaranteed.') }}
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

    @if($showPaidCheckoutPopup)
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const popup = document.getElementById('paid-checkout-login-popup');
                    const closeBtn = document.getElementById('close-paid-checkout-popup');

                    if (!popup) {
                        return;
                    }

                    popup.classList.remove('hidden');
                    popup.classList.add('flex');

                    closeBtn?.addEventListener('click', function () {
                        popup.classList.add('hidden');
                        popup.classList.remove('flex');
                    });
                });
            </script>
        @endpush
    @endif
</x-layouts.app>
