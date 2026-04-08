@php
    $isActive = $active ?? true;
    $endDate = $endDate ?? \Carbon\Carbon::now()->addDays(2)->toIso8601String();
    $discount = $discount ?? '20%';
@endphp

@if($isActive)
<div id="flash-sale-banner" class="hidden relative w-full bg-[var(--color-accent-primary)] text-black z-50 overflow-hidden transform transition-all duration-500 origin-top">
    <div class="absolute inset-0 bg-white/20 z-0 pattern-dots opacity-30"></div>
    <div class="container mx-auto px-4 py-2 relative z-10 flex flex-col md:flex-row items-center justify-center md:gap-8 text-center md:text-left text-sm md:text-base font-bold">
        <div class="flex items-center gap-2 mb-2 md:mb-0">
            <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            <span class="uppercase tracking-wider">{{ __('Flash Sale!') }}</span>
            <span>{{ __('Get') }} {{ $discount }} {{ __('off on selected events') }}</span>
        </div>
        
        <div class="flex items-center justify-center gap-3 countdown-timer bg-[var(--color-accent-secondary)] text-white px-3 py-1 rounded-md shadow-sm" data-kickoff="{{ $endDate }}">
            <span class="text-xs uppercase mr-2 opacity-80 text-white/80">{{ __('Ends In:') }}</span>
            <div class="flex items-center gap-1 font-mono text-[var(--color-accent-primary)]">
                <span data-part="days">00</span><span class="text-[0.65rem] text-white">d</span>
                <span class="text-white">:</span>
                <span data-part="hours">00</span><span class="text-[0.65rem] text-white">h</span>
                <span class="text-white">:</span>
                <span data-part="minutes">00</span><span class="text-[0.65rem] text-white">m</span>
                <span class="text-white">:</span>
                <span data-part="seconds">00</span><span class="text-[0.65rem] text-white">s</span>
            </div>
        </div>
    </div>
    
    <button id="close-flash-sale" class="absolute right-2 md:right-4 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center text-black/60 hover:text-black hover:bg-[#1D4ED8]/10 rounded-full transition-colors z-20" aria-label="{{ __('Close banner') }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
</div>
@endif
