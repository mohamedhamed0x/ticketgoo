@props([
    'variant' => 'primary', // primary, secondary, ghost, danger
    'size' => 'md', // sm, md, lg
    'href' => null,
    'loading' => false
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-medium transition-all duration-300 focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed';
    
    $variants = [
        'primary' => 'bg-[#F97316] text-black border border-transparent hover:brightness-110 hover:scale-[1.02] hover:-translate-y-[2px] active:scale-[0.98] active:translate-y-0 shadow-[0_4px_14px_0_rgba(29,78,216,0.20)] hover:shadow-[0_6px_20px_rgba(29,78,216,0.35)]',
        'secondary' => 'bg-[#1E3A8A] text-white border border-white/10 hover:bg-[#222226] hover:border-[#1D4ED8]/30 hover:scale-[1.02] hover:-translate-y-[2px] active:scale-[0.98] active:translate-y-0',
        'outline' => 'bg-transparent text-white border border-white/20 hover:border-[#1D4ED8] hover:text-[#1D4ED8] hover:bg-[#F97316]/5 transition-colors duration-300',
        'ghost' => 'bg-transparent text-white hover:bg-white/5 active:bg-white/10',
        'danger' => 'bg-[#EF4444] text-white hover:bg-red-600 hover:scale-[1.02] active:scale-[0.98]',
    ];

    $sizes = [
        'sm' => 'text-sm px-4 py-2 rounded-[8px]',
        'md' => 'text-base px-6 py-3 rounded-[12px]',
        'lg' => 'text-lg px-8 py-4 rounded-[16px]',
    ];

    $classes = $baseClasses . ' ' . $variants[$variant] . ' ' . $sizes[$size];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }} @if($loading) disabled @endif>
        @if($loading)
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        @endif
        {{ $slot }}
    </button>
@endif
