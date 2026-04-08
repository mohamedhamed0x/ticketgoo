@props(['newsItems' => collect()])

@php
    $newsHref = Route::has('news.index') ? route('news.index') : '#';
@endphp

<section class="bg-[#eef1f4] py-20">
    <div class="mx-auto w-full max-w-7xl px-6 md:px-10">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <h2 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic tracking-tight text-[#191c1e] md:text-4xl">LATEST NEWS</h2>
                <p class="mt-2 text-sm text-[#44474d]">Editorial stories, interviews, and event intelligence.</p>
            </div>
            <a href="{{ $newsHref }}" class="inline-flex items-center justify-center rounded-xl border border-[#d5d7dd] bg-white px-4 py-2 text-xs font-extrabold uppercase tracking-[0.12em] text-[#191c1e] transition hover:border-[#191c1e]">
                {{ __('View More') }}
            </a>
        </div>

        @if($newsItems->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($newsItems->take(6) as $article)
                    <x-website.components.news-card :news="$article" :featured="$loop->first" />
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-[#d5d7dd] bg-white px-6 py-14 text-center shadow-[0_10px_24px_rgba(25,28,30,0.08)]">
                <h3 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic text-[#191c1e]">{{ __('No News Yet') }}</h3>
                <p class="mt-3 text-[#44474d]">{{ __('Latest stories will appear here once added by admin.') }}</p>
            </div>
        @endif
    </div>
</section>
