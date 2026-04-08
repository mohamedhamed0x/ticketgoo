<x-layouts.app>
    @section('title', __('Contact Info'))

    @php
        $selectedTickets = collect($tickets ?? []);
        $totalQuantity = (int) $selectedTickets->sum(fn ($ticket) => (int) ($ticket->quantity ?? 0));
        $subtotal = (float) ($total ?? $selectedTickets->sum(fn ($ticket) => (float) ($ticket->total_price ?? 0)));
        $discountAmount = (float) ($discount ?? 0);
        $totalDue = max(0, (float) ($finalTotal ?? ($subtotal - $discountAmount)));
        $serviceFees = (float) $selectedTickets->sum(fn ($ticket) => ((float) ($ticket->fee ?? 0)) * ((int) ($ticket->quantity ?? 0)));
        $currencySymbol = isset($currencyCode) && $currencyCode ? currency_symbol($currencyCode) : '$';
        $promoCodeValue = (string) ($promoCode ?? '');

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

        $eventTeam1Name = $resolveName(optional($event)->team1, __('Team A'));
        $eventTeam2Name = $resolveName(optional($event)->team2, __('Team B'));
        $eventLeagueName = $resolveName(optional($event)->league, __('League'));
        $eventVenue = $resolveName(optional($event)->stadium, __('Venue TBA'));
        $eventDate = (!empty(optional($event)->full_date) && strtotime($event->full_date))
            ? \Carbon\Carbon::parse($event->full_date)->format('D, d M Y - H:i')
            : __('Date TBA');
        $eventImage = optional($event->stadium)->map_image
            ? url($event->stadium->map_image)
            : asset('website-assets/assets/images/banner.png');
        $team1Logo = optional(optional($event)->team1)->image ? url($event->team1->image) : asset('website-assets/assets/images/logo.png');
        $team2Logo = optional(optional($event)->team2)->image ? url($event->team2->image) : asset('website-assets/assets/images/logo.png');

        $authEmail = (string) (auth()->user()?->email ?? '');
        if ($authEmail !== '' && (str_starts_with($authEmail, 'guest-order-') || str_ends_with($authEmail, '@ticketgoo.local'))) {
            $authEmail = '';
        }

        $prefillEmail = (string) old('email', $authEmail);
        $prefillEmailConfirmation = (string) old('email_confirmation', $authEmail);
        $prefillPhone = (string) old('phone', auth()->user()?->phone ?? '');
        if ($prefillPhone !== '' && str_starts_with($prefillPhone, 'tmp')) {
            $prefillPhone = '';
        }

        $resolveTicketCategory = function ($ticket): string {
            $category = data_get($ticket, 'category');

            if (is_array($category)) {
                $locale = app()->getLocale();

                return trim((string) ($locale === 'ar'
                    ? ($category['ar'] ?? $category['en'] ?? '')
                    : ($category['en'] ?? $category['ar'] ?? '')));
            }

            if (is_string($category)) {
                return trim($category);
            }

            return '';
        };

        $resolveTicketSplit = function ($ticket): string {
            return (bool) data_get($ticket, 'is_singles', false)
                ? __('Single')
                : __('Pair');
        };

        $resolveTicketType = function ($ticket): string {
            $ticketType = strtolower((string) data_get($ticket, 'type', ''));

            if (str_contains($ticketType, 'electronic')) {
                return __('E-Ticket');
            }

            if (str_contains($ticketType, 'mobile')) {
                return __('M-Ticket');
            }

            if (str_contains($ticketType, 'physical')) {
                return __('Physical Ticket');
            }

            return __('Ticket');
        };
    @endphp

    <main class="py-10 md:py-14">
        <div class="container mx-auto px-4">
            <x-website.components.step-indicator :currentStep="2" />

            <div class="mt-8 grid gap-8 lg:mt-12 lg:grid-cols-3">
                <section class="space-y-6 reveal-item lg:col-span-2">
                    <div class="rounded-2xl border border-[#d5d7dd] bg-white p-5 shadow-[0_12px_28px_rgba(25,28,30,0.08)] md:p-7">
                        <div class="mb-6 flex items-center justify-between gap-3">
                            <h2 class="font-['Plus_Jakarta_Sans'] text-2xl font-black italic text-[#191c1e]">{{ __('Your Details') }}</h2>
                            <span class="rounded-full bg-[#eef1f4] px-3 py-1 text-xs font-bold uppercase tracking-[0.1em] text-[#44474d]">{{ __('Step 2 of 3') }}</span>
                        </div>

                        @if(session('error'))
                            <div class="mb-4 rounded-xl border border-[#fecaca] bg-[#fff5f5] px-4 py-3 text-sm text-[#b91c1c]">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="mb-4 rounded-xl border border-[#fecaca] bg-[#fff5f5] px-4 py-3 text-sm text-[#b91c1c]">
                                <ul class="list-disc space-y-1 pl-5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('ticket.contact-info.store', $event) }}" method="POST" id="checkoutDetailsForm" class="space-y-6">
                            @csrf

                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                <div>
                                    <label for="email" class="mb-2 block text-sm font-semibold text-[#44474d]">{{ __('Email Address') }} *</label>
                                    <input id="email" type="email" name="email" value="{{ $prefillEmail }}" required autocomplete="email" class="w-full rounded-xl border border-[#d5d7dd] bg-white px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#bfdbfe]" placeholder="name@example.com">
                                </div>

                                <div>
                                    <label for="email_confirmation" class="mb-2 block text-sm font-semibold text-[#44474d]">{{ __('Confirm Email Address') }} *</label>
                                    <input id="email_confirmation" type="email" name="email_confirmation" value="{{ $prefillEmailConfirmation }}" required autocomplete="email" class="w-full rounded-xl border border-[#d5d7dd] bg-white px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#bfdbfe]" placeholder="name@example.com">
                                </div>
                            </div>

                            <div>
                                <label for="phone" class="mb-2 block text-sm font-semibold text-[#44474d]">{{ __('Mobile Phone') }} *</label>
                                <input id="phone" type="tel" name="phone" value="{{ $prefillPhone }}" required autocomplete="tel" class="w-full rounded-xl border border-[#d5d7dd] bg-white px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#bfdbfe]" placeholder="+965 500 12345">
                            </div>

                            {{-- Billing Address Section --}}
                            <div class="pt-4 border-t border-[#eef1f4]">
                                <h3 class="mb-4 text-lg font-bold text-[#191c1e]">{{ __('Billing Address') }}</h3>

                                {{-- Personal / Business Toggle --}}
                                <div class="mb-4 flex gap-6">
                                    <label class="flex items-center gap-2 cursor-pointer text-sm text-[#44474d]">
                                        <input type="radio" name="address_type" value="personal" class="text-[#1D4ED8]" {{ old('address_type', 'personal') === 'personal' ? 'checked' : '' }}>
                                        <span>{{ __('Personal') }}</span>
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer text-sm text-[#44474d]">
                                        <input type="radio" name="address_type" value="business" class="text-[#1D4ED8]" {{ old('address_type', 'personal') === 'business' ? 'checked' : '' }}>
                                        <span>{{ __('Business') }}</span>
                                    </label>
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="first_name" class="mb-2 block text-sm font-semibold text-[#44474d]">{{ __('First Name') }} *</label>
                                        <input id="first_name" type="text" name="first_name" value="{{ old('first_name', auth()->user()?->name ?? '') }}" required autocomplete="given-name" class="checkout-field w-full rounded-xl border border-[#d5d7dd] bg-white px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#bfdbfe]" placeholder="{{ __('First Name') }}">
                                        <p class="field-error mt-1 hidden text-xs text-[#dc2626]">{{ __('First name is required') }}</p>
                                    </div>
                                    <div>
                                        <label for="last_name" class="mb-2 block text-sm font-semibold text-[#44474d]">{{ __('Last Name') }} *</label>
                                        <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" required autocomplete="family-name" class="checkout-field w-full rounded-xl border border-[#d5d7dd] bg-white px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#bfdbfe]" placeholder="{{ __('Last Name') }}">
                                        <p class="field-error mt-1 hidden text-xs text-[#dc2626]">{{ __('Last name is required') }}</p>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <label for="address" class="mb-2 block text-sm font-semibold text-[#44474d]">{{ __('Address') }} *</label>
                                    <input id="address" type="text" name="address" value="{{ old('address') }}" required autocomplete="street-address" class="checkout-field w-full rounded-xl border border-[#d5d7dd] bg-white px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#bfdbfe]" placeholder="{{ __('Street address') }}">
                                    <p class="field-error mt-1 hidden text-xs text-[#dc2626]">{{ __('Address is required') }}</p>
                                </div>

                                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="postcode" class="mb-2 block text-sm font-semibold text-[#44474d]">{{ __('Postcode') }} *</label>
                                        <input id="postcode" type="text" name="postcode" value="{{ old('postcode') }}" required autocomplete="postal-code" class="checkout-field w-full rounded-xl border border-[#d5d7dd] bg-white px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#bfdbfe]" placeholder="{{ __('Postcode') }}">
                                        <p class="field-error mt-1 hidden text-xs text-[#dc2626]">{{ __('Postcode is required') }}</p>
                                    </div>
                                    <div>
                                        <label for="city" class="mb-2 block text-sm font-semibold text-[#44474d]">{{ __('Town / City') }} *</label>
                                        <input id="city" type="text" name="city" value="{{ old('city') }}" required autocomplete="address-level2" class="checkout-field w-full rounded-xl border border-[#d5d7dd] bg-white px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#bfdbfe]" placeholder="{{ __('Town / City') }}">
                                        <p class="field-error mt-1 hidden text-xs text-[#dc2626]">{{ __('City is required') }}</p>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <label for="country" class="mb-2 block text-sm font-semibold text-[#44474d]">{{ __('Country') }} *</label>
                                    <select id="country" name="country" required autocomplete="country" class="checkout-field w-full rounded-xl border border-[#d5d7dd] bg-white px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#bfdbfe]">
                                        <option value="">{{ __('Select Country') }}</option>
                                        <option value="KW" {{ old('country') === 'KW' ? 'selected' : '' }}>{{ __('Kuwait') }}</option>
                                        <option value="SA" {{ old('country') === 'SA' ? 'selected' : '' }}>{{ __('Saudi Arabia') }}</option>
                                        <option value="AE" {{ old('country') === 'AE' ? 'selected' : '' }}>{{ __('United Arab Emirates') }}</option>
                                        <option value="QA" {{ old('country') === 'QA' ? 'selected' : '' }}>{{ __('Qatar') }}</option>
                                        <option value="BH" {{ old('country') === 'BH' ? 'selected' : '' }}>{{ __('Bahrain') }}</option>
                                        <option value="OM" {{ old('country') === 'OM' ? 'selected' : '' }}>{{ __('Oman') }}</option>
                                        <option value="EG" {{ old('country') === 'EG' ? 'selected' : '' }}>{{ __('Egypt') }}</option>
                                        <option value="JO" {{ old('country') === 'JO' ? 'selected' : '' }}>{{ __('Jordan') }}</option>
                                        <option value="LB" {{ old('country') === 'LB' ? 'selected' : '' }}>{{ __('Lebanon') }}</option>
                                        <option value="GB" {{ old('country') === 'GB' ? 'selected' : '' }}>{{ __('United Kingdom') }}</option>
                                        <option value="US" {{ old('country') === 'US' ? 'selected' : '' }}>{{ __('United States') }}</option>
                                        <option value="DE" {{ old('country') === 'DE' ? 'selected' : '' }}>{{ __('Germany') }}</option>
                                        <option value="FR" {{ old('country') === 'FR' ? 'selected' : '' }}>{{ __('France') }}</option>
                                        <option value="ES" {{ old('country') === 'ES' ? 'selected' : '' }}>{{ __('Spain') }}</option>
                                        <option value="IT" {{ old('country') === 'IT' ? 'selected' : '' }}>{{ __('Italy') }}</option>
                                    </select>
                                    <p class="field-error mt-1 hidden text-xs text-[#dc2626]">{{ __('Country is required') }}</p>
                                </div>
                            </div>

                            {{-- Terms & Marketing Checkboxes --}}
                            <div class="space-y-3 pt-4 border-t border-[#eef1f4]">
                                <div>
                                    <label class="flex items-start gap-2 text-sm text-[#44474d] cursor-pointer">
                                        <input type="checkbox" id="accept_terms" name="accept_terms" value="1" class="mt-0.5 h-4 w-4 rounded border-[#d5d7dd] text-[#1D4ED8]" {{ old('accept_terms') ? 'checked' : '' }}>
                                        <span>{{ __('I have read and agree to the') }} <a href="#" class="text-[#1D4ED8] underline">{{ __('Terms and Conditions') }}</a> {{ __('and') }} <a href="#" class="text-[#1D4ED8] underline">{{ __('Privacy Policy') }}</a>. *</span>
                                    </label>
                                    <p id="terms-error" class="mt-1 hidden pl-6 text-xs text-[#dc2626]">{{ __('You must accept the terms and conditions to continue') }}</p>
                                </div>
                                <label class="flex items-start gap-2 text-sm text-[#44474d] cursor-pointer">
                                    <input type="checkbox" name="subscribe_newsletter" value="1" class="mt-0.5 h-4 w-4 rounded border-[#d5d7dd] text-[#1D4ED8]" {{ old('subscribe_newsletter') ? 'checked' : '' }}>
                                    <span>{{ __('Send me event offers and updates by email.') }}</span>
                                </label>
                            </div>

                            {{-- Form Validation Error Message --}}
                            <div id="form-validation-error" class="hidden rounded-xl border border-[#fecaca] bg-[#fef2f2] p-4">
                                <div class="flex items-start gap-3">
                                    <svg class="h-5 w-5 flex-shrink-0 text-[#dc2626]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                    <div>
                                        <p class="text-sm font-semibold text-[#dc2626]">{{ __('Please fix the following errors:') }}</p>
                                        <ul id="validation-error-list" class="mt-1 list-disc space-y-0.5 pl-4 text-sm text-[#b91c1c]"></ul>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" id="btn-proceed-payment" disabled class="group inline-flex w-full items-center justify-center gap-2 rounded-xl px-6 py-4 text-base font-bold transition" style="background: #d1d5db; color: #6b7280; cursor: not-allowed;">
                                <span>{{ __('Continue to Payment') }}</span>
                                <svg class="h-5 w-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                <svg class="submit-spinner hidden h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </button>
                        </form>
                    </div>
                </section>

                <aside class="reveal-item" style="transition-delay: 100ms;">
                    <div class="sticky top-[88px]">
                        <div class="overflow-hidden rounded-2xl bg-white shadow-[0_20px_50px_rgba(0,0,0,0.08)]">
                            {{-- Match Box Header --}}
                            <div class="p-5" style="background: linear-gradient(135deg, #f8f9fc 0%, #eef1f6 100%);">
                                {{-- Teams Row --}}
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $team1Logo }}" alt="{{ $eventTeam1Name }}" class="h-14 w-14 rounded-full bg-white object-contain p-1 shadow-[0_4px_12px_rgba(0,0,0,0.08)] md:h-16 md:w-16">
                                        <img src="{{ $team2Logo }}" alt="{{ $eventTeam2Name }}" class="h-14 w-14 rounded-full bg-white object-contain p-1 shadow-[0_4px_12px_rgba(0,0,0,0.08)] md:h-16 md:w-16">
                                    </div>
                                </div>

                                {{-- Match Title --}}
                                <h3 class="mt-4 text-lg font-bold" style="font-family: 'Plus Jakarta Sans', sans-serif; color: #191c1e;">
                                    {{ $eventTeam1Name }} <span class="font-normal" style="color: #6a6f77;">vs</span> {{ $eventTeam2Name }}
                                </h3>

                                {{-- Venue & Date --}}
                                <p class="mt-1 text-sm" style="color: #6a6f77;">{{ $eventVenue }}</p>
                                <p class="mt-0.5 text-sm font-medium" style="color: #44474d;">{{ $eventDate }}</p>

                                {{-- Ticket Tags --}}
                                <div class="mt-4 flex flex-wrap items-center gap-2">
                                    {{-- Ticket Count Badge - Large Circle --}}
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F97316] px-3 py-2 text-sm font-black text-white shadow-md">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v2a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0M9 5a3 3 0 016 0"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11v7a2 2 0 002 2h4a2 2 0 002-2v-7"/>
                                        </svg>
                                        <span>{{ $totalQuantity }}</span>
                                    </span>
                                    {{-- Ticket Category - Compact Pill --}}
                                    @foreach($selectedTickets as $ticket)
                                        @php
                                            $ticketCategory = $resolveTicketCategory($ticket);
                                            $ticketSplit = $resolveTicketSplit($ticket);
                                            $ticketType = $resolveTicketType($ticket);
                                        @endphp
                                        <span class="rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold shadow-sm" style="color: #44474d;">
                                            {{ __('Type') }}: {{ $ticketType }}
                                        </span>
                                        <span class="rounded-full bg-[#fff7ed] px-2.5 py-1 text-[11px] font-semibold shadow-sm" style="color: #9a3412;">
                                            {{ __('Split') }}: {{ $ticketSplit }}
                                        </span>
                                        @if($ticketCategory !== '')
                                            <span class="rounded-full border border-[#bfdbfe] bg-[#eff6ff] px-2.5 py-1 text-[11px] font-semibold" style="color: #1d4ed8; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                {{ __('Category') }}: {{ $ticketCategory }}
                                            </span>
                                        @endif
                                    @endforeach
                                    @if($totalQuantity > 1)
                                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-semibold" style="background: #f3e8ff; color: #7c3aed;">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            {{ __('Pairs') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Price Details --}}
                            <div class="p-5">
                                <h4 class="mb-4 text-sm font-bold uppercase tracking-wider" style="font-family: 'Plus Jakarta Sans', sans-serif; color: #191c1e; letter-spacing: 0.08em;">{{ __('Price Details') }}</h4>

                                <div class="space-y-3 text-sm">
                                    @forelse($selectedTickets as $ticket)
                                        @php
                                            $ticketCategory = $resolveTicketCategory($ticket);
                                            $ticketSplit = $resolveTicketSplit($ticket);
                                            $ticketType = $resolveTicketType($ticket);
                                        @endphp
                                        <div class="flex items-center justify-between">
                                            <div class="min-w-0">
                                                <span style="color: #44474d;">{{ __('Ticket') }} × {{ (int) ($ticket->quantity ?? 0) }}</span>
                                                <div class="text-xs" style="color: #9a3412;">{{ __('Split') }}: {{ $ticketSplit }}</div>
                                                <div class="text-xs" style="color: #0f766e;">{{ __('Type') }}: {{ $ticketType }}</div>
                                                @if($ticketCategory !== '')
                                                    <div class="text-xs" style="color: #1d4ed8;">{{ __('Category') }}: {{ $ticketCategory }}</div>
                                                @endif
                                            </div>
                                            <span class="font-semibold" style="color: #191c1e;">{{ $currencySymbol }}{{ number_format((float) ($ticket->total_price ?? 0), 2) }}</span>
                                        </div>
                                    @empty
                                        <p style="color: #6a6f77;">{{ __('No tickets in your cart.') }}</p>
                                    @endforelse

                                    <div class="flex items-center justify-between">
                                        <span style="color: #44474d;">{{ __('Booking fee') }}</span>
                                        <span class="font-semibold" style="color: #191c1e;">{{ $currencySymbol }}{{ number_format($serviceFees, 2) }}</span>
                                    </div>

                                    <div id="discount-row" class="{{ $discountAmount > 0 ? 'flex' : 'hidden' }} items-center justify-between" style="color: #059669;">
                                        <span>{{ __('Discount') }}</span>
                                        <span id="discount-amount" class="font-semibold">-{{ $currencySymbol }}{{ number_format($discountAmount, 2) }}</span>
                                    </div>
                                </div>

                                {{-- Divider --}}
                                <div class="my-4 h-px" style="background: linear-gradient(to right, transparent, #e5e7eb, transparent);"></div>

                                {{-- Total --}}
                                <div class="flex items-center justify-between">
                                    <span class="text-base font-bold" style="color: #191c1e;">{{ __('Final price') }}</span>
                                    <span id="total-amount" class="text-xl font-black" style="font-family: 'Plus Jakarta Sans', sans-serif; color: #191c1e;">{{ $currencySymbol }}{{ number_format($totalDue, 2) }}</span>
                                </div>

                                {{-- Promo Code --}}
                                <div class="mt-4">
                                    <div id="promo-collapsed" class="{{ $promoCodeValue !== '' ? 'hidden' : '' }}">
                                        <button type="button" id="btn-show-promo" class="inline-flex items-center gap-1.5 text-sm font-semibold transition" style="color: #7c3aed;">
                                            <span>{{ __('Have a promo code?') }}</span>
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                            {{ __('Add a code') }}
                                        </button>
                                    </div>

                                    <div id="promo-expanded" class="{{ $promoCodeValue !== '' ? '' : 'hidden' }} mt-2">
                                        <div class="flex gap-2">
                                            <input type="text" id="promo_code" value="{{ $promoCodeValue }}" class="w-full rounded-xl px-4 py-2.5 text-sm font-semibold uppercase outline-none transition" style="background: #f8f9fc; color: #191c1e;" placeholder="{{ __('Enter promo code') }}">
                                            <button type="button" id="btn-apply-voucher" data-apply-url="{{ route('ticket.apply-coupon', $event) }}" data-remove-url="{{ route('ticket.remove-coupon', $event) }}" class="rounded-xl px-4 py-2.5 text-sm font-bold text-white transition" style="background: #191c1e;">{{ __('Apply') }}</button>
                                        </div>
                                        <div class="mt-2 flex items-center justify-between">
                                            <p id="promo-message" class="hidden text-xs"></p>
                                            <button type="button" id="btn-remove-voucher" class="{{ $promoCodeValue !== '' ? '' : 'hidden' }} text-xs font-semibold transition" style="color: #dc2626;">{{ __('Remove code') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Trust Badges --}}
                            <div class="p-4" style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);">
                                <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs font-medium" style="color: #065f46;">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        {{ __('150% Money Back') }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        {{ __('Secure Payment') }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                        4.7/5 {{ __('Excellent') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const checkoutForm = document.getElementById('checkoutDetailsForm');
                const proceedButton = document.getElementById('btn-proceed-payment');
                const proceedSpinner = proceedButton ? proceedButton.querySelector('.submit-spinner') : null;
                const proceedArrow = proceedButton ? proceedButton.querySelector('svg:not(.submit-spinner)') : null;
                const termsCheckbox = document.getElementById('accept_terms');
                const termsError = document.getElementById('terms-error');
                const formValidationError = document.getElementById('form-validation-error');
                const validationErrorList = document.getElementById('validation-error-list');

                // Track which fields have been touched
                const touchedFields = new Set();

                // Required field IDs and their labels
                const requiredFields = [
                    { id: 'email', label: '{{ __("Email Address") }}' },
                    { id: 'email_confirmation', label: '{{ __("Confirm Email Address") }}' },
                    { id: 'phone', label: '{{ __("Mobile Phone") }}' },
                    { id: 'first_name', label: '{{ __("First Name") }}' },
                    { id: 'last_name', label: '{{ __("Last Name") }}' },
                    { id: 'address', label: '{{ __("Address") }}' },
                    { id: 'postcode', label: '{{ __("Postcode") }}' },
                    { id: 'city', label: '{{ __("Town / City") }}' },
                    { id: 'country', label: '{{ __("Country") }}' },
                ];

                // Check if form is valid (without showing errors)
                const isFormValid = () => {
                    // Check all required fields
                    for (const field of requiredFields) {
                        const input = document.getElementById(field.id);
                        if (input && !input.value.trim()) {
                            return false;
                        }
                    }

                    // Check email match
                    const email = document.getElementById('email');
                    const emailConfirm = document.getElementById('email_confirmation');
                    if (email && emailConfirm && email.value && emailConfirm.value && email.value !== emailConfirm.value) {
                        return false;
                    }

                    // Check terms checkbox
                    if (!termsCheckbox?.checked) {
                        return false;
                    }

                    return true;
                };

                // Update button state based on form validity
                const updateButtonState = () => {
                    if (proceedButton) {
                        const valid = isFormValid();
                        proceedButton.disabled = !valid;
                        
                        if (valid) {
                            proceedButton.style.background = '#F97316';
                            proceedButton.style.color = '#000';
                            proceedButton.style.cursor = 'pointer';
                        } else {
                            proceedButton.style.background = '#d1d5db';
                            proceedButton.style.color = '#6b7280';
                            proceedButton.style.cursor = 'not-allowed';
                        }
                    }
                };

                // Validate a single field and show error if touched
                const validateField = (fieldId) => {
                    const input = document.getElementById(fieldId);
                    const errorEl = input?.parentElement?.querySelector('.field-error');
                    
                    if (!input) return;

                    const isEmpty = !input.value.trim();
                    
                    // Only show error if field has been touched
                    if (touchedFields.has(fieldId)) {
                        if (isEmpty) {
                            if (errorEl) errorEl.classList.remove('hidden');
                            input.style.borderColor = '#dc2626';
                        } else {
                            if (errorEl) errorEl.classList.add('hidden');
                            input.style.borderColor = '';
                        }
                    }

                    updateButtonState();
                };

                // Add input listeners to all required fields
                requiredFields.forEach(field => {
                    const input = document.getElementById(field.id);
                    if (input) {
                        // Mark field as touched on blur
                        input.addEventListener('blur', () => {
                            touchedFields.add(field.id);
                            validateField(field.id);
                        });
                        // Validate on input (only if already touched)
                        input.addEventListener('input', () => {
                            if (touchedFields.has(field.id)) {
                                validateField(field.id);
                            } else {
                                updateButtonState();
                            }
                        });
                        input.addEventListener('change', () => {
                            touchedFields.add(field.id);
                            validateField(field.id);
                        });
                    }
                });

                // Listen to terms checkbox
                if (termsCheckbox) {
                    termsCheckbox.addEventListener('change', () => {
                        if (termsError) {
                            termsError.classList.add('hidden'); // Don't show error on change, only on submit
                        }
                        updateButtonState();
                    });
                }

                // Initial button state (disabled by default)
                updateButtonState();

                // Form submission
                if (checkoutForm && proceedButton) {
                    checkoutForm.addEventListener('submit', (e) => {
                        // Final validation before submit
                        const errors = [];
                        
                        // Mark all fields as touched and validate
                        requiredFields.forEach(field => {
                            touchedFields.add(field.id);
                            const input = document.getElementById(field.id);
                            const errorEl = input?.parentElement?.querySelector('.field-error');
                            if (input && !input.value.trim()) {
                                errors.push(`${field.label} {{ __("is required") }}`);
                                if (errorEl) errorEl.classList.remove('hidden');
                                input.style.borderColor = '#dc2626';
                            }
                        });

                        // Email match check
                        const email = document.getElementById('email');
                        const emailConfirm = document.getElementById('email_confirmation');
                        if (email && emailConfirm && email.value !== emailConfirm.value) {
                            errors.push('{{ __("Email addresses do not match") }}');
                        }

                        // Terms check
                        if (!termsCheckbox?.checked) {
                            errors.push('{{ __("You must accept the terms and conditions") }}');
                            if (termsError) termsError.classList.remove('hidden');
                        }

                        if (errors.length > 0) {
                            e.preventDefault();
                            // Show error box
                            if (formValidationError && validationErrorList) {
                                validationErrorList.innerHTML = errors.map(err => `<li>${err}</li>`).join('');
                                formValidationError.classList.remove('hidden');
                                formValidationError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                            return;
                        }

                        // Hide error box and proceed
                        if (formValidationError) formValidationError.classList.add('hidden');
                        
                        proceedButton.disabled = true;
                        if (proceedArrow) {
                            proceedArrow.classList.add('hidden');
                        }
                        if (proceedSpinner) {
                            proceedSpinner.classList.remove('hidden');
                        }
                    });
                }

                const applyButton = document.getElementById('btn-apply-voucher');
                const removeButton = document.getElementById('btn-remove-voucher');
                const promoInput = document.getElementById('promo_code');
                const promoMessage = document.getElementById('promo-message');
                const discountRow = document.getElementById('discount-row');
                const discountAmount = document.getElementById('discount-amount');
                const totalAmount = document.getElementById('total-amount');
                const promoCollapsed = document.getElementById('promo-collapsed');
                const promoExpanded = document.getElementById('promo-expanded');
                const showPromoButton = document.getElementById('btn-show-promo');

                if (showPromoButton && promoCollapsed && promoExpanded) {
                    showPromoButton.addEventListener('click', () => {
                        promoCollapsed.classList.add('hidden');
                        promoExpanded.classList.remove('hidden');
                        promoInput?.focus();
                    });
                }

                if (!applyButton || !promoInput || !promoMessage || !discountRow || !discountAmount || !totalAmount) {
                    return;
                }

                const applyUrl = applyButton.dataset.applyUrl;
                const removeUrl = applyButton.dataset.removeUrl;
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                const notify = (message, type = 'error') => {
                    if (typeof window.showToast === 'function') {
                        window.showToast(message, type);
                        return;
                    }

                    alert(message);
                };

                const showPromoMessage = (message, type) => {
                    promoMessage.textContent = message;
                    promoMessage.classList.remove('hidden', 'text-[#166534]', 'text-[#b91c1c]', 'text-[#059669]', 'text-[#dc2626]');
                    promoMessage.classList.add(type === 'success' ? 'text-[#059669]' : 'text-[#dc2626]');
                };

                const formatMoney = (symbol, amount) => `${symbol}${Number(amount || 0).toFixed(2)}`;

                const applyCoupon = async () => {
                    const code = promoInput.value.trim().toUpperCase();
                    if (!code) {
                        showPromoMessage('{{ __('Please enter a valid promo code.') }}', 'error');
                        return;
                    }

                    applyButton.disabled = true;
                    const originalLabel = applyButton.textContent;
                    applyButton.textContent = '{{ __('Applying...') }}';

                    try {
                        const response = await fetch(applyUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ code }),
                        });

                        const payload = await response.json().catch(() => ({}));
                        if (!response.ok || !payload.valid) {
                            throw new Error(payload.message || '{{ __('Invalid coupon code.') }}');
                        }

                        promoInput.value = payload.code || code;
                        discountRow.classList.remove('hidden');
                        discountAmount.textContent = '-' + formatMoney(payload.currency_symbol || '{{ $currencySymbol }}', payload.discount || 0);
                        totalAmount.textContent = formatMoney(payload.currency_symbol || '{{ $currencySymbol }}', payload.final_total || 0);
                        removeButton?.classList.remove('hidden');
                        showPromoMessage('{{ __('Promo code applied successfully.') }}', 'success');
                    } catch (error) {
                        showPromoMessage(error.message || '{{ __('Unable to apply coupon right now.') }}', 'error');
                    } finally {
                        applyButton.disabled = false;
                        applyButton.textContent = originalLabel;
                    }
                };

                const removeCoupon = async () => {
                    if (!removeUrl) {
                        return;
                    }

                    removeButton.disabled = true;

                    try {
                        const response = await fetch(removeUrl, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                        });

                        const payload = await response.json().catch(() => ({}));
                        if (!response.ok) {
                            throw new Error(payload.message || '{{ __('Unable to remove coupon.') }}');
                        }

                        promoInput.value = '';
                        discountRow.classList.add('hidden');
                        discountAmount.textContent = '-' + formatMoney(payload.currency_symbol || '{{ $currencySymbol }}', 0);
                        totalAmount.textContent = formatMoney(payload.currency_symbol || '{{ $currencySymbol }}', payload.final_total || payload.total || 0);
                        removeButton.classList.add('hidden');
                        showPromoMessage('{{ __('Promo code removed.') }}', 'success');
                    } catch (error) {
                        notify(error.message || '{{ __('Unable to remove coupon right now.') }}', 'error');
                    } finally {
                        removeButton.disabled = false;
                    }
                };

                applyButton.addEventListener('click', applyCoupon);
                promoInput.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        applyCoupon();
                    }
                });

                if (removeButton) {
                    removeButton.addEventListener('click', removeCoupon);
                }
            });
        </script>
    @endpush
</x-layouts.app>
