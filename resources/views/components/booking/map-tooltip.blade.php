@props([
    'name',
    'priceRange',
    'status' => 'available', // available, low, sold_out
])

@php
    $statusColors = [
        'available' => '#FB923C', // Warm Orange
        'low'       => '#FF6B35', // Warn Orange
        'sold_out'  => '#1A1A1D', // Muted Gray
    ];
    $statusText = [
        'available' => 'Available',
        'low'       => 'Few Left',
        'sold_out'  => 'Sold Out',
    ];
    $color = $statusColors[$status] ?? $statusColors['available'];
    $label = $statusText[$status] ?? $statusText['available'];
@endphp

<div x-show="showTooltip"
     x-transition:enter="transition ease-out duration-150"
     x-transition:enter-start="opacity-0 scale-95"
     x-transition:enter-end="opacity-100 scale-100"
     x-transition:leave="transition ease-in duration-100"
     x-transition:leave-start="opacity-100 scale-100"
     x-transition:leave-end="opacity-0 scale-95"
     class="pointer-events-none fixed z-50 rounded-[12px] bg-[rgba(255,255,255,0.04)] backdrop-blur-md border border-white/10 p-4 shadow-[0_20px_40px_-10px_rgba(0,0,0,0.8),_0_0_15px_rgba(255,255,255,0.05)] text-white w-48"
     :style="`left: ${tooltipX}px; top: ${tooltipY}px; transform: translate(-50%, -100%) translateY(-10px);`"
     style="display: none;">
    
    <div class="flex flex-col gap-1">
        <h4 class="font-display text-lg font-bold leading-none tracking-tight">{{ $name }}</h4>
        <div class="text-sm text-gray-400 font-tabular">{{ $priceRange }}</div>
        
        <div class="mt-2 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full shadow-[0_0_8px_currentColor]" style="background-color: {{ $color }}; color: {{ $color }};"></span>
            <span class="text-xs font-medium uppercase tracking-wider" style="color: {{ $status === 'sold_out' ? '#9CA3AF' : $color }};">{{ $label }}</span>
        </div>
    </div>
</div>
