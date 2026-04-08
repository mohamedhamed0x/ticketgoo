@props(['saleText' => 'Summer Sale: 20% off all matches! Use code KINETIC', 'expiresAt' => null])

<div x-data="{ 
        show: !sessionStorage.getItem('flashSaleDismissed'),
        dismiss() { 
            this.show = false; 
            sessionStorage.setItem('flashSaleDismissed', 'true'); 
        } 
    }" 
     x-show="show" 
     x-transition:leave="transition ease-in duration-300"
     x-transition:leave-start="opacity-100 transform translate-y-0"
     x-transition:leave-end="opacity-0 transform -translate-y-full"
     class="relative z-50 bg-[#F97316] text-black w-full overflow-hidden">
    
    <!-- Subtle Shimmer Animation -->
    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/40 to-transparent -translate-x-full animate-[shimmer_3s_infinite]"></div>

    <div class="px-4 sm:px-8 xl:px-16 mx-auto w-full max-w-[1920px] py-1.5 flex items-center justify-between relative z-10">
        <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            <span>{{ $saleText }}</span>
        </div>
        
        <button @click="dismiss" class="text-black/60 hover:text-black transition-colors" aria-label="Dismiss">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
</div>

<style>
@keyframes shimmer {
    100% { transform: translateX(100%); }
}
</style>
