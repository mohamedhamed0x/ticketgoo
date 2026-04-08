<div class="sticky-order-summary sticky top-[160px] z-30 rounded-2xl border border-[#d5d7dd] bg-white p-6 shadow-[0_12px_28px_rgba(25,28,30,0.08)] transition-all duration-300 lg:top-[180px]">
    <h3 class="mb-4 border-b border-[#dfe2e7] pb-4 font-['Plus_Jakarta_Sans'] text-xl font-black italic text-[#191c1e]">{{ __('Order Summary') }}</h3>
    
    <!-- Empty State -->
    <div id="summary-empty-state" class="py-8 text-center text-[#6a6f77]">
        <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
        <p>{{ __('Select tickets to see your summary.') }}</p>
    </div>

    <!-- Selected Tickets List (Populated via JS) -->
    <div id="summary-selected-tickets" class="hidden space-y-4 mb-4 max-h-[40vh] overflow-y-auto custom-scrollbar">
        <!-- Rendered by JS -->
    </div>

    <!-- Subtotal -->
    <div id="summary-total-section" class="mt-4 hidden border-t border-[#dfe2e7] pt-4">
        <div class="mb-2 flex items-center justify-between text-[#44474d]">
            <span>{{ __('Subtotal') }}</span>
            <span id="summary-subtotal" class="font-bold text-[#191c1e]">$0.00</span>
        </div>
        <div class="mb-4 flex items-center justify-between text-sm text-[#44474d]">
            <span>{{ __('Fees') }} (<span id="summary-fee-percent">0</span>%)</span>
            <span id="summary-fees">$0.00</span>
        </div>
        
        <div class="mt-4 flex items-center justify-between border-t border-[#dfe2e7] pt-4">
            <span class="text-lg font-bold text-[#191c1e]">{{ __('Total') }}</span>
            <span id="summary-total" class="font-['Plus_Jakarta_Sans'] text-2xl font-black text-[#191c1e]">$0.00</span>
        </div>

        <button type="button" id="btn-continue-checkout" class="group mt-6 flex w-full items-center justify-center gap-2 rounded-lg bg-[#F97316] px-6 py-3 font-bold text-black shadow-[0_0_16px_rgba(29,78,216,0.28)] transition-colors duration-300 hover:brightness-95 disabled:cursor-not-allowed disabled:opacity-50">
            {{ __('Continue to Details') }}
            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </button>
        <div class="mt-3 text-center">
            <span class="flex items-center justify-center gap-1 text-xs text-[#6a6f77]">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                {{ __('100% Secure Checkout') }}
            </span>
        </div>
    </div>
</div>
