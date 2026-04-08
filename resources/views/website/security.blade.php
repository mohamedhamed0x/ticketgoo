<x-layouts.app>
    @section('title', __('Security Settings'))

    <div class="bg-[#ffffff] pb-16 pt-24 min-h-screen text-[#191c1e]">
        <div class="mx-auto max-w-7xl px-6 md:px-10">
            <!-- Header -->
            <div class="mb-10 text-center md:text-left">
                <h1 class="font-['Plus_Jakarta_Sans'] text-4xl font-black italic tracking-tight md:text-5xl">{{ __('Security Settings') }}</h1>
                <p class="mt-2 text-[#44474d]">{{ __('Manage your password and account security.') }}</p>
            </div>

            <div class="grid gap-10 md:grid-cols-[280px_1fr] lg:grid-cols-[320px_1fr]">
                
                <!-- Sidebar -->
                <aside>
                    <x-website.components.dashboard-sidebar />
                </aside>

                <!-- Main Content -->
                <main class="space-y-6">

                    <!-- Password Card -->
                    <div class="rounded-2xl border border-[#c5c6cd]/70 bg-white p-6 shadow-[0_8px_24px_rgba(25,28,30,0.06)] md:p-8">
                        <div class="mb-6 flex items-center justify-between border-b border-[#d5d7dd] pb-4">
                            <h2 class="font-['Plus_Jakarta_Sans'] text-2xl font-bold text-[#191c1e]">{{ __('Change Password') }}</h2>
                        </div>
                        
                        <form id="passwordForm" method="POST" action="{{ route('profile.password') }}" class="space-y-6 max-w-lg">
                            @csrf
                            @method('PUT')
                            
                            <div>
                                <label for="current_password" class="mb-2 block text-sm font-semibold text-[#6a6f77]">{{ __('Current password') }} <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="password" id="current_password" name="current_password" required class="w-full rounded-xl border border-[#c5c6cd] bg-[#f8faff] px-4 py-3 text-[#191c1e] focus:border-[#1D4ED8] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1D4ED8] pr-12">
                                    <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#6a6f77] hover:text-[#191c1e]" onclick="togglePassword('current_password', this)">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </button>
                                </div>
                                @error('current_password')<span class="mt-1 block text-sm text-red-500">{{ $message }}</span>@enderror
                            </div>

                            <div>
                                <label for="password" class="mb-2 block text-sm font-semibold text-[#6a6f77]">{{ __('New password') }} <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="password" id="password" name="password" required class="w-full rounded-xl border border-[#c5c6cd] bg-[#f8faff] px-4 py-3 text-[#191c1e] focus:border-[#1D4ED8] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1D4ED8] pr-12">
                                    <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#6a6f77] hover:text-[#191c1e]" onclick="togglePassword('password', this)">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </button>
                                </div>
                                @error('password')<span class="mt-1 block text-sm text-red-500">{{ $message }}</span>@enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#6a6f77]">{{ __('Confirm new password') }} <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full rounded-xl border border-[#c5c6cd] bg-[#f8faff] px-4 py-3 text-[#191c1e] focus:border-[#1D4ED8] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1D4ED8] pr-12">
                                    <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#6a6f77] hover:text-[#191c1e]" onclick="togglePassword('password_confirmation', this)">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </button>
                                </div>
                                @error('password_confirmation')<span class="mt-1 block text-sm text-red-500">{{ $message }}</span>@enderror
                            </div>

                            <button type="submit" class="rounded-xl bg-[#1D4ED8] px-6 py-3 font-bold text-white shadow-md transition-transform hover:-translate-y-0.5">{{ __('Update Password') }}</button>
                        </form>
                    </div>

                    <!-- Delete Account Card -->
                    <div class="rounded-2xl border border-red-200 bg-[#fff5f5] p-6 shadow-[0_8px_24px_rgba(25,28,30,0.06)] md:p-8">
                        <div class="mb-4 flex items-center gap-3 border-b border-red-100 pb-4 text-red-600">
                            <span class="material-symbols-outlined text-[28px]">warning</span>
                            <h2 class="font-['Plus_Jakarta_Sans'] text-2xl font-bold">{{ __('Danger Area') }}</h2>
                        </div>
                        <p class="mb-6 text-[#191c1e]">{{ __('Once you delete your account, there is no going back. Please be certain.') }}</p>
                        <button type="button" class="rounded-xl bg-red-600 px-6 py-3 font-bold text-white shadow-md transition-transform hover:-translate-y-0.5" onclick="document.getElementById('deleteModal').classList.remove('hidden')">{{ __('Delete Account') }}</button>
                    </div>

                </main>
            </div>
        </div>
    </div>

    <!-- Delete Modal Overlay -->
    <div id="deleteModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl md:p-8">
            <div class="mb-6 flex items-center justify-between">
                <h4 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-red-600">{{ __('Confirm Deletion') }}</h4>
                <button type="button" class="text-[#6a6f77] hover:text-[#191c1e]" onclick="document.getElementById('deleteModal').classList.add('hidden')">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <p class="mb-6 text-sm text-[#44474d]">{{ __("Please enter the verification code sent to your email to confirm account deletion.") }}</p>
            
            <div class="mb-6 flex justify-between gap-2" id="verification-inputs">
                @for ($i = 0; $i < 6; $i++)
                    <input type="text" class="verification-input h-12 w-12 rounded-xl border border-[#c5c6cd] bg-[#f8faff] text-center text-xl font-bold focus:border-[#1D4ED8] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1D4ED8]" maxlength="1">
                @endfor
            </div>
            
            <div class="flex gap-3">
                <button type="button" class="flex-1 rounded-xl bg-[#f4f6f8] px-4 py-3 font-bold text-[#44474d] transition-colors hover:bg-[#eef1f4]" onclick="document.getElementById('deleteModal').classList.add('hidden')">{{ __('Cancel') }}</button>
                <button type="button" class="flex-1 rounded-xl bg-red-600 px-4 py-3 font-bold text-white shadow-md transition-transform hover:-translate-y-0.5" onclick="deleteAccount()">{{ __('Delete Permanently') }}</button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function togglePassword(fieldId, btn) {
            const field = document.getElementById(fieldId);
            const icon = btn.querySelector('.material-symbols-outlined');
            if (field.type === 'password') {
                field.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                field.type = 'password';
                icon.textContent = 'visibility';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.verification-input');
            inputs.forEach((input, index) => {
                input.addEventListener('input', function() {
                    if (this.value.length === 1 && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && this.value === '' && index > 0) {
                        inputs[index - 1].focus();
                    }
                });
            });
        });

        function deleteAccount() {
            const inputs = document.querySelectorAll('.verification-input');
            const code = Array.from(inputs).map(input => input.value).join('');
            if (code.length !== 6) {
                alert('Please enter the complete 6-digit verification code');
                return;
            }
            alert('Account deletion initiated. You will receive a confirmation email.');
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
    @endpush
</x-layouts.app>
