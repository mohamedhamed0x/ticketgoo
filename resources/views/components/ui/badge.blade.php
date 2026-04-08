@props([
    'color' => 'brand' // success, warning, danger, brand
])

@php
    $baseClasses = 'inline-flex items-center px-2 py-0.5 rounded-[4px] text-[10px] font-bold uppercase tracking-wider border';
    
    $colors = [
        'success' => 'bg-[#FB923C]/10 text-[#FB923C] border-[#FB923C]/20',
        'warning' => 'bg-[#FF6B35]/10 text-[#FF6B35] border-[#FF6B35]/20',
        'danger'  => 'bg-[#EF4444]/10 text-[#EF4444] border-[#EF4444]/20',
        'brand'   => 'bg-white/5 text-gray-300 border-white/10',
    ];

    $classes = $baseClasses . ' ' . $colors[$color];
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
