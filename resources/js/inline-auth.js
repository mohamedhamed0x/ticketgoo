/**
 * Inline Auth & Checkout Logic
 * Handles OTP verification for guests, promo code application, and form validations.
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Inline Auth (Guest -> Email/OTP)
    const inlineAuthContainer = document.getElementById('inlineCheckoutAuth');
    if (inlineAuthContainer) {
        const loginForm = document.getElementById('inline-login-form');
        const optStep = document.getElementById('inline-otp-step');
        const btnInlineSubmit = document.getElementById('btn-inline-submit');
        const inlineSpinner = document.getElementById('inline-spinner');
        const emailError = document.getElementById('inline-email-error');
        const emailInput = document.getElementById('inline-email');
        
        const isOtpRequired = inlineAuthContainer.dataset.otpRequired === '1';

        // Pre-open OTP if session demands it
        if (isOtpRequired) {
            loginForm.classList.add('opacity-50', 'pointer-events-none');
            emailInput.disabled = true;
            btnInlineSubmit.disabled = true;
            optStep.classList.remove('hidden');
        }

        // Email Submission
        if (loginForm) {
            loginForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                // Reset Errors via class
                emailError.classList.add('hidden');
                btnInlineSubmit.disabled = true;
                inlineSpinner.classList.remove('hidden');
                
                const formData = new FormData(loginForm);
                
                try {
                    const response = await fetch(loginForm.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Authentication failed');
                    }

                    // Success mapping logic
                    // Slide down OTP
                    loginForm.classList.add('opacity-50', 'pointer-events-none');
                    emailInput.disabled = true;
                    optStep.classList.remove('hidden');

                } catch (error) {
                    emailError.textContent = error.message;
                    emailError.classList.remove('hidden');
                } finally {
                    btnInlineSubmit.disabled = false;
                    inlineSpinner.classList.add('hidden');
                }
            });
        }

        // OTP Character Inputs Handler
        const otpInputs = document.querySelectorAll('.otp-char');
        const otpFullInput = document.getElementById('inline-otp-full');
        const otpForm = document.getElementById('inline-otp-form');
        const otpError = document.getElementById('inline-otp-error');
        const btnOtpSubmit = document.getElementById('btn-otp-submit');

        if (otpInputs.length) {
            otpInputs.forEach((input, index) => {
                // Focus next on input
                input.addEventListener('input', (e) => {
                    const val = e.target.value;
                    const isNumber = /^[0-9]$/.test(val);
                    
                    if (!isNumber) {
                        e.target.value = '';
                        return;
                    }

                    if (val && index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                    }
                    
                    checkOtpFull();
                });

                // Backspace focus previous
                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !input.value && index > 0) {
                        otpInputs[index - 1].focus();
                        otpInputs[index - 1].value = ''; // clear upon moving back
                    }
                });
                
                // Pasting full code
                input.addEventListener('paste', (e) => {
                    e.preventDefault();
                    let pastedData = (e.clipboardData || window.clipboardData).getData('text').trim();
                    pastedData = pastedData.replace(/\D/g, '').slice(0, 6);
                    
                    if (pastedData) {
                        const chars = pastedData.split('');
                        chars.forEach((char, i) => {
                            if (otpInputs[i]) {
                                otpInputs[i].value = char;
                            }
                        });
                        
                        const lastFilledIndex = Math.min(chars.length, 6) - 1;
                        otpInputs[lastFilledIndex].focus();
                        checkOtpFull();
                    }
                });
            });

            function checkOtpFull() {
                let fullCode = '';
                let isFull = true;
                otpInputs.forEach(input => {
                    if (!input.value) isFull = false;
                    fullCode += input.value;
                });
                
                otpFullInput.value = fullCode;

                if (isFull) {
                    submitOtpForm();
                }
            }

            async function submitOtpForm() {
                btnOtpSubmit.disabled = true;
                const originalText = btnOtpSubmit.textContent;
                btnOtpSubmit.textContent = 'Verifying...';
                otpError.classList.add('hidden');

                const formData = new FormData(otpForm);

                try {
                    const response = await fetch(otpForm.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'OTP verification failed');
                    }

                    // Reload page to show billing form if authenticated securely
                    window.location.reload();

                } catch (error) {
                    otpError.textContent = error.message;
                    otpError.classList.remove('hidden');
                    btnOtpSubmit.disabled = false;
                    btnOtpSubmit.textContent = originalText;
                }
            }
        }
    }


    // 2. Billing Form Submit Button Animation
    const checkoutDetailsForm = document.getElementById('checkoutDetailsForm');
    const btnProceedPayment = document.getElementById('btn-proceed-payment');
    
    if (checkoutDetailsForm && btnProceedPayment) {
        checkoutDetailsForm.addEventListener('submit', () => {
            btnProceedPayment.disabled = true;
            btnProceedPayment.classList.add('opacity-80', 'cursor-wait');
            const svgArrow = btnProceedPayment.querySelector('svg:not(.submit-spinner)');
            const spinner = btnProceedPayment.querySelector('.submit-spinner');
            
            if(svgArrow) svgArrow.classList.add('hidden');
            if(spinner) spinner.classList.remove('hidden');
        });
    }


    // 3. Promo Code Application Placeholder (for UI only logic until endpoint is hit)
    const btnApplyPromo = document.getElementById('btn-apply-promo');
    const promoInput = document.getElementById('promo_code');
    const promoMessage = document.getElementById('promo-message');

    if (btnApplyPromo && promoInput) {
        btnApplyPromo.addEventListener('click', () => {
            const code = promoInput.value.trim().toUpperCase();
            if(!code) return;
            
            btnApplyPromo.disabled = true;
            btnApplyPromo.textContent = '...';

            // Simulate AJAX request mapping to valid promo logic
            setTimeout(() => {
                if(code === 'DISCOUNT10') {
                    promoMessage.textContent = "Promo applied! 10% off.";
                    promoMessage.className = "text-xs mt-2 text-[var(--color-success)] block";
                } else {
                    promoMessage.textContent = "Invalid promo code.";
                    promoMessage.className = "text-xs mt-2 text-[var(--color-warning)] block";
                }
                btnApplyPromo.disabled = false;
                btnApplyPromo.textContent = 'Apply';
            }, 800);
        });
    }

});
