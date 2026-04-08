<div class="carousel-wrapper relative w-full group">
    <!-- Track -->
    <div class="carousel-track flex overflow-x-auto snap-x snap-mandatory gap-4 pb-6 scroll-smooth hide-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0" data-carousel-track>
        {{ $slot }}
    </div>

    <!-- Navigation -->
    <button class="carousel-nav-btn absolute left-0 top-1/2 -translate-y-1/2 -ml-5 w-10 h-10 rounded-full bg-[var(--color-glass-bg)] border border-[var(--color-glass-border)] flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity disabled:opacity-0 hidden sm:flex shadow-lg z-10 hover:bg-[var(--color-glass-bg-hover)]" aria-label="Previous" data-carousel-prev>
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </button>
    <button class="carousel-nav-btn absolute right-0 top-1/2 -translate-y-1/2 -mr-5 w-10 h-10 rounded-full bg-[var(--color-glass-bg)] border border-[var(--color-glass-border)] flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity disabled:opacity-0 hidden sm:flex shadow-lg z-10 hover:bg-[var(--color-glass-bg-hover)]" aria-label="Next" data-carousel-next>
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
    </button>
</div>
