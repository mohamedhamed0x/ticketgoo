@props([
    'image' => '',
    'title' => '',
    'meta' => '',
    'dateLabel' => '',
    'timeLabel' => '',
    'leagueName' => '',
    'location' => '',
    'team1Image' => null,
    'team2Image' => null,
    'team1Name' => null,
    'team2Name' => null,
    'homeCode' => null,
    'awayCode' => null,
    'badge' => 'Available',
    'badgeType' => 'available',
    'price' => '$120',
    'cta' => 'Book Now',
    'href' => '#',
])

@php
    $badgeClasses = [
        'available' => 'bg-[#F97316] text-black',
        'sold' => 'bg-[var(--color-accent-secondary)] text-white',
        'hot' => 'bg-[#FF6B00] text-white',
        'popular' => 'bg-[#1D4ED8] text-white',
        'demand' => 'bg-[#0f766e] text-white',
        'low' => 'bg-[#ffedd5] text-[#9a3412]',
    ];

    $badgeClass = $badgeClasses[$badgeType] ?? $badgeClasses['available'];
@endphp

<article class="group relative min-h-[320px] overflow-hidden rounded-2xl border border-[#c5c6cd]/80 bg-[#ffffff] shadow-[0_12px_32px_rgba(25,28,30,0.1)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_20px_44px_rgba(25,28,30,0.16)]">
    <div class="space-y-4 p-5">
        <div class="flex items-center gap-3">
            <span class="rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] {{ $badgeClass }}">{{ $badge }}</span>
        </div>

        <div class="rounded-2xl border border-[#d5d7dd] bg-[#f8fafc] px-4 py-4">
            <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-3">
                <div class="flex flex-col items-center gap-2 text-center">
                    <img src="{{ $team1Image ?: asset('website-assets/assets/images/logo.png') }}" alt="{{ $team1Name ?: __('Home Team') }}" class="h-16 w-16 rounded-full border border-[#d5d7dd] bg-white object-contain p-1.5">
                    <span class="line-clamp-2 text-sm font-black text-[#191c1e]">{{ $team1Name ?: $homeCode ?: __('Home') }}</span>
                </div>

                <div class="flex flex-col items-center gap-2">
                    <span class="rounded-full border border-[#93c5fd] bg-[#dbeafe] px-3.5 py-2 text-[12px] font-black uppercase tracking-[0.1em] text-[#1e3a8a]">{{ $dateLabel ?: $meta }}</span>
                    <span class="rounded-full bg-[#191c1e] px-4 py-1.5 text-xs font-black uppercase tracking-[0.2em] text-white">VS</span>
                    <span class="rounded-full border border-[#93c5fd] bg-[#eff6ff] px-3.5 py-2 text-[12px] font-black uppercase tracking-[0.1em] text-[#1e3a8a]">{{ $timeLabel ?: __('Time TBA') }}</span>
                </div>

                <div class="flex flex-col items-center gap-2 text-center">
                    <img src="{{ $team2Image ?: asset('website-assets/assets/images/logo.png') }}" alt="{{ $team2Name ?: __('Away Team') }}" class="h-16 w-16 rounded-full border border-[#d5d7dd] bg-white object-contain p-1.5">
                    <span class="line-clamp-2 text-sm font-black text-[#191c1e]">{{ $team2Name ?: $awayCode ?: __('Away') }}</span>
                </div>
            </div>
        </div>

        <div class="space-y-2">
            <h3 class="font-['Plus_Jakarta_Sans'] text-xl font-black leading-tight text-[#191c1e]">{{ $title }}</h3>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#bfdbfe] bg-[#eff6ff] px-3 py-1 text-[11px] font-black uppercase tracking-[0.1em] text-[#1e3a8a]">
                    <span class="material-symbols-outlined text-[14px]">emoji_events</span>
                    <span class="max-w-[150px] truncate">{{ $leagueName ?: __('League TBA') }}</span>
                </span>

                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#d5d7dd] bg-[#f8fafc] px-3 py-1 text-[11px] font-black uppercase tracking-[0.1em] text-[#4f5e80]">
                    <span class="material-symbols-outlined text-[14px]">stadium</span>
                    <span class="max-w-[150px] truncate">{{ $location ?: __('Stadium TBA') }}</span>
                </span>
            </div>
        </div>

        <div class="flex items-end justify-between gap-3">
            <a href="{{ $href }}" class="inline-flex items-center gap-2 rounded-xl bg-[#F97316] px-4 py-2.5 text-xs font-black uppercase tracking-[0.12em] text-black transition-all duration-300 hover:bg-[#ea580c]">
                <span>{{ $cta }}</span>
                <span class="material-symbols-outlined text-base">arrow_forward</span>
            </a>

            <span class="inline-flex rounded-full border border-[#bfdbfe] bg-[#dbeafe] px-4 py-2 text-sm font-black uppercase tracking-[0.08em] text-[#1e3a8a]">
                {{ __('From') }} {{ $price }}
            </span>
        </div>
    </div>

    <span class="pointer-events-none absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 bg-[#1D4ED8] transition-transform duration-500 group-hover:scale-x-100"></span>
</article>
