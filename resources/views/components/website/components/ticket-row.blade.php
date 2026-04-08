@props([
    'ticket',
    'maxQuantity' => 8,
    'selectedQuantity' => 0,
])

@php
    $ticketPrice = (float) ($ticket->final_price ?? $ticket->price ?? 0);
    $ticketCurrency = currency_symbol($ticket->currency_code ?? 'USD');
    $categoryName = trim((string) ($ticket->category_label ?? $ticket->stadiumSection?->name ?? __('Category')));
    $ticketColor = '#F97316';
    $maxQty = $ticket->available_tickets;
    $maxQty = $maxQty === null ? (int) $maxQuantity : (int) $maxQty;
    $maxQty = max(0, min(50, $maxQty));
    $minQty = ($ticket->is_singles ?? true) ? 1 : 2;
    $stepQty = ($ticket->is_singles ?? true) ? 1 : 2;
    $selectedQty = (int) $selectedQuantity;
    if ($selectedQty > $maxQty || $selectedQty < 0) {
        $selectedQty = 0;
    }

    $quantityOptions = [0];
    if ($maxQty > 0) {
        for ($qty = $minQty; $qty <= $maxQty; $qty += $stepQty) {
            $quantityOptions[] = $qty;
        }
    }
    if ($selectedQty > 0 && !in_array($selectedQty, $quantityOptions, true)) {
        $quantityOptions[] = $selectedQty;
        sort($quantityOptions);
    }

    $sectionIds = $ticket->stadiumSection->map_section_ids ?? [];
    $splitTypeRaw = strtolower(trim((string) ($ticket->split_type ?? '')));
    $splitPerk = $splitTypeRaw === 'single'
        ? __('Single')
        : ($splitTypeRaw === 'pair' ? __('Pair') : trim((string) ($ticket->split_type ?? '')));
    $singlePerk = ($ticket->is_singles ?? false) ? __('Single') : __('Pair');
    $ticketTypeText = strtolower((string) ($ticket->type ?? ''));
    $ticketTypeLabel = str_contains($ticketTypeText, 'electronic')
        ? 'E-Ticket'
        : (str_contains($ticketTypeText, 'mobile')
            ? 'M-Ticket'
            : (str_contains($ticketTypeText, 'physical') ? 'Physical Ticket' : ''));
    $ticketTypeFilterValue = strtolower($ticketTypeLabel);
    $perks = collect([$splitPerk, $singlePerk])->filter()->unique()->values();
    $perksData = $perks->map(fn($perk) => strtolower((string) $perk))->implode('|');
@endphp

<div
    id="tribe-ticket-{{ $ticket->id }}"
    class="tribe-ticket ticket-row rounded-xl border border-[#d5d7dd] bg-white p-3 shadow-sm transition-all duration-300 hover:border-[#5E45B0] hover:shadow-[0_10px_24px_rgba(25,28,30,0.12)]"
    style="border-left-width: 4px; border-left-color: {{ $ticketColor }};"
    data-ticket-id="{{ $ticket->id }}"
    data-ticket-name="{{ $categoryName }}"
    data-ticket-price="{{ number_format($ticketPrice, 2, '.', '') }}"
    data-ticket-currency="{{ $ticketCurrency }}"
    data-ticket-quantity="{{ $selectedQty }}"
    data-min="{{ $minQty }}"
    data-step="{{ $stepQty }}"
    data-max="{{ $maxQty }}"
    data-color="{{ $ticketColor }}"
    data-category="{{ $categoryName }}"
    data-category-name="{{ strtolower($categoryName) }}"
    data-amount="{{ $maxQty }}"
    data-price="{{ number_format($ticketPrice, 2, '.', '') }}"
    data-perks="{{ $perksData }}"
    data-ticket-type="{{ $ticketTypeFilterValue }}"
    data-section-ids='@json($sectionIds)'
>
    <div class="tribe-ticket__content">
        <div class="top-on-ticket flex items-start justify-between gap-3">
            <div class="lf-top-on-ticket text-sm font-extrabold text-[#191c1e] md:text-base">{{ $categoryName }}</div>
            <div class="rg-top-on-ticket shrink-0 rounded-full bg-[#f6f8fb] px-2 py-1 text-xs font-semibold text-[#5a5f66]">
                {{ $maxQty > 0 ? $maxQty . ' ' . __('tickets') : __('Sold out') }}
            </div>
        </div>

        <div class="cred-ch-tiket mt-3 flex flex-col gap-3 border-t border-[#edf0f3] pt-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="price-ticket-instock">
                <span class="text-2xl font-black text-[#191c1e]">{{ $ticketCurrency }}{{ number_format($ticketPrice, 2) }}</span>
            </div>

            <div class="form-ticket flex flex-wrap items-center justify-end gap-2">
                <div class="quantity">
                    <select
                        class="ticket-qty-select rounded-lg border border-[#d5d7dd] bg-white px-2 py-2 text-sm font-bold text-[#191c1e]"
                        @disabled($maxQty <= 0)
                    >
                        @foreach($quantityOptions as $option)
                            <option value="{{ $option }}" @selected($option === $selectedQty)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>

                <button
                    type="button"
                    class="ticket-buy-now-btn rounded-lg bg-[#5E45B0] px-4 py-2 text-sm font-black uppercase tracking-[0.08em] text-white transition hover:brightness-95 disabled:cursor-not-allowed disabled:opacity-40"
                    @disabled($maxQty <= 0)
                >
                    {{ __('BUY NOW') }}
                </button>
            </div>
        </div>

        @if($perks->isNotEmpty() || $ticketTypeLabel !== '')
            <div class="down-perks mt-3 flex flex-wrap items-center gap-1.5 border-t border-[#edf0f3] pt-3">
                @foreach($perks as $perk)
                    <span class="inline-flex items-center rounded-full bg-[#eef1f4] px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.08em] text-[#374151]">{{ $perk }}</span>
                @endforeach
                @if($ticketTypeLabel !== '')
                    <span class="inline-flex items-center rounded-full border border-[#fed7aa] bg-[#fff7ed] px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.08em] text-[#9a3412]">{{ $ticketTypeLabel }}</span>
                @endif
            </div>
        @endif
    </div>
</div>
