<div class="w-full bg-[var(--color-bg-surface-2)] border-y border-[var(--color-glass-border)] py-8 overflow-hidden group/strip reveal-item">
    <div class="relative flex overflow-hidden group-hover/strip:[--play-state:paused]">
        <div class="flex items-center gap-12 whitespace-nowrap animate-[scroll-logos_30s_linear_infinite]" style="animation-play-state: var(--play-state, running);">
            @foreach($leagues as $league)
                <a href="{{ route('matches.index', ['league' => $league->slug ?? $league->id]) }}" class="flex flex-col items-center gap-3 transition-all hover:scale-110 group/item flex-shrink-0">
                    <div class="w-16 h-16 rounded-full bg-[var(--color-bg-primary)] border border-[var(--color-glass-border)] flex items-center justify-center p-3 shadow-sm group-hover/item:shadow-[var(--shadow-glow)] group-hover/item:border-[var(--color-accent-primary)] transition-all">
                        <img src="{{ $league->image ? url($league->image) : asset('website-assets/assets/images/ball.png') }}" alt="{{ $league->name }}" class="w-10 h-10 object-contain grayscale opacity-60 group-hover/item:grayscale-0 group-hover/item:opacity-100 transition-all duration-300">
                    </div>
                    <span class="text-xs font-bold text-[var(--color-text-secondary)] group-hover/item:text-[var(--color-text-primary)] transition-colors uppercase tracking-wider">{{ $league->name }}</span>
                </a>
            @endforeach
            <!-- Clone for infinite scroll -->
            @foreach($leagues as $league)
                <a href="{{ route('matches.index', ['league' => $league->slug ?? $league->id]) }}" class="flex flex-col items-center gap-3 transition-all hover:scale-110 group/item flex-shrink-0" aria-hidden="true" tabindex="-1">
                    <div class="w-16 h-16 rounded-full bg-[var(--color-bg-primary)] border border-[var(--color-glass-border)] flex items-center justify-center p-3 shadow-sm group-hover/item:shadow-[var(--shadow-glow)] group-hover/item:border-[var(--color-accent-primary)] transition-all">
                        <img src="{{ $league->image ? url($league->image) : asset('website-assets/assets/images/ball.png') }}" alt="{{ $league->name }}" class="w-10 h-10 object-contain grayscale opacity-60 group-hover/item:grayscale-0 group-hover/item:opacity-100 transition-all duration-300">
                    </div>
                    <span class="text-xs font-bold text-[var(--color-text-secondary)] group-hover/item:text-[var(--color-text-primary)] transition-colors uppercase tracking-wider">{{ $league->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

