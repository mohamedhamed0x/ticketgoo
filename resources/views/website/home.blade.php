<x-layouts.app>
    <div class="bg-[#ffffff] text-[#191c1e] font-['Inter']">
        <x-website.components.home.hero-slider
            :anticipatedEvent="$anticipatedEvent ?? null"
            :hotEvents="$hotEvents ?? collect()"
            :useStadiumBackground="true"
        />
        <x-website.components.home.floating-search-bar />
        <x-website.components.home.featured-matches :events="$featuredTicketEvents ?? collect()" />
        <x-website.components.home.trending-events :events="($featuredTicketEvents ?? collect())->where('is_hot', false)->values()" />
        <x-website.components.home.leagues-tournaments :popularLeagues="$popularLeagues ?? collect()" />
        <x-website.components.home.teams-slider :popularTeams="$popularTeams ?? collect()" />
        <x-website.components.home.latest-news :newsItems="$news ?? collect()" />
    </div>
</x-layouts.app>
