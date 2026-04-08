<x-layouts.app>
    <article class="relative overflow-hidden border-b border-[#d5d7dd] bg-[#eef1f4] pt-28 pb-12">
        <div class="pointer-events-none absolute left-1/4 top-0 h-72 w-72 rounded-full bg-[#F97316]/20 blur-[100px]"></div>

        <div class="container mx-auto px-4 lg:px-6 relative z-10 max-w-5xl">
            <a href="{{ route('news.index') }}" class="mb-6 inline-flex items-center gap-2 rounded-full border border-[#d5d7dd] bg-white px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] text-[#44474d] transition hover:border-[#191c1e] hover:text-[#191c1e]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                {{ __('Back to News') }}
            </a>

            <h1 class="font-['Plus_Jakarta_Sans'] text-4xl font-black italic leading-tight text-[#191c1e] md:text-6xl">
                {{ $news->title ?? __('Article Details') }}
            </h1>

            <div class="mt-6 flex flex-wrap items-center gap-4 text-sm text-[#44474d]">
                <span class="inline-flex items-center gap-2 rounded-full border border-[#d5d7dd] bg-white px-3 py-1 font-bold text-[#191c1e]">
                    {{ __('Editorial') }}
                </span>
                <span>{{ $news->created_at ? $news->created_at->format('M d, Y') : now()->format('M d, Y') }}</span>
                <span>{{ ($news->reading_time ?? 5) . ' ' . __('min read') }}</span>
                <span>{{ optional($news->admin)->name ?? __('TicketGoo Staff') }}</span>
            </div>
        </div>
    </article>

    <section class="bg-[#ffffff] pb-10">
        <div class="container mx-auto px-4 lg:px-6 max-w-6xl">
            <div class="overflow-hidden rounded-3xl border border-[#d5d7dd] bg-white">
                <img src="{{ $news->image ? url($news->image) : asset('website-assets/assets/images/banner.png') }}" alt="{{ $news->title ?? 'Article Image' }}" loading="eager" fetchpriority="high" decoding="async" class="h-[42vh] w-full object-cover md:h-[54vh]">
            </div>
        </div>
    </section>

    <main class="bg-[#ffffff] py-4 pb-16">
        <div class="container mx-auto grid max-w-6xl grid-cols-1 gap-10 px-4 lg:grid-cols-12 lg:px-6">
            <div class="lg:col-span-8">
                <div class="rounded-3xl border border-[#d5d7dd] bg-white p-6 md:p-8 shadow-[0_10px_24px_rgba(25,28,30,0.06)]">
                    <div class="prose prose-lg max-w-none text-[#44474d] prose-headings:text-[#191c1e] prose-a:text-[#191c1e] prose-strong:text-[#191c1e]">
                        {!! $news->description ?? '<p>'.__('No content available for this article.').'</p>' !!}
                    </div>
                </div>

                <section id="comments" class="mt-10">
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="font-['Plus_Jakarta_Sans'] text-2xl font-black italic text-[#191c1e] md:text-3xl">{{ __('Comments') }}</h2>
                        <span class="rounded-full border border-[#d5d7dd] bg-white px-3 py-1 text-xs font-bold uppercase tracking-[0.14em] text-[#44474d]">
                            {{ isset($news->comments) ? $news->comments->count() : 0 }}
                        </span>
                    </div>

                    @if(session('success'))
                        <div class="mb-5 rounded-2xl border border-orange-500/40 bg-orange-500/10 px-4 py-3 text-sm font-medium text-orange-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @auth
                        <div class="mb-8 rounded-3xl border border-[#d5d7dd] bg-white p-5 md:p-6 shadow-[0_10px_24px_rgba(25,28,30,0.06)]">
                            <form action="{{ route('news.comments.store', $news) }}" method="POST" class="space-y-4">
                                @csrf
                                <label for="comment" class="block text-sm font-bold text-[#191c1e]">{{ __('Join the conversation') }}</label>
                                <textarea id="comment" name="comment" rows="4" required class="w-full rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-sm text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]" placeholder="{{ __('Share your thoughts...') }}">{{ old('comment') }}</textarea>
                                @error('comment')
                                    <p class="text-sm text-red-400">{{ $message }}</p>
                                @enderror
                                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-6 py-3 text-sm font-extrabold uppercase tracking-[0.12em] text-black transition hover:brightness-95">
                                    {{ __('Post Comment') }}
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="mb-8 rounded-3xl border border-[#d5d7dd] bg-white p-5 md:p-6 shadow-[0_10px_24px_rgba(25,28,30,0.06)]">
                            <p class="text-[#44474d]">{{ __('Please sign in to write a comment.') }}</p>
                            <div class="mt-4 flex flex-wrap gap-3">
                                <a href="{{ route('website.login') }}" class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-5 py-2.5 text-xs font-extrabold uppercase tracking-[0.12em] text-black transition hover:brightness-95">
                                    {{ __('Login') }}
                                </a>
                                <a href="{{ route('website.register') }}" class="inline-flex items-center justify-center rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-5 py-2.5 text-xs font-bold uppercase tracking-[0.12em] text-[#191c1e] transition hover:border-[#191c1e]">
                                    {{ __('Create Account') }}
                                </a>
                            </div>
                        </div>
                    @endauth

                    <div class="space-y-4">
                        @forelse(($news->comments ?? collect()) as $comment)
                            <article class="rounded-2xl border border-[#d5d7dd] bg-white p-5">
                                <div class="mb-2 flex items-center justify-between gap-3">
                                    <h3 class="font-bold text-[#191c1e]">{{ $comment->name }}</h3>
                                    <span class="text-xs font-bold uppercase tracking-[0.12em] text-[#6a6f77]">{{ $comment->created_at ? $comment->created_at->diffForHumans() : __('Just now') }}</span>
                                </div>
                                <p class="text-sm leading-relaxed text-[#44474d]">{{ $comment->comment }}</p>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-[#d5d7dd] bg-white px-4 py-8 text-center text-[#44474d]">
                                {{ __('No comments yet. Be the first one to share an opinion.') }}
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            <aside class="lg:col-span-4">
                <div class="sticky top-28 space-y-4 rounded-3xl border border-[#d5d7dd] bg-white p-5 shadow-[0_10px_24px_rgba(25,28,30,0.06)]">
                    <h3 class="font-['Plus_Jakarta_Sans'] text-lg font-black italic text-[#191c1e]">{{ __('More To Explore') }}</h3>
                    <p class="text-sm text-[#44474d]">
                        {{ __('Check upcoming fixtures and reserve your ticket in just a few clicks.') }}
                    </p>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                        <a href="{{ route('football.matches') }}" class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-4 py-3 text-xs font-extrabold uppercase tracking-[0.12em] text-black transition hover:brightness-95">
                            {{ __('Football Matches') }}
                        </a>
                        <a href="{{ route('matches.index') }}" class="inline-flex items-center justify-center rounded-xl border border-[#d5d7dd] bg-[#ffffff] px-4 py-3 text-xs font-bold uppercase tracking-[0.12em] text-[#191c1e] transition hover:border-[#191c1e]">
                            {{ __('All Matches') }}
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </main>
</x-layouts.app>