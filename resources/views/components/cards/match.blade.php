@props(['event'])

<article class="card shrink-0 w-[280px] sm:w-[320px] rounded-[12px] bg-[#1E3A8A] border border-white/5 snap-start relative group transition-all duration-300 hover:-translate-y-[6px] hover:shadow-[0_20px_40px_-10px_rgba(0,0,0,0.8),_0_0_15px_rgba(29,78,216,0.10)] overflow-hidden">
    
    <!-- Top Meta -->
    <div class="p-4 border-b border-white/5 flex justify-between items-center relative z-10">
        <x-ui.badge color="brand">{{ $event->league->name ?? 'Tournament' }}</x-ui.badge>
        
        @if($event->is_hot)
            <x-ui.badge color="warning">Trending</x-ui.badge>
        @endif
    </div>

    <!-- Matchup Block -->
    <div class="p-6 flex items-center justify-between relative z-10 bg-gradient-to-b from-transparent to-[#111113]/50">
        <!-- Team 1 -->
        <div class="flex flex-col items-center gap-2 w-2/5 group-hover:scale-105 transition-transform duration-300">
            <x-ui.logo-circle :src="$event->team1->logo_url ?? ''" :alt="$event->team1->name ?? 'Team A'" size="lg" />
            <span class="font-display font-semibold text-sm text-center truncate w-full">{{ $event->team1->name ?? 'Team A' }}</span>
        </div>
        
        <!-- VS -->
        <div class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#1D4ED8]/70 w-1/5 text-center">
            VS
        </div>

        <!-- Team 2 -->
        <div class="flex flex-col items-center gap-2 w-2/5 group-hover:scale-105 transition-transform duration-300">
            <x-ui.logo-circle :src="$event->team2->logo_url ?? ''" :alt="$event->team2->name ?? 'Team B'" size="lg" />
            <span class="font-display font-semibold text-sm text-center truncate w-full">{{ $event->team2->name ?? 'Team B' }}</span>
        </div>
    </div>

    <!-- Details & CTA -->
    <div class="p-4 flex flex-col gap-4 relative z-10 bg-[#1E3A8A]">
        <div class="flex flex-col gap-1 text-sm text-gray-400">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>{{ $event->date ? \Carbon\Carbon::parse($event->date)->format('D, M j \· g:i A') : 'TBD' }}</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="truncate">{{ $event->stadium->name ?? 'Venue TBD' }}</span>
            </div>
        </div>
        
        <div class="flex items-center justify-between pt-4 border-t border-white/5">
            <div class="flex flex-col">
                <span class="text-xs text-gray-500">Tickets from</span>
                <span class="font-tabular text-lg font-bold text-white">${{ number_format($event->min_price ?? 0, 2) }}</span>
            </div>
            <x-ui.button variant="secondary" size="sm" :href="route('events.booking', $event->slug ?? $event->id)">
                Book Now
            </x-ui.button>
        </div>
    </div>
    
    <!-- Neon Interactive Border Overlay -->
    <div class="absolute inset-0 border border-[#1D4ED8] rounded-[12px] opacity-0 group-hover:opacity-30 transition-opacity duration-300 pointer-events-none z-20"></div>
</article>
