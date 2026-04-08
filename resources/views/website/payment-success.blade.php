<x-layouts.app>
    @section('title', __('Payment Successful'))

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
        $currencySymbol = isset($currencyCode) && $currencyCode ? currency_symbol($currencyCode) : '$';
    @endphp

    <main class="py-10 md:py-14">
        <div class="container mx-auto px-4">
            {{-- Success Header --}}
            <div class="mb-8 text-center">
                <div class="mb-4 inline-flex h-20 w-20 items-center justify-center rounded-full" style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); box-shadow: 0 8px 32px rgba(34, 197, 94, 0.35);">
                    <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h1 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic text-[#191c1e] md:text-4xl">{{ __('Payment Successful!') }}</h1>
                <p class="mt-2 text-lg text-[#44474d]">{{ __('Your booking has been confirmed') }}</p>
                <p class="mt-1 text-sm text-[#6b7280]">{{ __('Order') }} #{{ $order->id }} • {{ $order->updated_at->format('M d, Y - h:i A') }}</p>
            </div>

            @if(session('success'))
                <div class="mx-auto mb-6 max-w-2xl rounded-xl border border-[#bbf7d0] bg-[#dcfce7] px-4 py-3 text-center text-sm text-[#166534]">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mt-8 grid gap-8 lg:mt-12 lg:grid-cols-3">
                {{-- Left Column --}}
                <section class="space-y-6 reveal-item lg:col-span-2">
                    {{-- Status Timeline --}}
                    <div class="rounded-2xl border border-[#d5d7dd] bg-white p-5 shadow-[0_12px_28px_rgba(25,28,30,0.08)] md:p-7">
                        <h2 class="mb-6 font-['Plus_Jakarta_Sans'] text-xl font-bold text-[#191c1e]">{{ __('What happens next?') }}</h2>

                        <div class="space-y-0">
                            {{-- Step 1: Payment Received --}}
                            <div class="relative flex gap-4 pb-8">
                                <div class="flex flex-col items-center">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full" style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);">
                                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <div class="h-full w-0.5" style="background-color: #22c55e;"></div>
                                </div>
                                <div class="flex-1 pb-2">
                                    <h3 class="font-semibold text-[#191c1e]">{{ __('Payment Received') }}</h3>
                                    <p class="mt-1 text-sm text-[#44474d]">{{ $order->updated_at->format('l, d M Y - h:i A') }}</p>
                                </div>
                            </div>

                            {{-- Step 2: Order Processing --}}
                            <div class="relative flex gap-4 pb-8">
                                <div class="flex flex-col items-center">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full border-2" style="border-color: #F97316; background-color: #fff7ed;">
                                        <div class="h-3 w-3 animate-pulse rounded-full" style="background-color: #F97316;"></div>
                                    </div>
                                    <div class="h-full w-0.5" style="background-color: #d5d7dd;"></div>
                                </div>
                                <div class="flex-1 pb-2">
                                    <h3 class="font-semibold text-[#44474d]">{{ __('Order Processing') }}</h3>
                                    <p class="mt-1 text-sm text-[#44474d]">{{ __('Your tickets are being prepared by the event organizer') }}</p>
                                </div>
                            </div>

                            {{-- Step 3: Tickets Delivered --}}
                            <div class="relative flex gap-4">
                                <div class="flex flex-col items-center">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full border-2" style="border-color: #d5d7dd; background-color: #f4f5f7;">
                                        <svg class="h-5 w-5 text-[#9ca3af]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-[#9ca3af]">{{ __('Tickets Delivered') }}</h3>
                                    <p class="mt-1 text-sm text-[#44474d]">{{ __('We\'ll send your tickets to') }} <strong>{{ $order->email }}</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold text-white transition-all hover:opacity-90" style="background: linear-gradient(135deg, #F97316 0%, #ea580c 100%); box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35);">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            {{ __('View Order Details') }}
                        </a>
                        <a href="{{ route('website.tickets-history') }}" class="inline-flex items-center gap-2 rounded-xl border border-[#d5d7dd] bg-white px-6 py-3 text-sm font-semibold text-[#191c1e] transition-all hover:bg-[#f4f5f7]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                            </svg>
                            {{ __('Go to Ticket History') }}
                        </a>
                    </div>

                    {{-- Email Notification --}}
                    <div class="rounded-2xl border border-[#bfdbfe] bg-[#eff6ff] p-5">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full" style="background-color: #dbeafe;">
                                <svg class="h-5 w-5" style="color: #2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-[#1e40af]">{{ __('Check your email') }}</h4>
                                <p class="mt-1 text-sm text-[#1e40af]">{{ __('A confirmation email has been sent to') }} <strong>{{ $order->email }}</strong>. {{ __('Your tickets will be delivered to this email when ready.') }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Right Column - Order Summary --}}
                <aside class="reveal-item lg:sticky lg:top-6 lg:self-start">
                    <div class="rounded-2xl border border-[#d5d7dd] bg-white shadow-[0_12px_28px_rgba(25,28,30,0.08)] overflow-hidden">
                        {{-- Match Info Header --}}
                        <div class="p-5" style="background: linear-gradient(135deg, #f8f9fb 0%, #eef1f4 100%);">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $team1Logo }}" alt="{{ $eventTeam1Name }}" class="h-10 w-10 rounded-full object-contain bg-white p-1 shadow-sm">
                                    <img src="{{ $team2Logo }}" alt="{{ $eventTeam2Name }}" class="h-10 w-10 rounded-full object-contain bg-white p-1 shadow-sm">
                                </div>
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold" style="background-color: #dcfce7; color: #16a34a;">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    {{ __('Paid') }}
                                </span>
                            </div>
                            <h3 class="mt-4 font-['Plus_Jakarta_Sans'] text-lg font-bold text-[#191c1e]">{{ $eventTeam1Name }} vs {{ $eventTeam2Name }}</h3>
                            <p class="mt-1 text-sm text-[#44474d]">{{ $eventVenue }}</p>
                            <p class="text-sm text-[#44474d]">{{ $eventDate }}</p>

                            {{-- Ticket Tags --}}
                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full text-sm font-bold text-white shadow-md" style="background: linear-gradient(135deg, #F97316 0%, #ea580c 100%);">
                                    {{ $tickets->sum('quantity') }}
                                </span>
                                @foreach($tickets as $ticket)
                                    <span class="rounded-full bg-white px-3 py-1.5 text-xs font-medium text-[#44474d] shadow-sm truncate max-w-[140px]" title="{{ $ticket->display_name }}">
                                        {{ $ticket->display_name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Price Details --}}
                        <div class="p-5">
                            <h4 class="mb-3 text-sm font-bold uppercase tracking-wider text-[#191c1e]">{{ __('Price Details') }}</h4>
                            <div class="space-y-2">
                                @foreach($tickets as $ticket)
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-[#44474d]">{{ $ticket->display_name }} × {{ $ticket->quantity }}</span>
                                        <span class="font-medium text-[#191c1e]">{{ $currencySymbol }}{{ number_format($ticket->total_price, 2) }}</span>
                                    </div>
                                @endforeach
                                @if($discount > 0)
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-[#16a34a]">{{ __('Discount') }}</span>
                                        <span class="font-medium text-[#16a34a]">-{{ $currencySymbol }}{{ number_format($discount, 2) }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="my-4 border-t border-dashed border-[#d5d7dd]"></div>

                            <div class="flex items-center justify-between">
                                <span class="text-base font-bold text-[#191c1e]">{{ __('Total Paid') }}</span>
                                <span class="text-xl font-black text-[#16a34a]">{{ $currencySymbol }}{{ number_format($finalTotal, 2) }}</span>
                            </div>
                        </div>

                        {{-- Trust Badges --}}
                        <div class="border-t border-[#d5d7dd] bg-[#f8f9fb] px-5 py-4">
                            <div class="flex flex-wrap items-center justify-center gap-4 text-xs text-[#44474d]">
                                <span class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4" style="color: #16a34a;" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ __('150% Money Back') }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4" style="color: #2563eb;" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ __('Secure Payment') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>
</x-layouts.app>
