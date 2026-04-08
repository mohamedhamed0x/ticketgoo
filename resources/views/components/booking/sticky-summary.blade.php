@props(['title', 'price', 'totalTickets', 'buttonText' => 'Proceed to Checkout', 'buttonAction' => ''])

<div class="sticky bottom-0 lg:bottom-auto lg:top-24 z-40 bg-[rgba(10,10,11,0.85)] backdrop-blur-xl border-t lg:border border-white/10 lg:rounded-[16px] p-6 lg:p-8 shadow-[0_-10px_40px_rgba(0,0,0,0.5)] lg:shadow-[0_20px_40px_-10px_rgba(0,0,0,0.8)] flex flex-col gap-6 w-full lg:w-[400px]">
    <div class="flex justify-between items-center hidden lg:flex">
        <h3 class="font-display font-bold text-xl text-white">Booking Summary</h3>
    </div>

    <div class="flex flex-col gap-4 text-sm">
        <div class="flex justify-between items-center">
            <span class="text-gray-400">Total Tickets</span>
            <span class="font-tabular font-medium text-white" x-text="totalTickets">{{ $totalTickets ?? 0 }}</span>
        </div>
        
        <!-- Slot for injecting dynamic row details like 'Category 1 x2' -->
        {{ $slot }}
        
        <div class="h-px w-full bg-white/5 my-2"></div>
        
        <div class="flex justify-between items-end">
            <span class="text-gray-400">Total</span>
            <span class="font-tabular font-bold text-3xl text-white" x-text="'$'+totalPrice.toFixed(2)">${{ number_format($price ?? 0, 2) }}</span>
        </div>
    </div>

    <!-- Ensure x-ui.button accent usage as specified -->
    <button @click="{{ $buttonAction }}" class="w-full bg-[#F97316] text-black border border-transparent hover:brightness-110 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 shadow-[0_4px_14px_0_rgba(29,78,216,0.20)] hover:shadow-[0_6px_20px_rgba(29,78,216,0.35)] text-base px-6 py-4 rounded-[12px] font-bold tracking-wide mt-2">
        {{ $buttonText }}
    </button>
</div>
