@props(['title', 'linkText' => 'View All', 'linkHref' => '#'])

<section class="mb-[80px] lg:mb-[120px] overflow-hidden">
    <div class="px-4 sm:px-8 xl:px-16 mx-auto w-full max-w-[1920px]">
        <header class="flex justify-between items-end mb-8">
            <h2 class="text-[32px] md:text-[40px] font-extrabold leading-none text-white">{{ $title }}</h2>
            @if($linkHref)
                <a href="{{ $linkHref }}" class="text-sm font-medium text-gray-400 hover:text-white transition-colors duration-300">{{ $linkText }}</a>
            @endif
        </header>
        
        <div class="relative group" x-data="horizontalSlider()">
            <!-- Navigation Arrow Prev (Desktop) -->
            <button @click="scrollLeft" 
                    class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 w-12 h-12 rounded-[12px] bg-[#1E40AF]/80 backdrop-blur-md border border-white/10 text-white opacity-0 group-hover:opacity-100 transition-all duration-300 hidden md:flex items-center justify-center hover:bg-[#1E3A8A] hover:border-[#1D4ED8]/30 hover:scale-105 hover:shadow-[0_0_15px_rgba(29,78,216,0.14)]" 
                    aria-label="Previous">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            
            <!-- Items Container -->
            <div x-ref="sliderContainer" class="flex overflow-x-auto gap-4 md:gap-6 pb-8 -mb-8 snap-x snap-mandatory scrollbar-hide scroll-smooth">
                {{ $slot }}
                
                <!-- Overscroll padding element to peek off-canvas items -->
                <div class="shrink-0 w-4 sm:w-8 md:w-12 pointer-events-none"></div>
            </div>

            <!-- Navigation Arrow Next (Desktop) -->
            <button @click="scrollRight" 
                    class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 w-12 h-12 rounded-[12px] bg-[#1E40AF]/80 backdrop-blur-md border border-white/10 text-white opacity-0 group-hover:opacity-100 transition-all duration-300 hidden md:flex items-center justify-center hover:bg-[#1E3A8A] hover:border-[#1D4ED8]/30 hover:scale-105 hover:shadow-[0_0_15px_rgba(29,78,216,0.14)]" 
                    aria-label="Next">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>
    </div>
</section>

@push('scripts')
@once
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('horizontalSlider', () => ({
            scrollAmount: 600,
            scrollLeft() {
                this.$refs.sliderContainer.scrollBy({ left: -this.scrollAmount, behavior: 'smooth' });
            },
            scrollRight() {
                this.$refs.sliderContainer.scrollBy({ left: this.scrollAmount, behavior: 'smooth' });
            }
        }));
    });
</script>
@endonce
@endpush
