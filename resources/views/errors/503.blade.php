<x-layouts.app>
    @section('title', __('503 - Service Unavailable'))

    <main class="min-h-screen bg-[var(--color-bg-base)] flex items-center justify-center py-24 relative overflow-hidden">
        
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-red-600/10 rounded-full blur-[150px] pointer-events-none"></div>

        <div class="container mx-auto px-4 relative z-10 text-center">
            
            <div class="inline-block relative mb-8">
                <h1 class="text-9xl md:text-[12rem] font-bold font-heading text-transparent bg-clip-text bg-gradient-to-br from-red-500 to-white/20 select-none filter drop-shadow-lg">
                    503
                </h1>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-5xl md:text-7xl group-hover:scale-110 transition-transform">
                    🚧
                </div>
            </div>

            <h2 class="text-3xl md:text-5xl font-bold font-heading text-white mb-6">{{ __('Under Maintenance.') }}</h2>
            
            <p class="text-[var(--color-text-secondary)] text-lg max-w-lg mx-auto mb-10">
                {{ __('We are currently upgrading the platform. We will be back shortly.') }}
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ url('/') }}" class="w-full sm:w-auto px-8 py-3 bg-[var(--color-accent-primary)] hover:bg-[var(--color-accent-hover)] text-black font-bold rounded-xl shadow-[var(--shadow-glow)] transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    {{ __('Back to Homepage') }}
                </a>
            </div>

        </div>
    </main>
</x-layouts.app>
