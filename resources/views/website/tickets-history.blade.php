<x-layouts.app>
    @section('title', __('Tickets History'))

    <div class="bg-[#ffffff] pb-16 pt-24 min-h-screen text-[#191c1e]">
        <div class="mx-auto max-w-7xl px-6 md:px-10">
            <!-- Header -->
            <div class="mb-10 text-center md:text-left">
                <h1 class="font-['Plus_Jakarta_Sans'] text-4xl font-black italic tracking-tight md:text-5xl">{{ __('Tickets History') }}</h1>
                <p class="mt-2 text-[#44474d]">{{ __('View and manage all your purchased tickets.') }}</p>
            </div>

            <div class="grid gap-10 md:grid-cols-[280px_1fr] lg:grid-cols-[320px_1fr]">
                
                <!-- Sidebar -->
                <aside>
                    <x-website.components.dashboard-sidebar />
                </aside>

                <!-- Main Content -->
                <main class="space-y-6">
                    
                    @forelse($orders as $order)
                        @php
                            $ticketInfo = $order->tickets->map(function($t) {
                                return 'x' . $t->quantity . ' ' . ($t->ticket->display_name ?? $t->ticket->name ?? __('Ticket'));
                            })->implode(' • ');
                            
                            $statusColors = [
                                'in_review' => 'bg-orange-100 text-orange-800 border-orange-200',
                                'accepted'  => 'bg-blue-100 text-blue-800 border-blue-200',
                                'rejected'  => 'bg-red-100 text-red-800 border-red-200',
                                'delivered' => 'bg-green-100 text-green-800 border-green-200',
                            ];
                            $statusBadge = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800 border-gray-200';

                            $hasDownloadableTicket = filled($order->ticket_file_path);
                        @endphp
                        
                        <div class="group rounded-2xl border border-[#c5c6cd]/70 bg-white shadow-[0_4px_12px_rgba(25,28,30,0.04)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_28px_rgba(25,28,30,0.08)] overflow-hidden">
                            <!-- Card Header -->
                            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#eef1f4] bg-[#f8faff] px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white shadow-sm">
                                        <img class="h-6 w-6 object-contain" src="{{ optional($order->event->league)->image ? url($order->event->league->image) : asset('website-assets/assets/images/ball.png') }}" alt="{{ $order->event->league?->name ?? __('Event League') }}" loading="lazy" decoding="async">
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-[#6a6f77]">{{ $order->event->league?->name ?? __('Event League') }}</p>
                                        <p class="text-sm font-semibold text-[#191c1e]">ID: #{{ $order->id }}</p>
                                    </div>
                                </div>
                                <span class="rounded-full border px-3 py-1 text-xs font-bold uppercase tracking-wider {{ $statusBadge }}">
                                    {{ str_replace('_', ' ', $order->status) }}
                                </span>
                            </div>

                            <!-- Card Body -->
                            <div class="p-6">
                                <div class="mb-4 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                                    <div>
                                        <h3 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-[#191c1e]">
                                            @if($order->event->team1 && $order->event->team2)
                                                {{ $order->event->team1->name }} <span class="text-[#6a6f77] font-normal">vs</span> {{ $order->event->team2->name }}
                                            @else
                                                {{ $order->event->name ?? __('Match Event') }}
                                            @endif
                                        </h3>
                                        <p class="mt-1 text-sm text-[#44474d]">{{ $ticketInfo }}</p>
                                    </div>
                                    <div class="text-left sm:text-right">
                                        <div class="text-lg font-black text-[#1D4ED8]">{{ $order->event->currency_code ? currency_symbol($order->event->currency_code) : '$' }}{{ number_format($order->final_total, 2) }}</div>
                                    </div>
                                </div>

                                <div class="mb-6 flex flex-wrap gap-4 text-sm text-[#6a6f77]">
                                    <div class="flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span>{{ $order->event->full_date ? \Carbon\Carbon::parse($order->event->full_date)->format('l, d F Y, h:i A') : 'TBA' }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        <span>{{ $order->event->stadium?->name ?? 'TBD' }}</span>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                    <a href="{{ route('orders.show', $order) }}" class="flex-1 rounded-xl border border-[#c5c6cd] bg-white px-4 py-2.5 text-center text-sm font-bold text-[#191c1e] transition-colors hover:bg-[#f8faff] hover:text-[#1D4ED8] hover:border-[#1D4ED8]">
                                        {{ __('View Details') }}
                                    </a>
                                    
                                    @if($hasDownloadableTicket)
                                        <a href="{{ route('orders.ticket-download', $order) }}" class="flex-1 flex items-center justify-center gap-2 rounded-xl bg-[#F97316] px-4 py-2.5 text-center text-sm font-bold text-black shadow-sm transition-transform hover:scale-[1.02]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                            {{ __('Download E-Ticket') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                    @empty
                        <div class="rounded-2xl border border-[#c5c6cd]/70 bg-[#f8faff] p-10 text-center shadow-[0_8px_24px_rgba(25,28,30,0.04)]">
                            <svg class="mx-auto mb-4 h-16 w-16 text-[#6a6f77] opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                            <h3 class="font-['Plus_Jakarta_Sans'] text-2xl font-bold text-[#191c1e]">{{ __('No Tickets Found') }}</h3>
                            <p class="mt-2 text-[#44474d]">{{ __('You haven\'t purchased any tickets yet.') }}</p>
                            <a href="{{ route('home') }}" class="mt-6 inline-block rounded-xl bg-[#1D4ED8] px-6 py-3 text-sm font-bold text-white shadow-md transition-transform hover:-translate-y-0.5">{{ __('Browse Events') }}</a>
                        </div>
                    @endforelse

                    @if($orders->hasPages())
                        <div class="mt-8">
                            {{ $orders->links('pagination::tailwind') }}
                        </div>
                    @endif

                </main>
            </div>
        </div>
    </div>
</x-layouts.app>
