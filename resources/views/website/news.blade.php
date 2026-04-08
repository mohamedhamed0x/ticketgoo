<x-layouts.app>
    @php
        $searchTerm = $searchTerm ?? request('q', '');
    @endphp

    <section class="relative overflow-hidden border-b border-[#d5d7dd] bg-[#eef1f4] pt-28 pb-14">
        <div class="pointer-events-none absolute left-10 top-8 h-72 w-72 rounded-full bg-[#F97316]/20 blur-[110px]"></div>
        <div class="pointer-events-none absolute right-4 top-20 h-64 w-64 rounded-full bg-[#1E3A8A]/10 blur-[110px]"></div>

        <div class="container mx-auto px-4 lg:px-6 relative z-10">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl">
                    <p class="mb-3 inline-flex items-center rounded-full border border-[#d5d7dd] bg-white px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-[#191c1e]">
                        {{ __('Editorial Feed') }}
                    </p>
                    <h1 class="font-['Plus_Jakarta_Sans'] text-4xl font-black italic leading-tight text-[#191c1e] md:text-6xl">
                        {{ __('TicketGoo Newsroom') }}
                    </h1>
                    <p class="mt-4 text-base text-[#44474d] md:text-lg">
                        {{ __('Match updates, behind-the-scenes stories, and ticketing insights for every fan.') }}
                    </p>
                </div>

                <form method="GET" action="{{ route('news.index') }}" class="w-full rounded-2xl border border-[#d5d7dd] bg-white p-2 shadow-[0_10px_24px_rgba(25,28,30,0.06)] sm:flex sm:max-w-xl sm:items-center">
                    <label for="q" class="sr-only">{{ __('Search news') }}</label>
                    <input
                        id="q"
                        name="q"
                        type="text"
                        value="{{ $searchTerm }}"
                        placeholder="{{ __('Search by title or keywords...') }}"
                        class="w-full rounded-xl bg-transparent px-4 py-3 text-sm text-[#191c1e] outline-none placeholder:text-[#70757e]"
                    >
                    <div class="mt-2 flex gap-2 sm:mt-0">
                        <button type="submit" class="w-full rounded-xl bg-[#F97316] px-4 py-3 text-xs font-extrabold uppercase tracking-[0.14em] text-black transition hover:brightness-95 sm:w-auto">
                            {{ __('Search') }}
                        </button>
                        @if($searchTerm !== '')
                            <a href="{{ route('news.index') }}" class="w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-center text-xs font-bold uppercase tracking-[0.12em] text-[#191c1e] transition hover:border-[#191c1e] sm:w-auto">
                                {{ __('Clear') }}
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </section>

    <main class="bg-[#ffffff] py-10 md:py-14">
        <div class="container mx-auto px-4 lg:px-6">
            @if($searchTerm !== '')
                <div class="mb-8 inline-flex items-center gap-2 rounded-full border border-[#d5d7dd] bg-white px-4 py-2 text-sm text-[#44474d]">
                    <span class="font-bold text-[#191c1e]">{{ $news->total() }}</span>
                    <span>{{ __('results for') }}</span>
                    <span class="font-bold text-[#191c1e]">&quot;{{ $searchTerm }}&quot;</span>
                </div>
            @endif

            @if($news->count() > 0)
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($news as $index => $article)
                        @if($index === 0)
                            <div class="md:col-span-2 lg:col-span-2">
                                <x-website.components.news-card :news="$article" :featured="true" />
                            </div>
                        @else
                            <div>
                                <x-website.components.news-card :news="$article" :featured="false" />
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="mt-12 border-t border-[#dfe2e7] pt-8">
                    {{ $news->links('pagination::tailwind') }}
                </div>
            @else
                <div class="rounded-3xl border border-dashed border-[#d5d7dd] bg-white px-6 py-14 text-center">
                    <h2 class="font-['Plus_Jakarta_Sans'] text-3xl font-black italic text-[#191c1e]">{{ __('No Articles Found') }}</h2>
                    <p class="mx-auto mt-3 max-w-2xl text-[#44474d]">
                        @if($searchTerm !== '')
                            {{ __('No article matched your search. Try a different keyword.') }}
                        @else
                            {{ __('We are preparing new stories. Check back very soon.') }}
                        @endif
                    </p>
                    <a href="{{ route('news.index') }}" class="mt-7 inline-flex items-center justify-center rounded-xl bg-[#F97316] px-6 py-3 text-sm font-extrabold uppercase tracking-[0.14em] text-black transition hover:brightness-95">
                        {{ __('Back to News') }}
                    </a>
                </div>
            @endif
        </div>
    </main>
</x-layouts.app>