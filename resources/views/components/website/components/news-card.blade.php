@props(['news', 'featured' => false])

@php
    $rawExcerpt = $news->description ?? $news->content ?? '';
@endphp

<article class="group relative flex h-full {{ $featured ? 'flex-col md:flex-row col-span-1 md:col-span-2' : 'flex-col' }} overflow-hidden rounded-xl border border-[#d5d7dd] bg-white transition-all duration-500 hover:-translate-y-1 hover:shadow-[0_14px_30px_rgba(25,28,30,0.1)]">
    <!-- Link -->
    <a href="{{ route('news.show', $news->slug ?? $news->id) }}" class="absolute inset-0 z-30" aria-label="{{ __('Read more about') }} {{ $news->title }}"></a>

    <!-- Image -->
    <div class="relative {{ $featured ? 'w-full md:w-2/5' : 'w-full' }} aspect-[4/3] overflow-hidden border-b border-[#d5d7dd] bg-[#eef1f4] {{ $featured ? 'md:border-r md:border-b-0' : '' }}">
        <img src="{{ $news->image ? url($news->image) : asset('website-assets/assets/images/banner.png') }}" 
             alt="{{ $news->title }}" 
             loading="{{ $featured ? 'eager' : 'lazy' }}"
             fetchpriority="{{ $featured ? 'high' : 'auto' }}"
             decoding="async"
             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-80 md:hidden font-light"></div>
    </div>

    <!-- Content -->
    <div class="flex flex-col flex-1 p-5 {{ $featured ? 'md:p-8' : '' }} z-20">
        <div class="mb-3 flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#6a6f77]">
            <span class="rounded-full border border-[#d5d7dd] bg-[#ffffff] px-3 py-1 text-[#191c1e] shadow-sm">{{ optional($news->category)->name ?? __('News') }}</span>
            <span class="flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                {{ $news->created_at ? $news->created_at->format('M d, Y') : '' }}
            </span>
        </div>

        <h3 class="mb-3 leading-tight font-extrabold text-[#191c1e] transition-colors duration-300 group-hover:text-black {{ $featured ? 'text-2xl md:text-3xl' : 'text-xl' }}">
            {{ $news->title }}
        </h3>

        <p class="mb-6 line-clamp-3 text-[#44474d] {{ $featured ? 'text-base' : 'text-sm' }}">
            {{ Str::limit(strip_tags($rawExcerpt), 120) }}
        </p>

        <div class="mt-auto flex items-center justify-between border-t border-[#e6e8ec] pt-4">
            <span class="inline-flex items-center gap-2 text-sm font-bold text-[#191c1e] transition-colors duration-300 group-hover:text-black">
                {{ __('Read Article') }}
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </span>
        </div>
    </div>
</article>
