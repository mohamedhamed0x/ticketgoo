<x-layouts.app>
    @section('title', __('Payment Failed'))

    @php
        $resolveName = function ($model, string $fallback): string {
            if (!$model) {
                return $fallback;
            }
            if (method_exists($model, 'getTranslation')) {
                return $model->getTranslation('name', app()->getLocale(), false)
                    ?: $model->getTranslation('name', 'en', false)
                    ?: $fallback;
            }
            return (string) (data_get($model, 'name.' . app()->getLocale())
                ?? data_get($model, 'name.en')
                ?? $model->name
                ?? $fallback);
        };

        $eventTeam1Name = $resolveName(optional($order->event)->team1, __('Team A'));
        $eventTeam2Name = $resolveName(optional($order->event)->team2, __('Team B'));
        $eventVenue = $resolveName(optional($order->event)->stadium, __('Venue TBA'));
        $eventDate = (!empty(optional($order->event)->full_date) && strtotime($order->event->full_date))
            ? \Carbon\Carbon::parse($order->event->full_date)->format('D, d M Y - H:i')
            : __('Date TBA');
        $team1Logo = optional(optional($order->event)->team1)->image ? url($order->event->team1->image) : asset('website-assets/assets/images/logo.png');
        $team2Logo = optional(optional($order->event)->team2)->image ? url($order->event->team2->image) : asset('website-assets/assets/images/logo.png');
    @endphp

    <main class="py-10 md:py-14">
        <div class="container mx-auto px-4">
            {{-- Error Header --}}
            <div class="mb-8 text-center">
                <div class="mb-4 inline-flex h-20 w-20 items-center justify-center rounded-full" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); box-shadow: 0 8px 32px rgba(239, 68, 68, 0.35);">
                    <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <h1 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic text-[#191c1e] md:text-4xl">{{ __('Payment Failed') }}</h1>
                <p class="mt-2 text-lg text-[#44474d]">{{ __('Don\'t worry, your tickets are still reserved') }}</p>
                <p class="mt-1 text-sm text-[#6b7280]">{{ __('Order') }} #{{ $order->id }}</p>
            </div>

            @if(session('error'))
                <div class="mx-auto mb-6 max-w-2xl rounded-xl border border-[#fecaca] bg-[#fef2f2] px-4 py-3 text-center text-sm text-[#b91c1c]">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mx-auto max-w-2xl">
                {{-- Main Card --}}
                <div class="rounded-2xl border border-[#d5d7dd] bg-white p-6 shadow-[0_12px_28px_rgba(25,28,30,0.08)] md:p-8">
                    {{-- Match Info --}}
                    <div class="mb-6 flex items-center gap-4 rounded-xl bg-[#f4f5f7] p-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $team1Logo }}" alt="{{ $eventTeam1Name }}" class="h-10 w-10 rounded-full object-contain bg-white p-1 shadow-sm">
                            <img src="{{ $team2Logo }}" alt="{{ $eventTeam2Name }}" class="h-10 w-10 rounded-full object-contain bg-white p-1 shadow-sm">
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-[#191c1e]">{{ $eventTeam1Name }} vs {{ $eventTeam2Name }}</h3>
                            <p class="text-sm text-[#44474d]">{{ $eventDate }}</p>
                        </div>
                    </div>

                    {{-- Warning Message --}}
                    <div class="mb-6 rounded-xl border border-[#fcd34d] bg-[#fffbeb] p-4">
                        <div class="flex items-start gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full" style="background-color: #fef3c7;">
                                <svg class="h-4 w-4" style="color: #d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-[#92400e]">{{ __('Payment not completed') }}</h4>
                                <p class="mt-1 text-sm text-[#92400e]">{{ __('Your selected tickets are being held for this order. You can retry the payment without losing your selection.') }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- What you can do --}}
                    <h3 class="mb-4 font-semibold text-[#191c1e]">{{ __('What would you like to do?') }}</h3>

                    <div class="space-y-3">
                        {{-- Retry Payment Button --}}
                        <form method="POST" action="{{ route('orders.retry-payment', $order) }}" class="block">
                            @csrf
                            <button type="submit" class="flex w-full items-center justify-between rounded-xl p-4 text-left transition-all hover:shadow-md" style="background: linear-gradient(135deg, #F97316 0%, #ea580c 100%); box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35);">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20">
                                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="block font-semibold text-white">{{ __('Try Payment Again') }}</span>
                                        <span class="text-sm text-white/80">{{ __('Complete your booking now') }}</span>
                                    </div>
                                </div>
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </form>

                        {{-- View Order Details --}}
                        <a href="{{ route('orders.show', $order) }}" class="flex w-full items-center justify-between rounded-xl border border-[#d5d7dd] bg-white p-4 text-left transition-all hover:bg-[#f4f5f7]">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#f4f5f7]">
                                    <svg class="h-5 w-5 text-[#44474d]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <span class="block font-semibold text-[#191c1e]">{{ __('View Order Details') }}</span>
                                    <span class="text-sm text-[#44474d]">{{ __('Review your order information') }}</span>
                                </div>
                            </div>
                            <svg class="h-5 w-5 text-[#9ca3af]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>

                        {{-- Contact Support --}}
                        <a href="{{ route('website.contact') }}" class="flex w-full items-center justify-between rounded-xl border border-[#d5d7dd] bg-white p-4 text-left transition-all hover:bg-[#f4f5f7]">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#f4f5f7]">
                                    <svg class="h-5 w-5 text-[#44474d]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <span class="block font-semibold text-[#191c1e]">{{ __('Need Help?') }}</span>
                                    <span class="text-sm text-[#44474d]">{{ __('Contact our support team') }}</span>
                                </div>
                            </div>
                            <svg class="h-5 w-5 text-[#9ca3af]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Trust Badges --}}
                <div class="mt-6 flex flex-wrap items-center justify-center gap-6 text-sm text-[#44474d]">
                    <span class="flex items-center gap-2">
                        <svg class="h-5 w-5" style="color: #16a34a;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                        </svg>
                        {{ __('Secure Checkout') }}
                    </span>
                    <span class="flex items-center gap-2">
                        <svg class="h-5 w-5" style="color: #2563eb;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        {{ __('Tickets Reserved') }}
                    </span>
                </div>
            </div>
        </div>
    </main>
</x-layouts.app>
