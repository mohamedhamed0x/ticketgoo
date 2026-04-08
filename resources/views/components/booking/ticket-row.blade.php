@props(['ticket', 'cart' => []])

@php
    $currentQty = $cart[$ticket->id] ?? 0;
    $maxQty = $ticket->available_tickets ?? 4;
    $minQty = $ticket->is_singles ? 1 : 2;
    $stepQty = $ticket->is_singles ? 1 : 2;        
@endphp

<div
    class="ticket-row flex items-center justify-between p-4 rounded-[12px] bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] hover:border-[var(--color-accent-primary)] hover:bg-[var(--color-bg-surface-2)] transition-colors group mb-2"
    data-ticket-id="{{ $ticket->id }}"
    data-ticket-name="{{ $ticket->display_name ?? $ticket->name }}"
    data-ticket-price="{{ $ticket->final_price }}"
    data-ticket-currency="{{ currency_symbol($ticket->currency_code) }}"
    data-ticket-quantity="{{ (int) $currentQty }}"
    data-min="{{ $minQty }}"
    data-step="{{ $stepQty }}"
    data-max="{{ (int) $maxQty }}"
    data-section-ids='@json($ticket->stadiumSection->map_section_ids ?? [])'
    data-color="{{ $ticket->color ?? '#FFD700' }}" 
>
    <!-- This keeps JS map highlighting working -->
    <div class="category-indicator hidden" style="background-color: {{ $ticket->color ?? '#FFD700' }}"></div>
    
    <div class="ticket-info flex flex-col gap-1 w-full relative z-10">
        <div class="ticket-name flex flex-wrap items-center gap-2">
            <span class="font-display font-medium text-[var(--color-text-primary)] text-lg">{{ $ticket->display_name ?? $ticket->name }}</span>
            @if ($ticket->available_tickets !== null)
                @if ($ticket->available_tickets < 10)
                    <span class="px-2 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold">{{ __('Limited') }}</span>
                @else
                    <span class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-xs font-bold">{{ __('Available') }}</span>
                @endif
            @endif
        </div>
        
        @if ($ticket->split_type)
            <div class="split-type text-xs uppercase tracking-widest text-[var(--color-accent-primary)]">{{ $ticket->split_type }}</div>
        @endif
        @if($ticket->description)
            <div class="ticket-description text-sm text-[var(--color-text-secondary)] mt-1">{{ $ticket->description }}</div>
        @endif
        
        <span class="font-tabular text-[var(--color-text-secondary)] text-sm mt-1 price" data-raw-price="{{ $ticket->final_price }}">
            {{ currency_symbol($ticket->currency_code) }}{{ number_format($ticket->final_price, 2) }} <span class="text-xs">/ {{ __('each') }}</span>
        </span>
    </div>
    
    <div class="quantity-stepper flex items-center bg-[var(--color-bg-surface-2)] rounded-[8px] border border-[var(--color-glass-border)] p-1 relative z-20 shrink-0 ml-4 group-hover:border-[var(--color-accent-primary)] transition-colors" aria-label="{{ __('Ticket quantity controls') }}">
        <button type="button" class="qty-btn qty-decrease w-8 h-8 flex items-center justify-center text-[var(--color-text-secondary)] hover:text-[var(--color-text-primary)] disabled:opacity-30 transition-colors" aria-label="{{ __('Decrease quantity') }}">
            <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
        </button>
        
        <span class="qty-value w-8 text-center font-tabular font-bold text-[var(--color-text-primary)] select-none">{{ (int) $currentQty }}</span>
        
        <button type="button" class="qty-btn qty-increase w-8 h-8 flex items-center justify-center text-[var(--color-text-secondary)] hover:text-[var(--color-text-primary)] disabled:opacity-30 transition-colors" aria-label="{{ __('Increase quantity') }}">
            <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>
    </div>
</div>
