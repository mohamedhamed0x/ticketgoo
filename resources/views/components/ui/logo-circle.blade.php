@props(['src', 'alt' => '', 'size' => 'md'])

@php
    $sizes = [
        'sm' => 'w-8 h-8',
        'md' => 'w-12 h-12',
        'lg' => 'w-16 h-16',
        'xl' => 'w-24 h-24',
    ];

    $classes = "relative flex-shrink-0 rounded-full overflow-hidden bg-white/5 border border-white/10 flex items-center justify-center p-2 " . $sizes[$size];
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    @if($src)
        <img src="{{ $src }}" alt="{{ $alt }}" class="w-full h-full object-contain" loading="lazy">
    @else
        <!-- Fallback / Placeholder -->
        <svg class="w-1/2 h-1/2 text-gray-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
    @endif
</div>
