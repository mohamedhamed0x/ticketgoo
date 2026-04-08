<footer class="bg-[var(--color-accent-secondary)] border-t border-white/20 py-12 md:py-20 mt-16 md:mt-24 transition-all">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 md:gap-8 mb-12">
            <!-- Brand Column -->
            <div class="col-span-1 md:col-span-2 lg:col-span-1 flex flex-col gap-6">
                <a href="{{ route('home') }}" class="flex-shrink-0">
                    <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="TicketGoo" class="h-8 w-auto">
                </a>
                <p class="text-sm text-white/80 leading-relaxed">
                    {{ __('The worlds most reliable and secure platform to purchase premium event tickets.') }}
                </p>
                <div class="flex gap-4">
                    <a href="{{ tenant_setting('facebook_url', '#') }}" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 hover:text-[var(--color-accent-primary)] flex items-center justify-center transition-colors" @if(tenant_setting('facebook_url')) target="_blank" rel="noopener noreferrer" @endif>
                        <span class="sr-only">Facebook</span>FB
                    </a>
                    <a href="{{ tenant_setting('twitter_url', '#') }}" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 hover:text-[var(--color-accent-primary)] flex items-center justify-center transition-colors" @if(tenant_setting('twitter_url')) target="_blank" rel="noopener noreferrer" @endif>
                        <span class="sr-only">Twitter</span>TW
                    </a>
                    <a href="{{ tenant_setting('instagram_url', '#') }}" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 hover:text-[var(--color-accent-primary)] flex items-center justify-center transition-colors" @if(tenant_setting('instagram_url')) target="_blank" rel="noopener noreferrer" @endif>
                        <span class="sr-only">Instagram</span>IG
                    </a>
                </div>
            </div>

            <!-- Leagues -->
            <div class="flex flex-col gap-5">
                <h4 class="text-sm font-bold uppercase tracking-wider text-white">{{ __('Top Events') }}</h4>
                <ul class="flex flex-col gap-3 text-sm font-medium text-white/80">
                    <li><a href="#" class="hover:text-[var(--color-accent-primary)] transition-colors">{{ __('Premier League') }}</a></li>
                    <li><a href="#" class="hover:text-[var(--color-accent-primary)] transition-colors">{{ __('La Liga') }}</a></li>
                    <li><a href="#" class="hover:text-[var(--color-accent-primary)] transition-colors">{{ __('Champions League') }}</a></li>
                    <li><a href="#" class="hover:text-[var(--color-accent-primary)] transition-colors">{{ __('Formula 1') }}</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="flex flex-col gap-5">
                <h4 class="text-sm font-bold uppercase tracking-wider text-white">{{ __('Support') }}</h4>
                <ul class="flex flex-col gap-3 text-sm font-medium text-white/80">
                    <li><a href="{{ route('website.contact') }}" class="hover:text-[var(--color-accent-primary)] transition-colors">{{ __('Contact Us') }}</a></li>
                    <li><a href="#" class="hover:text-[var(--color-accent-primary)] transition-colors">{{ __('FAQ') }}</a></li>
                    <li><a href="#" class="hover:text-[var(--color-accent-primary)] transition-colors">{{ __('Refund Policy') }}</a></li>
                    <li><a href="#" class="hover:text-[var(--color-accent-primary)] transition-colors">{{ __('Terms of Service') }}</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="flex flex-col gap-5">
                <h4 class="text-sm font-bold uppercase tracking-wider text-white">{{ __('Stay Updated') }}</h4>
                <p class="text-xs text-white/80">
                    {{ __('Subscribe for the latest match updates and early-bird promo codes.') }}
                </p>
                <form class="flex border border-white/30 rounded-md focus-within:border-[var(--color-accent-primary)] transition-colors">
                    <input type="email" placeholder="{{ __('Email Address') }}" class="bg-transparent text-sm w-full outline-none px-4 py-3 placeholder:text-white/55" required>
                    <button type="submit" class="px-4 py-3 text-sm font-bold text-white bg-white/20 hover:bg-white/30 transition-colors border-l border-white/30">
                        &rarr;
                    </button>
                </form>
            </div>
        </div>

        <!-- Copyright -->
        <div class="pt-8 border-t border-white/20 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-xs font-medium text-white/80">
                &copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}
            </p>
            <!-- Trust Badges (Placeholder) -->
            <div class="flex gap-4 opacity-50 grayscale hover:grayscale-0 hover:opacity-100 transition-all">
                <div class="w-10 h-6 bg-[url('https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg')] bg-contain bg-no-repeat bg-center"></div>
                <div class="w-10 h-6 bg-[url('https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg')] bg-contain bg-no-repeat bg-center"></div>
                <div class="w-10 h-6 bg-[url('https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg')] bg-contain bg-no-repeat bg-center"></div>    
            </div>
        </div>
    </div>
</footer>