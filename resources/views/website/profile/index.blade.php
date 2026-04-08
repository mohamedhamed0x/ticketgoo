<x-layouts.app>
    @section('title', __('My Profile'))

    <!-- Modern Profile layout referencing the "Profile.html" (S6-03) -->
    <main class="min-h-screen bg-[var(--color-bg-base)] pt-24 pb-12">
        <div class="container mx-auto px-4 lg:px-6">
            
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl md:text-4xl font-bold font-heading text-[var(--color-text-primary)] tracking-wide">
                    {{ __('Welcome Back,') }} <span class="text-[var(--color-accent-primary)]">{{ auth()->user()->first_name ?? 'Fan' }}</span>
                </h1>
                <p class="text-[var(--color-text-secondary)] mt-2">{{ __('Manage your account settings, security, and ticket orders.') }}</p>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                
                <!-- Left Sidebar (Tabs) -->
                <aside class="w-full lg:w-1/4">
                    <div class="bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-2xl p-4 sticky top-28 shadow-glass">
                        
                        <!-- Avatar / Summary -->
                        <div class="flex items-center gap-4 border-b border-[var(--color-glass-border)] pb-6 mb-6 px-2 pt-2">
                            <div class="w-16 h-16 rounded-full bg-[var(--color-bg-surface-2)] border-2 border-[var(--color-accent-primary)] flex items-center justify-center text-xl font-bold text-[var(--color-text-primary)] shadow-[var(--shadow-glow)]">
                                {{ substr(auth()->user()->first_name ?? 'F', 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-[var(--color-text-primary)]">{{ auth()->user()->full_name ?? 'Ticket Fan' }}</h3>
                                <p class="text-xs text-[var(--color-text-tertiary)]">{{ auth()->user()->email ?? 'user@example.com' }}</p>
                            </div>
                        </div>

                        <!-- Navigation Tabs -->
                        <nav class="flex flex-col gap-2" id="profile-tabs">
                            <button data-target="tab-personal" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 bg-[var(--color-bg-surface-2)] text-[var(--color-text-primary)] border-l-2 border-[var(--color-accent-primary)]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                {{ __('Personal Info') }}
                            </button>
                            
                            <button data-target="tab-security" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 text-[var(--color-text-secondary)] hover:bg-[var(--color-border-hover)] hover:text-[var(--color-text-primary)] border-l-2 border-transparent">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                {{ __('Security') }}
                            </button>

                            <button data-target="tab-orders" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 text-[var(--color-text-secondary)] hover:bg-[var(--color-border-hover)] hover:text-[var(--color-text-primary)] border-l-2 border-transparent relative">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                {{ __('Order History') }}
                                <!-- Badge Example -->
                                <span class="absolute right-4 bg-[var(--color-accent-primary)] text-black text-[10px] font-bold px-2 py-0.5 rounded-full shadow-[var(--shadow-glow)]">2</span>
                            </button>
                        </nav>

                        <!-- Logout Button -->
                        <div class="mt-8 px-2 pt-6 border-t border-[var(--color-glass-border)]">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex justify-between items-center px-4 py-3 rounded-xl text-sm font-medium text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors">
                                    {{ __('Log out') }}
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>

                <!-- Right Content Area -->
                <div class="w-full lg:w-3/4 min-h-[500px]">
                    
                    <!-- TAB 1: Personal Info -->
                    <div id="tab-personal" class="profile-tab-content block animate-fade-in-up">
                        <div class="bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-2xl p-6 md:p-8 shadow-[var(--shadow-glass)]">
                            <h2 class="text-2xl font-bold font-heading text-[var(--color-text-primary)] border-b border-[var(--color-glass-border)] pb-4 mb-6">
                                {{ __('Personal Details') }}
                            </h2>

                            <form action="" method="POST" class="space-y-6">
                                @csrf
                                @method('PUT')
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-2">{{ __('First Name') }}</label>
                                        <input type="text" name="first_name" value="{{ auth()->user()->first_name ?? '' }}" class="w-full px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-primary)] focus:outline-none focus:border-[var(--color-accent-primary)] transition-colors">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-2">{{ __('Last Name') }}</label>
                                        <input type="text" name="last_name" value="{{ auth()->user()->last_name ?? '' }}" class="w-full px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-primary)] focus:outline-none focus:border-[var(--color-accent-primary)] transition-colors">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-2">{{ __('Email Address') }} (Read Only)</label>
                                        <input type="email" readonly disabled value="{{ auth()->user()->email ?? '' }}" class="w-full px-4 py-3 bg-[var(--color-bg-surface-2)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-tertiary)] cursor-not-allowed">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-2">{{ __('Phone Number') }}</label>
                                        <input type="tel" name="phone" value="{{ auth()->user()->phone ?? '' }}" class="w-full px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-primary)] focus:outline-none focus:border-[var(--color-accent-primary)] transition-colors">
                                    </div>
                                </div>

                                <div class="flex justify-end pt-4 border-t border-[var(--color-glass-border)]">
                                    <button type="submit" class="bg-[var(--color-accent-primary)] hover:bg-[var(--color-accent-hover)] text-black font-bold py-3 px-8 rounded-xl transition-all duration-300 shadow-[var(--shadow-glow)]">
                                        {{ __('Save Changes') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- TAB 2: Security -->
                    <div id="tab-security" class="profile-tab-content hidden animate-fade-in-up">
                        <div class="bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-2xl p-6 md:p-8 shadow-[var(--shadow-glass)]">
                            <h2 class="text-2xl font-bold font-heading text-[var(--color-text-primary)] border-b border-[var(--color-glass-border)] pb-4 mb-6">
                                {{ __('Security Settings') }}
                            </h2>

                            <form action="" method="POST" class="space-y-6">
                                @csrf
                                @method('PUT')
                                
                                <div class="space-y-6 max-w-xl">
                                    <div>
                                        <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-2">{{ __('Current Password') }}</label>
                                        <input type="password" name="current_password" class="w-full px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-primary)] focus:outline-none focus:border-[var(--color-accent-primary)] transition-colors">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-2">{{ __('New Password') }}</label>
                                        <input type="password" name="new_password" class="w-full px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-primary)] focus:outline-none focus:border-[var(--color-accent-primary)] transition-colors">
                                        <!-- Placeholder for Password Strength Meter (S6-02 logic applies) -->
                                        <div class="h-1 w-full bg-[var(--color-bg-surface-2)] mt-2 rounded overflow-hidden">
                                            <div class="h-full bg-yellow-400 w-1/3"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-[var(--color-text-secondary)] mb-2">{{ __('Confirm Password') }}</label>
                                        <input type="password" name="new_password_confirmation" class="w-full px-4 py-3 bg-[var(--color-bg-base)] border border-[var(--color-glass-border)] rounded-xl text-[var(--color-text-primary)] focus:outline-none focus:border-[var(--color-accent-primary)] transition-colors">
                                    </div>
                                </div>

                                <div class="flex justify-start pt-6 border-t border-[var(--color-glass-border)]">
                                    <button type="submit" class="bg-[var(--color-accent-primary)] hover:bg-[var(--color-accent-hover)] text-black font-bold py-3 px-8 rounded-xl transition-all duration-300 shadow-[var(--shadow-glow)]">
                                        {{ __('Update Password') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- TAB 3: Orders History (S6-04) -->
                    <div id="tab-orders" class="profile-tab-content hidden animate-fade-in-up">
                        <div class="bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-2xl p-6 md:p-8 shadow-[var(--shadow-glass)]">
                            <h2 class="text-2xl font-bold font-heading text-[var(--color-text-primary)] border-b border-[var(--color-glass-border)] pb-4 mb-6 flex justify-between items-center">
                                {{ __('My Tickets') }}
                                <span class="text-sm font-normal text-[var(--color-text-tertiary)] bg-[var(--color-bg-surface-2)] px-3 py-1 rounded-full border border-[var(--color-glass-border)]">{{ __('Total: 2 Orders') }}</span>
                            </h2>

                            <!-- Example Order Block -->
                            <div class="bg-[var(--color-bg-surface-2)] border border-[var(--color-glass-border)] rounded-xl overflow-hidden hover:border-[var(--color-accent-primary)] transition-colors mb-6">
                                <!-- Order Header -->
                                <div class="bg-[var(--color-bg-base)] p-4 border-b border-[var(--color-glass-border)] flex flex-wrap justify-between items-center gap-4">
                                    <div>
                                        <span class="text-[var(--color-text-secondary)] text-xs uppercase tracking-wide">{{ __('Order ID') }}</span>
                                        <p class="text-[var(--color-text-primary)] font-bold font-mono">#ORD-99A8F</p>
                                    </div>
                                    <div>
                                        <span class="text-[var(--color-text-secondary)] text-xs uppercase tracking-wide">{{ __('Date') }}</span>
                                        <p class="text-[var(--color-text-primary)]">Oct 14, 2025</p>
                                    </div>
                                    <div>
                                        <span class="text-[var(--color-text-secondary)] text-xs uppercase tracking-wide">{{ __('Status') }}</span>
                                        <p class="text-orange-500 font-bold">&#x25CF; Paid & Issued</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[var(--color-text-secondary)] text-xs uppercase tracking-wide">{{ __('Amount') }}</span>
                                        <p class="text-[var(--color-text-primary)] font-bold text-lg">LE 1,500</p>
                                    </div>
                                </div>
                                <!-- Order Body -->
                                <div class="p-4 flex gap-6 items-center">
                                    <div class="w-16 h-16 rounded overflow-hidden flex-shrink-0">
                                        <img src="{{ asset('website-assets/images/ahly2.png') }}" alt="Match Logo" class="w-full h-full object-cover opacity-80 mix-blend-screen bg-gray-900">
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-lg font-bold text-[var(--color-text-primary)] mb-1">Al Ahly SC vs Zamalek SC</h4>
                                        <p class="text-sm text-[var(--color-text-secondary)]">Cairo International Stadium • VIP Block A</p>
                                        <p class="text-xs text-[var(--color-text-tertiary)] mt-1">3 Tickets (Adult x2, Child x1)</p>
                                    </div>
                                    <div>
                                        <a href="#" class="px-4 py-2 bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] hover:bg-[var(--color-bg-surface-base)] text-[var(--color-text-primary)] text-sm font-bold rounded-lg transition-colors">
                                            {{ __('View E-Tickets') }}
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = document.querySelectorAll('#profile-tabs button');
            const contents = document.querySelectorAll('.profile-tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    // Reset all tabs UI
                    tabs.forEach(t => {
                        t.classList.remove('bg-[var(--color-bg-surface-2)]', 'text-[var(--color-text-primary)]', 'border-[var(--color-accent-primary)]');
                        t.classList.add('text-[var(--color-text-secondary)]', 'border-transparent');
                    });
                    
                    // Set Active Tab UI
                    tab.classList.add('bg-[var(--color-bg-surface-2)]', 'text-[var(--color-text-primary)]', 'border-[var(--color-accent-primary)]');
                    tab.classList.remove('text-[var(--color-text-secondary)]', 'border-transparent');

                    // Switch content
                    const targetId = tab.getAttribute('data-target');
                    contents.forEach(ct => {
                        if (ct.id === targetId) {
                            ct.classList.remove('hidden');
                            ct.classList.add('block', 'animate-fade-in-up');
                        } else {
                            ct.classList.add('hidden');
                            ct.classList.remove('block', 'animate-fade-in-up');
                        }
                    });
                });
            });
        });
    </script>
    @endpush
</x-layouts.app>
