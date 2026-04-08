@php
    $homeHref = Route::has('home') ? route('home') : '/';
    $teamsHref = Route::has('teams.index') ? route('teams.index') : '#';
    $matchesHref = Route::has('football.matches') ? route('football.matches') : (Route::has('matches.index') ? route('matches.index') : '#');
    $leaguesHref = Route::has('leagues.index') ? route('leagues.index') : '#';
    $newsHref = Route::has('news.index') ? route('news.index') : '#';
    $contactHref = Route::has('website.contact') ? route('website.contact') : '#';

    $legalSlugs = \Illuminate\Support\Facades\Cache::remember('footer_legal_slugs', now()->addMinutes(30), function () {
        return \App\Models\Page::query()->pluck('slug')->all();
    });

    $pageUrl = function (string $slug) use ($legalSlugs) {
        if (!in_array($slug, $legalSlugs, true) || !Route::has('pages.show')) {
            return Route::has('website.contact') ? route('website.contact') : (Route::has('home') ? route('home') : '/');
        }

        return route('pages.show', ['page' => $slug]);
    };
@endphp

<footer class="mt-auto bg-[#0f1115] text-white">
    <div class="mx-auto w-full max-w-7xl px-6 pb-10 pt-16 md:px-10">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div class="space-y-4">
                <a href="{{ $homeHref }}" class="inline-block font-['Plus_Jakarta_Sans'] text-2xl font-black italic tracking-tight">TicketGoo</a>
                <p class="max-w-sm text-sm leading-relaxed text-white/70">Curating premium ticket experiences with secure booking, verified inventory, and fast delivery.</p>
            </div>

            <div>
                <h4 class="font-['Plus_Jakarta_Sans'] text-sm font-extrabold uppercase tracking-[0.16em] text-white">Platform</h4>
                <ul class="mt-5 space-y-3 text-sm text-white/70">
                    <li><a href="{{ $homeHref }}" class="transition-colors hover:text-[#1D4ED8]">Home</a></li>
                    <li><a href="{{ $teamsHref }}" class="transition-colors hover:text-[#1D4ED8]">Team</a></li>
                    <li><a href="{{ $leaguesHref }}" class="transition-colors hover:text-[#1D4ED8]">Leagues</a></li>
                    <li><a href="{{ $matchesHref }}" class="transition-colors hover:text-[#1D4ED8]">Matches</a></li>
                    <li><a href="{{ $newsHref }}" class="transition-colors hover:text-[#1D4ED8]">News</a></li>
                    <li><a href="{{ $contactHref }}" class="transition-colors hover:text-[#1D4ED8]">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-['Plus_Jakarta_Sans'] text-sm font-extrabold uppercase tracking-[0.16em] text-white">Legal</h4>
                <ul class="mt-5 space-y-3 text-sm text-white/70">
                    <li><a href="{{ $pageUrl('terms-and-conditions') }}" class="transition-colors hover:text-[#1D4ED8]">Terms of Service</a></li>
                    <li><a href="{{ $pageUrl('privacy-policy') }}" class="transition-colors hover:text-[#1D4ED8]">Privacy Policy</a></li>
                    <li><a href="{{ $pageUrl('tickets-refund') }}" class="transition-colors hover:text-[#1D4ED8]">Refund Policy</a></li>
                    <li><a href="{{ $pageUrl('payments-options') }}" class="transition-colors hover:text-[#1D4ED8]">Payment Options</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-['Plus_Jakarta_Sans'] text-sm font-extrabold uppercase tracking-[0.16em] text-white">Newsletter</h4>
                <p class="mt-5 text-sm leading-relaxed text-white/70">Get match drops, low-stock alerts, and editorial highlights every week.</p>
                <form class="mt-5 flex items-center gap-2">
                    <input type="email" placeholder="Your email" class="h-11 w-full rounded-xl border border-white/15 bg-white/5 px-4 text-sm text-white placeholder:text-white/45 outline-none transition-colors focus:border-[#1D4ED8]" />
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-[#F97316] px-4 text-sm font-extrabold uppercase tracking-[0.12em] text-black transition-all duration-300 hover:brightness-95">Join</button>
                </form>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-6 text-xs text-white/50 md:flex-row">
            <span>© {{ date('Y') }} TicketGoo. All rights reserved.</span>
            <div class="flex items-center gap-4">
                <a href="https://instagram.com" target="_blank" rel="noopener" class="transition-colors hover:text-[#1D4ED8]">Instagram</a>
                <a href="https://x.com" target="_blank" rel="noopener" class="transition-colors hover:text-[#1D4ED8]">X</a>
                <a href="https://youtube.com" target="_blank" rel="noopener" class="transition-colors hover:text-[#1D4ED8]">YouTube</a>
            </div>
        </div>
    </div>
</footer>
