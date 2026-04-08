<x-layouts.app>
    @section('title', __('Order Status'))

    @php
        $processingCompleted = in_array($order->status, ['accepted', 'rejected', 'delivered']);
        $ticketsReadyCompleted = $order->status === 'delivered';
        $isRejected = $order->status === 'rejected';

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

        $selectedTickets = collect($tickets ?? []);
        $totalQuantity = (int) $selectedTickets->sum(fn ($ticket) => (int) ($ticket->quantity ?? 0));
        $subtotal = (float) ($total ?? $selectedTickets->sum(fn ($ticket) => (float) ($ticket->total_price ?? 0)));
        $discountAmount = (float) ($discount ?? 0);
        $totalDue = max(0, (float) ($finalTotal ?? ($subtotal - $discountAmount)));
        $serviceFees = (float) $selectedTickets->sum(fn ($ticket) => ((float) ($ticket->fee ?? 0)) * ((int) ($ticket->quantity ?? 0)));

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

        $currencySymbol = isset($currencyCode) && $currencyCode ? currency_symbol($currencyCode) : '$';
    @endphp

    <main class="pb-10 pt-[50px] md:pb-14">
        <div class="container mx-auto px-4">
            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-[#86efac] bg-[#f0fdf4] px-4 py-3 text-sm font-semibold text-[#166534] md:px-5 md:py-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Header --}}
            <div class="mb-8 text-center">
                <div class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full" style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);">
                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h1 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic text-[#191c1e] md:text-4xl">{{ __('Order Confirmed') }}</h1>
                <p class="mt-2 text-[#44474d]">{{ __('Order') }} #{{ $order->id }} • {{ $order->created_at->format('M d, Y') }}</p>
            </div>

            <div class="mt-8 grid gap-8 lg:mt-12 lg:grid-cols-3">
                {{-- Left Column - Order Status --}}
                <section class="space-y-6 reveal-item lg:col-span-2">
                    {{-- Status Timeline --}}
                    <div class="rounded-2xl border border-[#d5d7dd] bg-white p-5 shadow-[0_12px_28px_rgba(25,28,30,0.08)] md:p-7">
                        <div class="mb-6 flex items-center justify-between gap-3">
                            <h2 class="font-['Plus_Jakarta_Sans'] text-2xl font-black italic text-[#191c1e]">{{ __('Order Status') }}</h2>
                            @php
                                $statusColors = [
                                    'in_review' => ['bg' => '#fef3c7', 'text' => '#d97706', 'label' => 'In Review'],
                                    'accepted' => ['bg' => '#dcfce7', 'text' => '#16a34a', 'label' => 'Accepted'],
                                    'rejected' => ['bg' => '#fee2e2', 'text' => '#dc2626', 'label' => 'Rejected'],
                                    'delivered' => ['bg' => '#dbeafe', 'text' => '#2563eb', 'label' => 'Delivered'],
                                ];
                                $status = $statusColors[$order->status] ?? $statusColors['in_review'];
                            @endphp
                            <span class="rounded-full px-3 py-1 text-xs font-bold uppercase tracking-[0.1em]" style="background-color: {{ $status['bg'] }}; color: {{ $status['text'] }};">
                                {{ __($status['label']) }}
                            </span>
                        </div>

                        <div class="space-y-0">
                            {{-- Step 1: Order Confirmed --}}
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
                                    <h3 class="font-semibold text-[#191c1e]">{{ __('Order Confirmed') }}</h3>
                                    <p class="mt-1 text-sm text-[#44474d]">{{ $order->created_at->format('l, d M Y - h:i A') }}</p>
                                </div>
                            </div>

                            {{-- Step 2: Order Processing --}}
                            <div class="relative flex gap-4 pb-8">
                                <div class="flex flex-col items-center">
                                    @if($processingCompleted)
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full" style="background: linear-gradient(135deg, {{ $isRejected ? '#dc2626' : '#22c55e' }} 0%, {{ $isRejected ? '#b91c1c' : '#16a34a' }} 100%);">
                                            @if($isRejected)
                                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            @else
                                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="h-full w-0.5" style="background-color: {{ $isRejected ? '#dc2626' : '#22c55e' }};"></div>
                                    @else
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full border-2" style="border-color: #F97316; background-color: #fff7ed;">
                                            <div class="h-3 w-3 animate-pulse rounded-full" style="background-color: #F97316;"></div>
                                        </div>
                                        <div class="h-full w-0.5" style="background-color: #d5d7dd;"></div>
                                    @endif
                                </div>
                                <div class="flex-1 pb-2">
                                    <h3 class="font-semibold {{ $processingCompleted ? 'text-[#191c1e]' : 'text-[#44474d]' }}">{{ __('Order Processing') }}</h3>
                                    <p class="mt-1 text-sm text-[#44474d]">{{ __('Your tickets are booked successfully but awaiting to be released from event organizer') }}</p>
                                </div>
                            </div>

                            {{-- Step 3: Tickets Ready --}}
                            <div class="relative flex gap-4">
                                <div class="flex flex-col items-center">
                                    @if($ticketsReadyCompleted)
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full" style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);">
                                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full border-2" style="border-color: #d5d7dd; background-color: #f4f5f7;">
                                            <svg class="h-5 w-5 text-[#9ca3af]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold {{ $ticketsReadyCompleted ? 'text-[#191c1e]' : 'text-[#9ca3af]' }}">{{ __('Tickets Ready') }}</h3>
                                    <p class="mt-1 text-sm text-[#44474d]">{{ __('We will send your tickets via email when they\'re available') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Status Notes --}}
                    @if($order->statusNotes->isNotEmpty())
                        <div class="rounded-2xl border border-[#d5d7dd] bg-white p-5 shadow-[0_12px_28px_rgba(25,28,30,0.08)] md:p-7">
                            <h3 class="mb-4 font-['Plus_Jakarta_Sans'] text-lg font-bold text-[#191c1e]">{{ __('Status Updates') }}</h3>
                            <div class="space-y-3">
                                @foreach($order->statusNotes as $note)
                                    <div class="rounded-xl bg-[#f4f5f7] p-4">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-semibold text-[#191c1e]">{{ ucfirst($note->status) }}</span>
                                            <span class="text-xs text-[#6b7280]">• {{ $note->created_at->format('M d, Y h:i A') }}</span>
                                        </div>
                                        <p class="mt-1 text-sm text-[#44474d]">{{ $note->note }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Contact Details --}}
                    <div class="rounded-2xl border border-[#d5d7dd] bg-white p-5 shadow-[0_12px_28px_rgba(25,28,30,0.08)] md:p-7">
                        <h3 class="mb-4 font-['Plus_Jakarta_Sans'] text-lg font-bold text-[#191c1e]">{{ __('Contact Details') }}</h3>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#6b7280]">{{ __('Email') }}</p>
                                <p class="mt-1 text-sm text-[#191c1e]">{{ $order->email }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#6b7280]">{{ __('Phone') }}</p>
                                <p class="mt-1 text-sm text-[#191c1e]">{{ $order->phone }}</p>
                            </div>
                            @if($order->first_name || $order->last_name)
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-[#6b7280]">{{ __('Name') }}</p>
                                    <p class="mt-1 text-sm text-[#191c1e]">{{ $order->first_name }} {{ $order->last_name }}</p>
                                </div>
                            @endif
                            @if($order->address)
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-[#6b7280]">{{ __('Address') }}</p>
                                    <p class="mt-1 text-sm text-[#191c1e]">{{ $order->address }}, {{ $order->city }} {{ $order->postcode }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Terms and Conditions --}}
                    @if($order->event->terms_and_conditions)
                        <div class="rounded-2xl border border-[#d5d7dd] bg-white p-5 shadow-[0_12px_28px_rgba(25,28,30,0.08)] md:p-7">
                            <h3 class="mb-4 font-['Plus_Jakarta_Sans'] text-lg font-bold text-[#191c1e]">{{ __('Terms and Conditions') }}</h3>
                            <div class="prose prose-sm max-w-none text-[#44474d]">
                                <p>{{ $order->event->terms_and_conditions }}</p>
                            </div>
                        </div>
                    @endif
                </section>

                {{-- Right Column - Order Summary --}}
                <aside class="reveal-item lg:sticky lg:top-6 lg:self-start">
                    <div class="rounded-2xl border border-[#d5d7dd] bg-white shadow-[0_12px_28px_rgba(25,28,30,0.08)] overflow-hidden">
                        {{-- Match Info Header --}}
                        <div class="p-5" style="background: linear-gradient(135deg, #f8f9fc 0%, #eef1f6 100%);">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $team1Logo }}" alt="{{ $eventTeam1Name }}" class="h-14 w-14 rounded-full bg-white object-contain p-1 shadow-[0_4px_12px_rgba(0,0,0,0.08)] md:h-16 md:w-16">
                                    <img src="{{ $team2Logo }}" alt="{{ $eventTeam2Name }}" class="h-14 w-14 rounded-full bg-white object-contain p-1 shadow-[0_4px_12px_rgba(0,0,0,0.08)] md:h-16 md:w-16">
                                </div>
                            </div>

                            <h3 class="mt-4 text-lg font-bold" style="font-family: 'Plus Jakarta Sans', sans-serif; color: #191c1e;">
                                {{ $eventTeam1Name }} <span class="font-normal" style="color: #6a6f77;">vs</span> {{ $eventTeam2Name }}
                            </h3>

                            <p class="mt-1 text-sm" style="color: #6a6f77;">{{ $eventVenue }}</p>
                            <p class="mt-0.5 text-sm font-medium" style="color: #44474d;">{{ $eventDate }}</p>

                            {{-- Ticket Tags --}}
                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F97316] px-3 py-2 text-sm font-black text-white shadow-md">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v2a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0M9 5a3 3 0 016 0"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11v7a2 2 0 002 2h4a2 2 0 002-2v-7"/>
                                    </svg>
                                    <span>{{ $totalQuantity }}</span>
                                </span>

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

                                @if($discountAmount > 0)
                                    <div class="flex items-center justify-between" style="color: #059669;">
                                        <span>{{ __('Discount') }}</span>
                                        <span class="font-semibold">-{{ $currencySymbol }}{{ number_format($discountAmount, 2) }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="my-4 h-px" style="background: linear-gradient(to right, transparent, #e5e7eb, transparent);"></div>

                            <div class="flex items-center justify-between">
                                <span class="text-base font-bold" style="color: #191c1e;">{{ __('Final price') }}</span>
                                <span class="text-xl font-black" style="font-family: 'Plus Jakarta Sans', sans-serif; color: #191c1e;">{{ $currencySymbol }}{{ number_format($totalDue, 2) }}</span>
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

                    {{-- Help Section --}}
                    <div class="mt-4 rounded-2xl border border-[#d5d7dd] bg-white p-5 text-center">
                        <p class="text-sm text-[#44474d]">{{ __('Need help with your order?') }}</p>
                        <a href="{{ route('website.contact') }}" class="mt-2 inline-flex items-center gap-2 text-sm font-semibold" style="color: #F97316;">
                            {{ __('Contact Support') }}
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </main>
</x-layouts.app>
