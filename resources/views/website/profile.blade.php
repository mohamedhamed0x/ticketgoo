<x-layouts.app>
    @section('title', __('Profile'))

    @push('header')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>
    @endpush

    <div class="bg-[#ffffff] pb-16 pt-24 min-h-screen text-[#191c1e]">
        <div class="mx-auto max-w-7xl px-6 md:px-10">
            <!-- Header -->
            <div class="mb-10 text-center md:text-left">
                <h1 class="font-['Plus_Jakarta_Sans'] text-4xl font-black italic tracking-tight md:text-5xl">{{ __('Profile') }}</h1>
                <p class="mt-2 text-[#44474d]">{{ __('All your data in one place and you can manage your account') }}</p>
            </div>

            <div class="grid gap-10 md:grid-cols-[280px_1fr] lg:grid-cols-[320px_1fr]">
                
                <!-- Sidebar -->
                <aside>
                    <x-website.components.dashboard-sidebar />
                </aside>

                <!-- Main Content -->
                <main class="space-y-6">

                    <!-- Profile Information Card -->
                    <div class="rounded-2xl border border-[#c5c6cd]/70 bg-white p-6 shadow-[0_8px_24px_rgba(25,28,30,0.06)] md:p-8">
                        <h2 class="mb-6 border-b border-[#d5d7dd] pb-4 font-['Plus_Jakarta_Sans'] text-2xl font-bold text-[#191c1e]">{{ __('Personal Details') }}</h2>
                        
                        <div class="space-y-6">
                            <!-- Name Field -->
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 py-3 border-b border-[#eef1f4] last:border-0 relative">
                                <div>
                                    <span class="block text-sm font-semibold text-[#6a6f77] mb-1">{{ __('Full Name') }}</span>
                                    <span class="text-lg font-bold text-[#191c1e]">{{ $user->name ?? $user->first_name }}</span>
                                </div>
                                <button type="button" class="text-sm font-bold text-[#1D4ED8] hover:underline" onclick="toggleEdit('name-form')">{{ __('Edit') }}</button>
                                
                                <!-- Edit Form Overlay (Hidden by default) -->
                                <div id="name-form" class="hidden absolute inset-0 bg-white z-10 flex items-center justify-between gap-4 pr-2">
                                    <form method="POST" action="{{ route('profile.update') }}" class="flex-1 flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ old('name', $user->name ?? $user->first_name) }}" class="flex-1 rounded-lg border border-[#c5c6cd] px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]" required placeholder="{{ __('Full Name') }}">
                                        <button type="submit" class="rounded-lg bg-[#1D4ED8] px-4 py-2 text-sm font-bold text-white hover:brightness-110">{{ __('Save') }}</button>
                                        <button type="button" class="rounded-lg bg-[#f4f6f8] px-4 py-2 text-sm font-semibold text-[#44474d] hover:bg-[#eef1f4]" onclick="toggleEdit('name-form')">{{ __('Cancel') }}</button>
                                    </form>
                                </div>
                            </div>

                            <!-- Email Field -->
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 py-3 border-b border-[#eef1f4] last:border-0 relative">
                                <div>
                                    <span class="block text-sm font-semibold text-[#6a6f77] mb-1">{{ __('Email Address') }}</span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-lg font-bold text-[#191c1e]">{{ $user->email }}</span>
                                        @if($user->email_verified_at)
                                            <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-bold text-green-800">
                                                <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                                {{ __('Verified') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-orange-100 px-2.5 py-0.5 text-xs font-bold text-orange-800">
                                                {{ __('Unverified') }}
                                            </span>
                                            <button type="button" class="text-xs font-bold text-[#1D4ED8] hover:underline ml-2" onclick="document.getElementById('verifyEmailModal').classList.remove('hidden')">{{ __('Verify now') }}</button>
                                        @endif
                                    </div>
                                </div>
                                <button type="button" class="text-sm font-bold text-[#1D4ED8] hover:underline" onclick="toggleEdit('email-form')">{{ __('Edit') }}</button>
                                
                                <!-- Edit Form Overlay -->
                                <div id="email-form" class="hidden absolute inset-0 bg-white z-10 flex items-center justify-between gap-4 pr-2">
                                    <form method="POST" action="{{ route('profile.update') }}" class="flex-1 flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="flex-1 rounded-lg border border-[#c5c6cd] px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]" required placeholder="{{ __('Email Address') }}">
                                        <button type="submit" class="rounded-lg bg-[#1D4ED8] px-4 py-2 text-sm font-bold text-white hover:brightness-110">{{ __('Save') }}</button>
                                        <button type="button" class="rounded-lg bg-[#f4f6f8] px-4 py-2 text-sm font-semibold text-[#44474d] hover:bg-[#eef1f4]" onclick="toggleEdit('email-form')">{{ __('Cancel') }}</button>
                                    </form>
                                </div>
                            </div>

                            <!-- Phone Field -->
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 py-3 border-b border-[#eef1f4] last:border-0 relative">
                                <div>
                                    <span class="block text-sm font-semibold text-[#6a6f77] mb-1">{{ __('Phone Number') }}</span>
                                    <span class="text-lg font-bold text-[#191c1e]">{{ $user->phone ?? __('Not Provided') }}</span>
                                </div>
                                <button type="button" class="text-sm font-bold text-[#1D4ED8] hover:underline" onclick="toggleEdit('phone-form')">{{ __('Edit') }}</button>
                                
                                <!-- Edit Form Overlay -->
                                <div id="phone-form" class="hidden absolute inset-0 bg-white z-10 flex items-center justify-between gap-4 pl-2 pr-2">
                                    <form method="POST" action="{{ route('profile.update') }}" id="phone-edit-form" class="flex-1 flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <div class="relative w-full z-20">
                                            <input type="tel" id="phone" class="w-full rounded-lg border border-[#c5c6cd] px-3 py-2 text-sm focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]">
                                        </div>
                                        <input type="hidden" name="phone" id="phone_full" value="{{ old('phone', $user->phone) }}">
                                        <button type="submit" class="rounded-lg bg-[#1D4ED8] px-4 py-2 text-sm font-bold text-white hover:brightness-110">{{ __('Save') }}</button>
                                        <button type="button" class="rounded-lg bg-[#f4f6f8] px-4 py-2 text-sm font-semibold text-[#44474d] hover:bg-[#eef1f4]" onclick="toggleEdit('phone-form')">{{ __('Cancel') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Validation Errors -->
                        @if($errors->any())
                            <div class="mt-6 rounded-xl bg-red-50 p-4 text-sm text-red-600 border border-red-100">
                                <ul class="list-inside list-disc">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </main>
            </div>
        </div>
    </div>

    <!-- Verify Email Modal Backdrop -->
    @if(!$user->email_verified_at)
    <div id="verifyEmailModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl md:p-8">
            <div class="mb-6 flex items-center justify-between">
                <h4 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-[#191c1e]">{{ __('Verify Email') }}</h4>
                <button type="button" class="text-[#6a6f77] hover:text-[#191c1e]" onclick="document.getElementById('verifyEmailModal').classList.add('hidden')">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <form method="POST" action="{{ route('profile.verifyEmail') }}">
                @csrf
                <p class="mb-6 text-sm text-[#44474d]">{{ __("We've sent a verification code to your email address. Please enter the 6-digit code below to verify your account.") }}</p>
                <div class="mb-6">
                    <input type="text" name="otp" maxlength="6" class="w-full rounded-xl border border-[#c5c6cd] bg-[#f8faff] px-4 py-4 text-center text-2xl font-bold tracking-[0.2em] focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]" placeholder="------">
                </div>
                <div class="flex gap-3">
                    <button type="button" class="flex-1 rounded-xl bg-[#f4f6f8] px-4 py-3 font-bold text-[#44474d] transition-colors hover:bg-[#eef1f4]" onclick="document.getElementById('verifyEmailModal').classList.add('hidden')">{{ __('Cancel') }}</button>
                    <button type="submit" class="flex-1 rounded-xl bg-[#1D4ED8] px-4 py-3 font-bold text-white shadow-[0_4px_14px_rgba(29,78,216,0.39)] transition-transform hover:scale-[1.02]">{{ __('Verify Email') }}</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
        <script>
            function toggleEdit(id) {
                const el = document.getElementById(id);
                if (el.classList.contains('hidden')) {
                    el.classList.remove('hidden');
                } else {
                    el.classList.add('hidden');
                }
            }

            document.addEventListener('DOMContentLoaded', function () {
                var input = document.getElementById('phone');
                var fullInput = document.getElementById('phone_full');
                if (input) {
                    var iti = window.intlTelInput(input, {
                        initialCountry: 'auto',
                        preferredCountries: ['eg','sa','ae','kw','us','gb'],
                        separateDialCode: true,
                        utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js',
                        geoIpLookup: function(callback) {
                            fetch('https://ipinfo.io/json', { headers: { 'Accept': 'application/json' } })
                                .then(function(resp) { return resp.json(); })
                                .then(function(resp) {
                                    var countryCode = resp && resp.country ? resp.country : 'us';
                                    callback(countryCode);
                                })
                                .catch(function() { callback('us'); });
                        }
                    });
                    
                    if (fullInput.value) {
                        iti.setNumber(fullInput.value);
                    }
                    
                    var form = document.getElementById('phone-edit-form');
                    if (form) {
                        form.addEventListener('submit', function (e) {
                            if (!iti.isValidNumber()) {
                                e.preventDefault();
                                alert('{{ __('Invalid phone number') }}');
                            } else {
                                fullInput.value = iti.getNumber();
                            }
                        });
                    }
                }
            });
        </script>
    @endpush
</x-layouts.app>
