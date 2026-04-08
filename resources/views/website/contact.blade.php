<x-layouts.app>
    @section('title', __('Contact Us'))

    <!-- Page Header -->
    <section class="bg-[var(--color-bg-base)] pt-24 pb-12 relative border-b border-[var(--color-glass-border)] overflow-hidden">
        
        <!-- Decoration Glow -->
        <div class="absolute -top-32 left-0 w-[500px] h-[500px] bg-[var(--color-accent-primary)]/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="container mx-auto px-4 lg:px-6 relative z-10">
            <h1 class="text-4xl md:text-5xl font-bold font-heading text-[var(--color-text-primary)] mb-4">
                {{ __('Get in Touch') }}
            </h1>
            <p class="text-[var(--color-text-secondary)] text-lg max-w-2xl">
                {{ __('Have a question about your tickets or need help with a booking? Our support team is here to help.') }}
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="min-h-[70vh] bg-[var(--color-bg-surface-base)] py-16 relative">
        <div class="container mx-auto px-4 lg:px-6">
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-24 items-start">
                
                <!-- Contact Info Side -->
                <div class="space-y-12">
                    <div>
                        <h2 class="text-3xl font-bold font-heading text-[var(--color-text-primary)] mb-6">{{ __('Contact Information') }}</h2>
                        <p class="text-[var(--color-text-secondary)] leading-relaxed">
                            {{ __(':siteName provides a seamless booking experience. For general inquiries, check out our FAQs. For immediate support, please reach out via email or phone.', ['siteName' => tenant_setting('site_name', 'TicketGoo')]) }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Info Card 1 -->
                        <div class="bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] p-6 rounded-2xl shadow-[var(--shadow-glass)] flex flex-col gap-4">
                            <div class="w-12 h-12 rounded-full bg-[var(--color-bg-surface-2)] flex items-center justify-center text-[var(--color-accent-primary)]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-[var(--color-text-primary)] font-bold mb-1">{{ __('Email Support') }}</h4>
                                <a href="mailto:{{ tenant_setting('support_email', 'support@ticketgoo.com') }}" class="text-[var(--color-text-secondary)] hover:text-[var(--color-accent-primary)] transition-colors">{{ tenant_setting('support_email', 'support@ticketgoo.com') }}</a>
                            </div>
                        </div>

                        <!-- Info Card 2 -->
                        <div class="bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] p-6 rounded-2xl shadow-[var(--shadow-glass)] flex flex-col gap-4">
                            <div class="w-12 h-12 rounded-full bg-[var(--color-bg-surface-2)] flex items-center justify-center text-[var(--color-accent-primary)]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-[var(--color-text-primary)] font-bold mb-1">{{ __('Phone Support') }}</h4>
                                <a href="tel:{{ tenant_setting('support_phone', '+201000000000') }}" class="text-[var(--color-text-secondary)] hover:text-[var(--color-accent-primary)] transition-colors">{{ tenant_setting('support_phone', '+20 100 000 0000') }}</a>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Contact Form Side -->
                <div class="bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-2xl p-8 md:p-10 shadow-[var(--shadow-glass)] relative">
                    <h3 class="text-2xl font-bold font-heading text-[var(--color-text-primary)] mb-6">{{ __('Send us a message') }}</h3>

                    @if(session('status'))
                        <div class="bg-orange-500/10 border border-orange-500/40 text-orange-600 p-4 rounded-xl mb-8 flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('website.contact.submit') }}" class="space-y-6">
                        @csrf

                        <!-- Honeypot field (hidden from users) -->
                        <div style="display:none;">
                            <label>Honeypot</label>
                            <input type="text" name="honeypot" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-[var(--color-text-secondary)] mb-2">{{ __('Name') }} <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl py-3 px-4 text-[var(--color-text-primary)] focus:outline-none focus:border-[var(--color-accent-primary)] focus:ring-1 focus:ring-[var(--color-accent-primary)] transition-colors">
                                @error('name')<span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-[var(--color-text-secondary)] mb-2">{{ __('Email') }} <span class="text-red-500">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl py-3 px-4 text-[var(--color-text-primary)] focus:outline-none focus:border-[var(--color-accent-primary)] focus:ring-1 focus:ring-[var(--color-accent-primary)] transition-colors">
                                @error('email')<span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-[var(--color-text-secondary)] mb-2">{{ __('Subject') }}</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" class="w-full bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl py-3 px-4 text-[var(--color-text-primary)] focus:outline-none focus:border-[var(--color-accent-primary)] focus:ring-1 focus:ring-[var(--color-accent-primary)] transition-colors">
                            @error('subject')<span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-[var(--color-text-secondary)] mb-2">{{ __('Message') }} <span class="text-red-500">*</span></label>
                            <textarea id="message" name="message" rows="5" required class="w-full bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl py-3 px-4 text-[var(--color-text-primary)] focus:outline-none focus:border-[var(--color-accent-primary)] focus:ring-1 focus:ring-[var(--color-accent-primary)] transition-colors resize-none">{{ old('message') }}</textarea>
                            @error('message')<span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                        </div>

                        <button type="submit" class="w-full bg-[var(--color-accent-primary)] hover:bg-[var(--color-accent-hover)] text-black font-bold py-4 px-8 rounded-xl shadow-[var(--shadow-glow)] transition-all flex items-center justify-center gap-2 group mt-4">
                            <span>{{ __('Send Message') }}</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </main>
</x-layouts.app>
