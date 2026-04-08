@props(['currentStep' => 1])

<div class="step-indicator w-full sticky z-40 border-b border-[#d5d7dd] bg-white py-4 shadow-sm reveal-item" style="top: var(--site-nav-offset);">
    <div class="container mx-auto px-4">
        <div class="step-indicator__track flex items-center justify-center max-w-3xl mx-auto overflow-x-hidden">
            <!-- Step 1: Tickets -->
            <div class="flex flex-col items-center relative z-10 flex-1">
                <div class="mb-2 flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold transition-colors duration-300 md:h-10 md:w-10 md:text-base {{ $currentStep >= 1 ? 'bg-[#F97316] text-black shadow-[0_0_16px_rgba(29,78,216,0.32)]' : 'bg-[#ffffff] border border-[#d5d7dd] text-[#6a6f77]' }}">
                    {!! $currentStep > 1 ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>' : '1' !!}
                </div>
                <span class="text-xs font-bold md:text-sm {{ $currentStep >= 1 ? 'text-[#191c1e]' : 'text-[#6a6f77]' }}">{{ __('Tickets') }}</span>
            </div>

            <!-- Divider 1 -->
            <div class="flex-1 h-[2px] mx-0 sm:-mx-4 md:-mx-8 relative -top-3">
                <div class="absolute inset-0 bg-[#dfe2e7]"></div>
                <div class="absolute inset-y-0 left-0 bg-[#F97316] transition-all duration-700 ease-out" style="width: {{ $currentStep >= 2 ? '100%' : '0%' }}; box-shadow: 0 0 10px rgba(29,78,216,0.32);"></div>
            </div>

            <!-- Step 2: Details -->
            <div class="flex flex-col items-center relative z-10 flex-1">
                <div class="mb-2 flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold transition-colors duration-300 md:h-10 md:w-10 md:text-base {{ $currentStep >= 2 ? 'bg-[#F97316] text-black shadow-[0_0_16px_rgba(29,78,216,0.32)]' : 'bg-[#ffffff] border border-[#d5d7dd] text-[#6a6f77]' }}">
                    {!! $currentStep > 2 ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>' : '2' !!}
                </div>
                <span class="text-xs font-bold md:text-sm {{ $currentStep >= 2 ? 'text-[#191c1e]' : 'text-[#6a6f77]' }}">{{ __('Details') }}</span>
            </div>

            <!-- Divider 2 -->
            <div class="flex-1 h-[2px] mx-0 sm:-mx-4 md:-mx-8 relative -top-3">
                <div class="absolute inset-0 bg-[#dfe2e7]"></div>
                <div class="absolute inset-y-0 left-0 bg-[#F97316] transition-all duration-700 ease-out" style="width: {{ $currentStep >= 3 ? '100%' : '0%' }}; box-shadow: 0 0 10px rgba(29,78,216,0.32);"></div>
            </div>

            <!-- Step 3: Payment -->
            <div class="flex flex-col items-center relative z-10 flex-1">
                <div class="mb-2 flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold transition-colors duration-300 md:h-10 md:w-10 md:text-base {{ $currentStep >= 3 ? 'bg-[#F97316] text-black shadow-[0_0_16px_rgba(29,78,216,0.32)]' : 'bg-[#ffffff] border border-[#d5d7dd] text-[#6a6f77]' }}">
                    3
                </div>
                <span class="text-xs font-bold md:text-sm {{ $currentStep >= 3 ? 'text-[#191c1e]' : 'text-[#6a6f77]' }}">{{ __('Payment') }}</span>
            </div>
        </div>
    </div>
</div>
