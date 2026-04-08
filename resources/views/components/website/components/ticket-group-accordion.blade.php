@props([
    'groupName' => 'Category Group',
    'tickets' => [],
    'color' => '#FFD700',
    'expanded' => true,
    'firstTicketId' => null,
])

<div {{ $attributes->merge(['class' => 'ticket-group-accordion mb-4 overflow-hidden rounded-2xl border border-[#d5d7dd] bg-white shadow-[0_10px_24px_rgba(25,28,30,0.06)']) }}>
    <!-- Accordion Header -->
    <button type="button" class="accordion-trigger flex w-full items-center justify-between px-6 py-4 transition-colors duration-300 hover:bg-[#ffffff]" aria-expanded="{{ $expanded ? 'true' : 'false' }}">
        <div class="flex items-center gap-4">
            <div class="w-4 h-4 rounded-full shadow-inner" style="background-color: {{ $color }}; box-shadow: 0 0 8px {{ $color }}60;"></div>
            <h3 class="font-['Plus_Jakarta_Sans'] text-xl font-black italic text-[#191c1e]">{{ $groupName }}</h3>
            <span class="ml-2 rounded-full border border-[#d5d7dd] bg-[#ffffff] px-2 py-0.5 text-sm text-[#44474d]">
                {{ count($tickets) }} {{ __('Tickets') }}
            </span>
        </div>
        <div class="accordion-icon text-[#6a6f77] transition-transform duration-300 {{ $expanded ? 'rotate-180' : '' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>
    </button>

    <!-- Accordion Content (CSS Grid transition handled in app.css or JS) -->
    <div class="accordion-content transition-[grid-template-rows,padding] duration-300 ease-in-out grid {{ $expanded ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]' }}">
        <div class="overflow-hidden">
            <div class="p-4 pt-0 space-y-3">
                @forelse($tickets as $ticket)
                    <x-website.components.ticket-row :ticket="$ticket" />
                @empty
                    <div class="py-6 text-center text-[#6a6f77]">
                        <p>{{ __('No tickets available in this category.') }}</p>
                    </div>
                @endforelse

                @if(count($tickets) > 0)
                    <button
                        type="button"
                        class="category-checkout-btn mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#F97316] px-4 py-2.5 text-sm font-extrabold uppercase tracking-[0.08em] text-black transition hover:brightness-95"
                        data-first-ticket-id="{{ $firstTicketId }}"
                    >
                        {{ __('Book This Category') }}
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
