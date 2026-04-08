@extends('website.layouts.app')

@section('title', __('Verify Your Account'))

@section('content')
    @php
        $cart = session('cart', []);
        $email = session('email');
    @endphp

    <main class="min-h-screen bg-[#eef1f4]" style="padding-top: calc(var(--site-nav-offset, 84px) + 1.5rem); padding-bottom: 3rem;">
        <div class="container mx-auto px-4 lg:px-6">
            <div class="{{ count($cart) ? 'grid gap-6 lg:grid-cols-12 lg:items-start' : 'mx-auto max-w-2xl' }}">
                <section class="{{ count($cart) ? 'lg:col-span-7 xl:col-span-8' : '' }}">
                    <div class="rounded-3xl border border-[#d5d7dd] bg-white p-6 shadow-[0_16px_36px_rgba(25,28,30,0.09)] sm:p-8">
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                onclick="history.back()"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#d5d7dd] text-lg font-bold text-[#191c1e] transition hover:border-[#191c1e]"
                                aria-label="{{ __('Go back') }}"
                            >
                                ←
                            </button>
                            <h1 class="font-['Plus_Jakarta_Sans'] text-2xl font-black italic text-[#191c1e] sm:text-3xl">
                                {{ __('Verify Your Account') }}
                            </h1>
                        </div>

                        <p class="mt-4 text-sm text-[#44474d] sm:text-base">
                            {{ __('A verification code has been sent to your email address') }}
                            <span class="mt-1 block font-semibold text-[#191c1e]">{{ $email ?: __('your account email') }}</span>
                        </p>

                        @if(session('warning'))
                            <div class="mt-4 rounded-xl border border-[#fdba74] bg-[#fff7ed] px-4 py-3 text-sm font-semibold text-[#9a3412]">
                                {{ session('warning') }}
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="mt-4 rounded-xl border border-[#86efac] bg-[#f0fdf4] px-4 py-3 text-sm font-semibold text-[#166534]">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form class="otp-form mt-6" method="POST" action="{{ route('otp.verify') }}" novalidate>
                            @csrf

                            <div class="code-inputs grid gap-2 sm:gap-3" style="grid-template-columns: repeat(6, minmax(0, 1fr));">
                                @for($i = 0; $i < 6; $i++)
                                    <input
                                        id="otp_digit_{{ $i }}"
                                        type="text"
                                        class="code-input h-12 w-full rounded-xl border border-[#d5d7dd] bg-white text-center text-xl font-black text-[#191c1e] outline-none transition focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/20 sm:h-14"
                                        maxlength="1"
                                        inputmode="numeric"
                                        pattern="[0-9]*"
                                        placeholder="•"
                                        autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                                        aria-label="{{ __('OTP Digit :number', ['number' => $i + 1]) }}"
                                    >
                                @endfor
                            </div>

                            <input type="hidden" name="code" id="otp_code">

                            @error('code')
                                <span class="otp-error-text mt-3 block text-sm font-semibold text-[#dc2626]">{{ $message }}</span>
                            @enderror

                            <button
                                type="submit"
                                class="verify-button mt-6 inline-flex w-full items-center justify-center rounded-xl bg-[#F97316] px-6 py-3 text-sm font-black uppercase tracking-[0.12em] text-black transition hover:brightness-95 disabled:cursor-not-allowed disabled:brightness-90"
                                disabled
                            >
                                {{ __('Verify') }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('otp.resend') }}" class="mt-4 text-center">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center text-sm font-semibold text-[#1D4ED8] transition hover:text-[#1E3A8A]">
                                {{ __('Resend Code') }}
                            </button>
                        </form>
                    </div>
                </section>

                @if(count($cart))
                    <aside class="lg:col-span-5 xl:col-span-4">
                        @include('website.components.booking-summary', ['showCouponInput' => false, 'editable' => false])
                    </aside>
                @endif
            </div>
        </div>
    </main>
@endsection

@push('styles')
    <style>
        .shake {
            animation: otp-shake 0.35s ease-in-out;
        }

        @keyframes otp-shake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-5px); }
            40% { transform: translateX(5px); }
            60% { transform: translateX(-3px); }
            80% { transform: translateX(3px); }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('.otp-form');
            if (!form) {
                return;
            }

            const inputs = Array.from(form.querySelectorAll('.code-input'));
            const verifyButton = form.querySelector('.verify-button');
            const hiddenOtp = document.getElementById('otp_code');

            const updateButtonState = () => {
                const complete = inputs.every((input) => input.value.length === 1);
                if (verifyButton) {
                    verifyButton.disabled = !complete;
                }
            };

            inputs.forEach((input, index) => {
                input.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 1);

                    if (this.value && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }

                    updateButtonState();
                });

                input.addEventListener('keydown', function (event) {
                    if (event.key === 'Backspace' && !this.value && index > 0) {
                        inputs[index - 1].focus();
                    }
                });

                input.addEventListener('paste', function (event) {
                    const pasted = (event.clipboardData || window.clipboardData)
                        .getData('text')
                        .replace(/\D/g, '')
                        .slice(0, 6);

                    if (!pasted) {
                        return;
                    }

                    event.preventDefault();

                    pasted.split('').forEach((digit, digitIndex) => {
                        if (inputs[digitIndex]) {
                            inputs[digitIndex].value = digit;
                        }
                    });

                    inputs[Math.min(pasted.length, inputs.length) - 1].focus();
                    updateButtonState();
                });
            });

            form.addEventListener('submit', function () {
                hiddenOtp.value = inputs.map((input) => input.value).join('');
            });

            if (document.querySelector('.otp-error-text')) {
                const container = form.querySelector('.code-inputs');
                if (container) {
                    container.classList.add('shake');
                }

                inputs.forEach((input) => {
                    input.value = '';
                });

                if (inputs[0]) {
                    inputs[0].focus();
                }

                updateButtonState();
            }
        });
    </script>
@endpush

