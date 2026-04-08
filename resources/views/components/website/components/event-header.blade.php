@props(['event' => null])

@php
    $team1Name = optional(optional($event)->team1)->name ?? __('Home Team');
    $team2Name = optional(optional($event)->team2)->name ?? __('Away Team');
    $team1Logo = optional(optional($event)->team1)->image ? url($event->team1->image) : asset('website-assets/assets/images/logo.png');
    $team2Logo = optional(optional($event)->team2)->image ? url($event->team2->image) : asset('website-assets/assets/images/logo.png');

    $stadiumName = optional(optional($event)->stadium)->name ?? __('TBD Stadium');
    $coverImage = optional(optional($event)->stadium)->image ? url($event->stadium->image) : asset('website-assets/assets/images/banner.png');

    $dateLabel = __('TBA');
    if (!empty(optional($event)->full_date) && strtotime($event->full_date)) {
        $dateLabel = \Carbon\Carbon::parse($event->full_date)->format('l, d F Y - h:i A');
    } elseif (!empty(optional($event)->date)) {
        $dateLabel = $event->date;
    }
@endphp

<div class="relative w-full overflow-hidden border-b border-[#d5d7dd] bg-[#eef1f4]">
    <div class="absolute inset-0 z-0">
        <img src="{{ $coverImage }}" alt="Stadium" class="h-full w-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-t from-[#ffffff] via-[#eef1f4]/85 to-transparent"></div>
    </div>

    <div class="relative z-10 container mx-auto px-4 py-8 md:py-12">
        <div class="flex flex-col items-center justify-between gap-6 md:flex-row md:gap-12">
            <div class="flex flex-1 flex-col items-center text-center reveal-item">
                <div class="group relative mb-4 flex h-20 w-20 items-center justify-center rounded-full border border-[#d5d7dd] bg-white p-4 shadow-[0_8px_18px_rgba(25,28,30,0.08)] md:h-28 md:w-28">
                    <img src="{{ $team1Logo }}" alt="{{ $team1Name }}" class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute -inset-2 -z-10 rounded-full bg-[#F97316]/15 blur-xl transition-colors duration-500 group-hover:bg-[#F97316]/25"></div>
                </div>
                <h2 class="font-['Plus_Jakarta_Sans'] text-xl font-black italic text-[#191c1e] md:text-2xl">{{ $team1Name }}</h2>
            </div>

            <div class="flex flex-[1.5] flex-col items-center text-center reveal-item" style="transition-delay: 100ms;">
                <div class="mb-2 inline-flex items-center justify-center space-x-4">
                    <div class="h-[1px] w-8 bg-gradient-to-r from-transparent to-[#1D4ED8] md:w-16"></div>
                    <span class="font-['Plus_Jakarta_Sans'] text-2xl font-black italic text-[#191c1e] md:text-4xl">VS</span>
                    <div class="h-[1px] w-8 bg-gradient-to-l from-transparent to-[#1D4ED8] md:w-16"></div>
                </div>

                <div class="mt-4 w-full max-w-md rounded-2xl border border-[#d5d7dd] bg-white px-6 py-4 shadow-[0_10px_22px_rgba(25,28,30,0.08)]">
                    <div class="mb-2 flex items-center justify-center space-x-2 text-[#44474d]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-sm font-semibold md:text-base">{{ $dateLabel }}</span>
                    </div>
                    <div class="flex items-center justify-center space-x-2 text-[#44474d]">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="truncate text-sm font-semibold md:text-base">{{ $stadiumName }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-1 flex-col items-center text-center reveal-item" style="transition-delay: 200ms;">
                <div class="group relative mb-4 flex h-20 w-20 items-center justify-center rounded-full border border-[#d5d7dd] bg-white p-4 shadow-[0_8px_18px_rgba(25,28,30,0.08)] md:h-28 md:w-28">
                    <img src="{{ $team2Logo }}" alt="{{ $team2Name }}" class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute -inset-2 -z-10 rounded-full bg-[#F97316]/15 blur-xl transition-colors duration-500 group-hover:bg-[#F97316]/25"></div>
                </div>
                <h2 class="font-['Plus_Jakarta_Sans'] text-xl font-black italic text-[#191c1e] md:text-2xl">{{ $team2Name }}</h2>
            </div>
        </div>
    </div>
</div>