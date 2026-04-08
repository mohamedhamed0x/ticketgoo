@php
    $searchAction = Route::has('search.global') ? route('search.global') : (Route::has('matches.index') ? route('matches.index') : '#');
@endphp

<section class="relative z-30 -mt-14 pb-10">
    <div class="mx-auto w-full max-w-7xl px-6 md:px-10">
        <form action="{{ $searchAction }}" method="GET" class="rounded-2xl border border-white/50 bg-white/65 p-2 shadow-[0_20px_50px_rgba(25,28,30,0.16)] backdrop-blur-xl">
            <div class="grid gap-2 md:grid-cols-[1fr_1fr_auto]">
                <label class="flex items-center gap-3 rounded-xl border border-[#c5c6cd]/70 bg-white/55 px-5 py-4">
                    <span class="material-symbols-outlined text-[#4f5e80]">sports_soccer</span>
                    <input type="text" name="q" placeholder="Team / Sport / Event" class="w-full border-none bg-transparent p-0 text-sm font-medium text-[#191c1e] outline-none placeholder:text-[#44474d]" />
                </label>
                <label class="flex items-center gap-3 rounded-xl border border-[#c5c6cd]/70 bg-white/55 px-5 py-4">
                    <span class="material-symbols-outlined text-[#4f5e80]">calendar_today</span>
                    <input type="text" name="date" placeholder="Any Date" class="w-full border-none bg-transparent p-0 text-sm font-medium text-[#191c1e] outline-none placeholder:text-[#44474d]" />
                </label>
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[#F97316] px-8 py-4 text-sm font-extrabold uppercase tracking-[0.15em] text-black transition-all duration-300 hover:brightness-95">Search</button>
            </div>
        </form>
    </div>
</section>
