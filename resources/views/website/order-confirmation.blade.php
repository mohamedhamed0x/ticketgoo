<x-layouts.app>
    @section('title', __('Order Confirmed'))

    <main class="py-12 md:py-20 min-h-[80vh] flex flex-col items-center justify-center relative overflow-hidden">
        
        <!-- Glowing Background Effects -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-[var(--color-success)]/10 blur-[100px] rounded-full pointer-events-none -z-10"></div>
        
        <div class="container mx-auto px-4 max-w-3xl relative z-10">
            
            <div class="bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-3xl p-8 md:p-12 shadow-[var(--shadow-glass)] text-center reveal-item">
                
                <!-- Success Checkmark Animation -->
                <div class="relative w-24 h-24 mx-auto mb-8 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[var(--color-success)]/20 rounded-full animate-ping"></div>
                    <div class="absolute inset-2 bg-[var(--color-success)]/40 rounded-full animate-pulse"></div>
                    <div class="relative z-10 w-20 h-20 bg-[var(--color-success)] text-[var(--color-bg-base)] rounded-full flex items-center justify-center shadow-[0_0_20px_rgba(34,197,94,0.5)]">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                </div>

                <h1 class="text-3xl md:text-4xl font-bold text-[var(--color-text-primary)] font-heading mb-4">{{ __('Order Confirmed!') }}</h1>
                <p class="text-[var(--color-text-secondary)] text-lg mb-2">{{ __('Thank you for your purchase, ') }} <span class="font-bold text-[var(--color-text-primary)]">{{ auth()->user()->first_name ?? __('Guest') }}</span>.</p>
                <p class="text-[var(--color-text-tertiary)] mb-8">{{ __('A confirmation email has been sent to') }} <span class="text-[var(--color-text-primary)]">{{ auth()->user()->email ?? __('your email') }}</span>.</p>

                <!-- Order Details Card -->
                <div class="bg-[var(--color-bg-surface-2)] border border-[var(--color-glass-border)] rounded-2xl p-6 text-left mb-8 shadow-inner">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 border-b border-[var(--color-glass-border)] pb-4">
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-[var(--color-text-tertiary)] mb-1">{{ __('Order Reference') }}</span>
                            <span class="text-lg font-bold text-[var(--color-text-primary)] font-mono break-all">{{ $order->reference_id ?? 'TKT-' . rand(100000, 999999) }}</span>
                        </div>
                        <div class="md:text-right">
                            <span class="block text-xs uppercase tracking-wider text-[var(--color-text-tertiary)] mb-1">{{ __('Order Date') }}</span>
                            <span class="text-base text-[var(--color-text-primary)]">{{ now()->format('M d, Y &bull; H:i A') }}</span>
                        </div>
                    </div>

                    <!-- Event Snippet -->
                    <div class="flex items-start gap-4 mb-6">
                        @if(isset($order) && $order->event)
                            <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0 border border-[var(--color-glass-border)] bg-[var(--color-bg-surface-3)]">
                                <img src="{{ $order->event->cover_image ?? asset('website-assets/images/default-stadium.jpg') }}" alt="{{ $order->event->name ?? __('Match Event') }}" loading="lazy" decoding="async" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="text-[var(--color-text-primary)] font-bold text-lg leading-tight">{{ $order->event->name ?? 'Match Name' }}</h4>
                                <p class="text-sm text-[var(--color-text-secondary)] mt-1">{{ $order->event->date ?? 'TBA' }} &bull; {{ $order->event->stadium ?? 'TBD' }}</p>
                            </div>
                        @else
                            <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0 border border-[var(--color-glass-border)] bg-[var(--color-bg-surface-3)] flex items-center justify-center text-[var(--color-text-tertiary)]">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-[var(--color-text-primary)] font-bold text-lg leading-tight">{{ __('Premium Match Event') }}</h4>
                                <p class="text-sm text-[var(--color-text-secondary)] mt-1">{{ __('Check your email for full details.') }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Summary Total -->
                    <div class="flex justify-between items-center bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-xl p-4">
                        <span class="text-[var(--color-text-secondary)]">{{ __('Amount Paid') }}</span>
                        <span class="text-2xl font-bold font-heading text-[var(--color-accent-primary)] drop-shadow-[var(--shadow-glow)]">
                            ${{ number_format($order->total ?? 100.00, 2) }}
                        </span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('profile.tickets') ?? '#' }}" class="w-full sm:w-auto px-8 py-3 bg-[var(--color-accent-primary)] hover:bg-[var(--color-accent-hover)] text-black font-bold rounded-xl transition-all shadow-[var(--shadow-glow)]">
                        {{ __('View My Tickets') }}
                    </a>
                    <a href="{{ route('home') }}" class="w-full sm:w-auto px-8 py-3 bg-[var(--color-glass-bg)] hover:bg-[var(--color-bg-surface-3)] border border-[var(--color-glass-border)] text-[var(--color-text-primary)] font-bold rounded-xl transition-colors">
                        {{ __('Back to Home') }}
                    </a>
                </div>

            </div>
        </div>
    </main>
</x-layouts.app>
