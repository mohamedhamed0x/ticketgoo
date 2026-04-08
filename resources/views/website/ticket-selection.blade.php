<x-layouts.app>
    @section('title', $event->name . ' - ' . __('Ticket Selection'))
    @section('meta_description', __('Select your tickets for ') . $event->name)

    @php
        $hasSvgMap = !empty($event->stadium?->map?->svg_url);
        $hasMapImage = !empty($event->stadium?->map_image);
        $tickets = $event->tickets
            ->sortBy(fn($ticket) => (float) ($ticket->final_price ?? $ticket->price ?? 0))
            ->values();
        $categoryLabelForTicket = function ($ticket): string {
            return trim((string) ($ticket->category_label ?? $ticket->stadiumSection?->name ?? __('Category')));
        };
        $categoryOptions = $tickets
            ->map(fn($ticket) => $categoryLabelForTicket($ticket))
            ->filter()
            ->unique()
            ->values();
        $typeLabelForTicket = function ($ticket): string {
            $ticketType = strtolower((string) ($ticket->type ?? ''));

            if (str_contains($ticketType, 'electronic')) {
                return 'E-Ticket';
            }

            if (str_contains($ticketType, 'mobile')) {
                return 'M-Ticket';
            }

            if (str_contains($ticketType, 'physical')) {
                return 'Physical Ticket';
            }

            return '';
        };
        $ticketTypeOptions = $tickets
            ->map(fn($ticket) => $typeLabelForTicket($ticket))
            ->filter()
            ->unique()
            ->values();

        $eventInformation = '';
        if (method_exists($event, 'getTranslation')) {
            $eventInformation = (string) (
                $event->getTranslation('about_event', app()->getLocale(), false)
                ?: $event->getTranslation('about_event', 'en', false)
                ?: ''
            );
        } else {
            $eventInformation = (string) ($event->about_event ?? '');
        }
        $contactInfoUrl = \Illuminate\Support\Facades\Route::has('ticket.contact-info')
            ? route('ticket.contact-info', $event)
            : route('home');
        $cartAddUrl = \Illuminate\Support\Facades\Route::has('cart.add')
            ? route('cart.add')
            : '';
    @endphp

    <!-- Cinematic Event Header -->
    <div style="padding-top:48px;">
        <x-website.components.event-header :event="$event" />
    </div>

    <!-- Step Indicator -->
    <x-website.components.step-indicator :currentStep="1" />

    <main class="ticket-selection-main bg-[#ffffff]">
        <div class="container mx-auto px-4">
            <form action="{{ $contactInfoUrl }}" method="GET" id="checkout-form" data-contact-url="{{ $contactInfoUrl }}" data-cart-url="{{ $cartAddUrl }}" class="hidden">
                <div id="hidden-ticket-inputs"></div>
            </form>

            <!-- Full width: Map + Category Listing side-by-side -->
            <section class="reveal-item rounded-2xl border border-[#d5d7dd] bg-white p-4 shadow-[0_10px_24px_rgba(25,28,30,0.08)] md:p-6 mt-8 lg:mt-12">
                <div class="grid items-start gap-8 xl:gap-10 lg:grid-cols-[minmax(0,1fr)_400px]">

                    <!-- Stadium Map Column -->
                    <div class="w-full">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="font-['Plus_Jakarta_Sans'] text-xl font-black italic text-[#191c1e] md:text-2xl">{{ __('Stadium Map') }}</h3>
                            @if($hasSvgMap)
                                <button type="button" id="btn-zoom-reset" class="flex items-center gap-1 text-sm font-semibold text-[#191c1e] hover:underline">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"></path></svg>
                                    {{ __('Reset View') }}
                                </button>
                            @endif
                        </div>

                        <div class="relative w-full aspect-[4/3] md:aspect-[5/2] bg-[#eef1f4] rounded-lg overflow-hidden border border-[#d5d7dd] shadow-inner touch-pan-x touch-pan-y" id="stadium-map-container">
                            @if($hasSvgMap)
                                <div id="stadium-svg-wrapper" class="w-full h-full cursor-grab active:cursor-grabbing origin-center transition-transform duration-200">
                                    <object data="{{ url($event->stadium->map->svg_url) }}" type="image/svg+xml" class="w-full h-full object-contain stadium-svg pointer-events-none" id="stadium-svg" aria-label="{{ __('Stadium Map') }}"></object>
                                </div>
                                <div id="map-tooltip" class="absolute hidden opacity-0 bg-white/95 backdrop-blur-md border border-[#d5d7dd] text-[#191c1e] text-sm font-bold px-3 py-1.5 rounded shadow-[0_10px_24px_rgba(25,28,30,0.12)] pointer-events-none z-50 transition-opacity duration-200 -translate-x-1/2 -translate-y-full mt-[-8px]">
                                    <span class="tooltip-text"></span>
                                    <div class="absolute bottom-[-5px] left-1/2 -translate-x-1/2 w-0 h-0 border-l-[5px] border-l-transparent border-r-[5px] border-r-transparent border-t-[5px] border-t-[#d5d7dd]"></div>
                                </div>
                            @elseif($hasMapImage)
                                <img src="{{ url($event->stadium->map_image) }}" alt="{{ __('Stadium Map') }}" class="w-full h-full object-contain">
                            @else
                                <div class="absolute inset-0 flex flex-col items-center justify-center text-[#6a6f77]">
                                    <svg class="w-16 h-16 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-lg font-semibold">{{ __('Map not available') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Categories Column -->
                    <div class="sami-bilet ticket-filters-panel">
                        <div class="block-filer-ticket rounded-md border border-[#d5d7dd] bg-white p-2 shadow-sm">
                            <div class="grid gap-3">
                                <div class="bl-for-filter space-y-1">
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.1em] text-[#6a6f77]">{{ __('Category') }}</p>
                                    <select id="category-filter-select" class="w-full rounded-lg border border-[#d5d7dd] bg-white px-3 py-2 text-xs font-semibold text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]">
                                        <option value="">{{ __('All Categories') }}</option>
                                        @foreach($categoryOptions as $categoryName)
                                            <option value="{{ \Illuminate\Support\Str::lower((string) $categoryName) }}">{{ $categoryName }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="bl-for-filter space-y-1">
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.1em] text-[#6a6f77]">{{ __('Ticket Type') }}</p>
                                    <select id="ticket-type-filter-select" class="w-full rounded-lg border border-[#d5d7dd] bg-white px-3 py-2 text-xs font-semibold text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]">
                                        <option value="">{{ __('All Ticket Types') }}</option>
                                        @foreach($ticketTypeOptions as $ticketType)
                                            <option value="{{ \Illuminate\Support\Str::lower((string) $ticketType) }}">{{ $ticketType }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="bl-for-filter space-y-1">
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.1em] text-[#6a6f77]">{{ __('Perks') }}</p>
                                    <div class="bl-psevdo-select bl-checkbox rounded border border-[#d5d7dd] bg-white p-1.5">
                                        <label class="oncheckbox flex cursor-pointer items-center gap-1.5 rounded px-1 py-0.5 text-xs text-[#191c1e] hover:bg-[#f6f8fb]">
                                            <input type="checkbox" class="perks-filter-checkbox h-3 w-3 rounded border-[#d5d7dd]" value="pair">
                                            <span>{{ __('Pair') }}</span>
                                        </label>
                                        <label class="oncheckbox flex cursor-pointer items-center gap-1.5 rounded px-1 py-0.5 text-xs text-[#191c1e] hover:bg-[#f6f8fb]">
                                            <input type="checkbox" class="perks-filter-checkbox h-3 w-3 rounded border-[#d5d7dd]" value="single">
                                            <span>{{ __('Single') }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="after-filter mt-0 flex items-center justify-between rounded-lg border border-[#d5d7dd] bg-white px-2 py-1.5">
                            <div class="lf-after-filter text-xs font-bold text-[#191c1e]">
                                <span id="ticket-listings-count">{{ $tickets->count() }}</span> {{ __('listings') }}
                            </div>
                            <button type="button" id="sort-price-toggle" data-sort-direction="asc" class="rg-after-filter top inline-flex items-center gap-1 rounded-md px-1.5 py-0.5 text-xs font-semibold text-[#5E45B0] transition hover:bg-[#f6f8fb]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="16" viewBox="0 0 16 20" fill="none">
                                    <path d="M4.404 10.6538V3.373L1.56925 6.20775L0.5 5.15375L5.15375 0.5L9.80775 5.15375L8.7385 6.20775L5.90375 3.373V10.6538H4.404ZM10.8365 19.5L6.18275 14.8462L7.252 13.7923L10.0865 16.627V9.34625H11.5865V16.627L14.4212 13.7923L15.4902 14.8462L10.8365 19.5Z" fill="currentColor"></path>
                                </svg>
                                <span>{{ __('Sort by price') }}</span>
                            </button>
                        </div>

                        <div id="ticket-listings" class="mt-2 max-h-[72vh] flex flex-col gap-1.5 overflow-y-auto pr-1">
                            @forelse($tickets as $ticket)
                                <x-website.components.ticket-row :ticket="$ticket" :selectedQuantity="(int) ($cart[$ticket->id] ?? 0)" />
                            @empty
                                <div class="rounded-xl border border-[#d5d7dd] bg-white p-8 text-center shadow-[0_10px_24px_rgba(25,28,30,0.08)]">
                                    <svg class="mx-auto mb-4 h-16 w-16 text-[#6a6f77]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                    <h4 class="mb-2 font-['Plus_Jakarta_Sans'] text-xl font-black italic text-[#191c1e]">{{ __('Sold Out') }}</h4>
                                    <p class="text-[#44474d]">{{ __('There are currently no tickets available for this event.') }}</p>
                                    <a href="{{ route('home') }}" class="mt-6 inline-block rounded-lg border border-[#d5d7dd] bg-[#ffffff] px-6 py-2 text-[#191c1e] transition-colors hover:border-[#191c1e]">{{ __('Browse Other Events') }}</a>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            <section class="reveal-item mt-8 rounded-2xl border border-[#d5d7dd] bg-white p-5 shadow-[0_10px_24px_rgba(25,28,30,0.08)] md:p-7">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h3 class="font-['Plus_Jakarta_Sans'] text-xl font-black italic text-[#191c1e] md:text-2xl">{{ __('Event Information') }}</h3>
                </div>
                @if(trim(strip_tags($eventInformation)) !== '')
                    <div class="prose prose-sm max-w-none text-[#374151] sm:prose-base">
                        {!! $eventInformation !!}
                    </div>
                @else
                    <p class="rounded-lg border border-dashed border-[#d5d7dd] bg-[#f8faff] px-4 py-3 text-sm text-[#4b5563]">
                        {{ __('No event details added yet. Admin can add this section from Dashboard -> Events -> About Event.') }}
                    </p>
                @endif
            </section>
        </div>
    </main>

    <!-- Floating Bottom Checkout Bar -->
    <div id="floating-checkout-bar" class="fixed bottom-0 left-0 right-0 z-50 translate-y-full transition-transform duration-300 ease-out">
        <div class="border-t border-[#d5d7dd] bg-white/95 backdrop-blur-lg shadow-[0_-8px_28px_rgba(25,28,30,0.12)]">
            <div class="container mx-auto flex items-center justify-between gap-4 px-6 py-4">
                <div class="flex items-center gap-4">
                    <div id="floating-cart-count" class="flex h-10 w-10 items-center justify-center rounded-full bg-[#F97316] text-sm font-black text-black">0</div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#6a6f77]">{{ __('Selected Tickets') }}</p>
                        <p id="floating-cart-total" class="font-['Plus_Jakarta_Sans'] text-xl font-black text-[#191c1e]">$0.00</p>
                    </div>
                </div>
                <button type="button" id="btn-continue-checkout" class="group flex items-center gap-2 rounded-xl bg-[#F97316] px-8 py-3.5 font-bold text-black shadow-lg transition-all duration-300 hover:brightness-95 hover:shadow-xl disabled:cursor-not-allowed disabled:opacity-50">
                    {{ __('Continue to Checkout') }}
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        {{-- Ticket Selection logic is handled by ticket-selection.js --}}
    @endpush
</x-layouts.app>
