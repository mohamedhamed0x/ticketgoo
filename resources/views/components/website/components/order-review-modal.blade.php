<div id="order-review-modal" class="fixed inset-0 z-50 hidden flex-col items-center justify-center pt-safe pb-safe px-4" aria-modal="true" role="dialog">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-[#1E3A8A]/75 backdrop-blur-md transition-opacity opacity-0 duration-300" id="order-review-backdrop"></div>

    <!-- Modal Content -->
    <div class="relative z-10 w-full max-w-lg bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-2xl shadow-[var(--shadow-glass)] overflow-hidden transform scale-95 opacity-0 transition-all duration-300 flex flex-col max-h-full" id="order-review-box">
        
        <!-- Header -->
        <div class="px-6 py-4 border-b border-[var(--color-glass-border)] flex items-center justify-between bg-[var(--color-bg-surface-2)]">
            <h3 class="text-xl font-bold text-[var(--color-text-primary)] font-heading">{{ __('Review Your Order') }}</h3>
            <button type="button" id="btn-close-modal" class="text-[var(--color-text-tertiary)] hover:text-[var(--color-text-primary)] transition-colors p-1 rounded-lg hover:bg-[var(--color-bg-surface-3)]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Body -->
        <div class="p-6 overflow-y-auto custom-scrollbar flex-1 relative">
            <div class="text-center mb-6">
                <p class="text-[var(--color-text-secondary)] text-sm">{{ __('You are about to be redirected to our secure payment partner to complete your purchase.') }}</p>
            </div>

            <!-- Order Lines Container (Can be populated via JS or Blade) -->
            <div class="space-y-3 mb-6" id="modal-order-lines">
                 <!-- JS injects rows here based on cart state, or blade renders it -->
            </div>

            <!-- Totals -->
            <div class="border-t border-[var(--color-glass-border)] pt-4 space-y-2">
                <div class="flex justify-between text-sm text-[var(--color-text-secondary)]">
                    <span>{{ __('Subtotal') }}</span>
                    <span id="modal-subtotal" class="text-[var(--color-text-primary)] font-medium">$0.00</span>
                </div>
                <div class="flex justify-between text-sm text-[var(--color-text-secondary)]">
                    <span>{{ __('Taxes & Fees') }}</span>
                    <span id="modal-fees" class="text-[var(--color-text-primary)] font-medium">$0.00</span>
                </div>
                <div class="flex justify-between pt-4 mt-2 border-t border-[var(--color-glass-border)] items-end">
                    <span class="text-lg font-bold text-[var(--color-text-primary)]">{{ __('Total Due') }}</span>
                    <span id="modal-total" class="text-3xl font-bold font-heading text-[var(--color-accent-primary)] drop-shadow-[var(--shadow-glow)]">$0.00</span>
                </div>
            </div>
            
            <!-- Security Badge -->
            <div class="mt-6 bg-[var(--color-success)]/10 border border-[var(--color-success)]/20 rounded-xl p-3 flex items-start gap-3">
                <svg class="w-5 h-5 text-[var(--color-success)] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                <div class="text-xs text-[var(--color-success)]">
                    <p class="font-bold">{{ __('Secure Payment') }}</p>
                    <p class="opacity-80">{{ __('Your payment information will be securely processed by Stripe. We do not store your credit card details.') }}</p>
                </div>
            </div>
        </div>

        <!-- Footer CTA -->
        <div class="p-6 border-t border-[var(--color-glass-border)] bg-[var(--color-bg-surface-2)]">
            <button type="button" id="btn-confirm-pay" class="w-full relative flex items-center justify-center bg-[var(--color-accent-primary)] hover:bg-[var(--color-accent-hover)] text-black font-bold py-4 rounded-xl transition-all duration-300 shadow-[var(--shadow-glow)] group overflow-hidden">
                <span class="relative z-10 flex items-center gap-2">
                    {{ __('Confirm & Pay') }}
                    <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </span>
                <!-- Shimmer effect -->
                <div class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/40 to-transparent group-hover:animate-shimmer z-0"></div>
                <svg class="w-6 h-6 hidden animate-spin btn-spinner relative z-10" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </button>
        </div>
    </div>
</div>
