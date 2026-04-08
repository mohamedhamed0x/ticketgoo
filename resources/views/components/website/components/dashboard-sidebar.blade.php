<div class="rounded-2xl border border-[#c5c6cd]/70 bg-[#ffffff] p-6 shadow-[0_8px_24px_rgba(25,28,30,0.06)] md:p-8 sticky top-[100px]">
    <div class="mb-8 hidden text-center md:block border-b border-[#d5d7dd] pb-6">
        <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-[#1E3A8A] to-[#1D4ED8] text-2xl font-black text-white shadow-lg">
            {{ strtoupper(substr(auth()->user()->name ?? auth()->user()->first_name ?? 'U', 0, 1)) }}
        </div>
        <h4 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-[#191c1e]">{{ auth()->user()->name ?? auth()->user()->first_name ?? 'Customer' }}</h4>
        <p class="text-sm text-[#44474d]">{{ __('TicketGoo Member') }}</p>
    </div>

    <nav class="flex flex-col space-y-2">
        <a href="{{ route('website.profile') }}" class="group flex items-center gap-3 rounded-xl px-4 py-3 font-semibold transition-all duration-200 {{ request()->routeIs('website.profile') ? 'bg-[#1D4ED8] text-white shadow-md' : 'text-[#44474d] hover:bg-[#eef1f4] hover:text-[#191c1e]' }}">
            <span class="material-symbols-outlined {{ request()->routeIs('website.profile') ? 'text-white' : 'text-[#1D4ED8]' }}">person</span>
            {{ __('Profile') }}
        </a>
        
        <a href="{{ route('website.tickets-history') }}" class="group flex items-center gap-3 rounded-xl px-4 py-3 font-semibold transition-all duration-200 {{ request()->routeIs('website.tickets-history') || request()->routeIs('orders.show') ? 'bg-[#1D4ED8] text-white shadow-md' : 'text-[#44474d] hover:bg-[#eef1f4] hover:text-[#191c1e]' }}">
            <span class="material-symbols-outlined {{ request()->routeIs('website.tickets-history') || request()->routeIs('orders.show') ? 'text-white' : 'text-[#1D4ED8]' }}">local_activity</span>
            {{ __('Tickets History') }}
        </a>
        
        <a href="{{ route('website.security') }}" class="group flex items-center gap-3 rounded-xl px-4 py-3 font-semibold transition-all duration-200 {{ request()->routeIs('website.security') ? 'bg-[#1D4ED8] text-white shadow-md' : 'text-[#44474d] hover:bg-[#eef1f4] hover:text-[#191c1e]' }}">
            <span class="material-symbols-outlined {{ request()->routeIs('website.security') ? 'text-white' : 'text-[#1D4ED8]' }}">security</span>
            {{ __('Security') }}
        </a>
        
        <div class="my-4 border-t border-[#d5d7dd]"></div>
        
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="group flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left font-semibold text-[#ef4444] transition-all duration-200 hover:bg-[#fef2f2]">
                <span class="material-symbols-outlined text-[#ef4444]">logout</span>
                {{ __('Sign out') }}
            </button>
        </form>
    </nav>
</div>
