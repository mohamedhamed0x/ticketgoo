@props([
    'label' => '',
    'icon' => 'sports_soccer',
    'href' => '#',
    'image' => null,
])

<a href="{{ $href }}" class="group relative flex h-[330px] w-full min-w-[230px] flex-col rounded-2xl border border-[#c5c6cd]/80 bg-[#ffffff] p-4 text-center shadow-[0_10px_28px_rgba(25,28,30,0.08)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_20px_38px_rgba(25,28,30,0.16)]">
    <div class="relative h-[255px] w-full overflow-hidden rounded-xl border border-[#d5d7dd] bg-[#eef1f4]">
        @if($image)
            <img src="{{ $image }}" alt="{{ $label }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/35 to-transparent"></div>
        @else
            <div class="flex h-full w-full items-center justify-center bg-[#eef1f4]">
                <span class="material-symbols-outlined text-6xl text-[#4f5e80] transition-colors duration-300 group-hover:text-[#1D4ED8]">{{ $icon }}</span>
            </div>
        @endif
    </div>

    <span class="mt-4 line-clamp-2 font-['Plus_Jakarta_Sans'] text-lg font-black uppercase tracking-[0.1em] text-[#191c1e]">{{ $label }}</span>

    <span class="pointer-events-none absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 bg-[#1D4ED8] transition-transform duration-500 group-hover:scale-x-100"></span>
</a>
