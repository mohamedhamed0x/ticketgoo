<div x-data="searchOverlay()"
     @keydown.window.escape="close()"
     @open-search.window="open()">
     
    <!-- Trigger Button is located in site-header.blade.php, emitting 'open-search' event -->

    <!-- Full Screen Overlay -->
    <div x-show="isOpen" 
         style="display: none;"
         class="fixed inset-0 z-[1000] bg-[#030303]/90 backdrop-blur-xl flex flex-col pt-24 px-4 sm:px-8 xl:px-16"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4">
        
        <!-- Header / Close -->
        <button @click="close()" class="absolute top-8 right-8 text-gray-500 hover:text-[#1D4ED8] transition-colors p-2 z-50">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <!-- Huge Search Input -->
        <div class="w-full max-w-5xl mx-auto relative group">
            <input x-ref="searchInput"
                   x-model="query"
                   @input.debounce.300ms="performSearch()"
                   type="text" 
                   class="w-full bg-transparent border-b-2 border-white/20 text-4xl md:text-6xl lg:text-7xl font-display font-bold text-white placeholder-white/20 pb-4 focus:outline-none focus:border-[#1D4ED8] transition-colors"
                   placeholder="Search events, teams...">
        </div>

        <!-- Search Results Panel -->
        <div class="w-full max-w-5xl mx-auto mt-16 pb-24 overflow-y-auto h-full scrollbar-hide">
            <div x-show="isLoading" class="text-[#1D4ED8] mt-12 flex justify-center">
                <svg class="animate-spin h-10 w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </div>
            
            <div x-show="!isLoading && query.length > 2 && results.events.length === 0" class="text-gray-500 text-xl font-medium mt-12 text-center">
                No results found for "<span x-text="query" class="text-white"></span>"
            </div>

            <!-- Fake Results Demo Structure -->
            <div x-show="!isLoading && results.events.length > 0" class="flex flex-col gap-12">
                <div>
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-6">Upcoming Matches</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <template x-for="event in results.events" :key="event.id">
                            <a :href="event.url" class="group glass-panel hover:border-[#1D4ED8]/50 transition-colors p-4 flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full border border-white/10 bg-[#1E3A8A] flex items-center justify-center p-2 flex-shrink-0">
                                        <img :src="event.logo" class="w-full h-full object-contain" alt="">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-white font-display font-bold text-lg group-hover:text-[#1D4ED8] transition-colors" x-text="event.name"></span>
                                        <span class="text-gray-500 text-sm" x-text="event.date"></span>
                                    </div>
                                </div>
                                <svg class="w-5 h-5 text-gray-500 group-hover:text-[#1D4ED8] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('searchOverlay', () => ({
        isOpen: false,
        query: '',
        isLoading: false,
        results: { events: [], teams: [] },
        
        open() {
            this.isOpen = true;
            this.query = '';
            document.body.style.overflow = 'hidden';
            setTimeout(() => this.\.searchInput.focus(), 100);
        },
        
        close() {
            this.isOpen = false;
            document.body.style.overflow = '';
            this.query = '';
            this.results = { events: [], teams: [] };
        },
        
        async performSearch() {
            if (this.query.length < 3) {
                this.results = { events: [], teams: [] };
                return;
            }
            this.isLoading = true;
            
            // Mocking the Backend logic for the UI implementation purpose
            setTimeout(() => {
                this.results = {
                    events: [
                        { id: 1, name: 'Real Madrid vs Barcelona', date: 'Feb 16, 2025', logo: '/website-assets/assets/images/ball.png', url: '#' },
                        { id: 2, name: 'Arsenal vs ' + this.query, date: 'Feb 20, 2025', logo: '/website-assets/assets/images/ball.png', url: '#' }
                    ]
                };
                this.isLoading = false;
            }, 800);
        }
    }));
});
</script>
@endpush
