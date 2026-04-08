/**
 * Order Review Modal Logic
 */
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('order-review-modal');
    if (!modal) return;

    const backdrop = document.getElementById('order-review-backdrop');
    const box = document.getElementById('order-review-box');
    const btnClose = document.getElementById('btn-close-modal');
    
    // Elements to populate
    const modalLines = document.getElementById('modal-order-lines');
    const modalSubtotal = document.getElementById('modal-subtotal');
    const modalFees = document.getElementById('modal-fees');
    const modalTotal = document.getElementById('modal-total');
    
    // We attach to the details form to intercept the submit
    const checkoutDetailsForm = document.getElementById('checkoutDetailsForm');
    const btnConfirmPay = document.getElementById('btn-confirm-pay');
    
    let isConfirmed = false;

    function openModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Populate data by borrowing logic directly from the side DOM (Or global JS var state if extended)
        // Since the contact info page has these rendered via Blade, we can extract text content:
        
        // Grab items from sticky summary sidebar (class: space-y-4 mb-4 max-h-[30vh])
        // It's a quick DOM scrape strategy ensuring visual consistency
        const summaryCard = document.querySelector('aside .bg-\\[var\\(--color-bg-surface-1\\)\\] .space-y-4');
        if (summaryCard && modalLines) {
            modalLines.innerHTML = summaryCard.innerHTML;
        }

        // Subtotal, Fees, Total (Scraping the DOM spans or you can inject standard JS variables via blade window.orderState)
        // Let's read from the final rendered texts for robustness
        const textNodes = document.querySelectorAll('aside .bg-\\[var\\(--color-bg-surface-1\\)\\] .text-\\[var\\(--color-text-secondary\\)\\] + span');
        const totalNode = document.querySelector('aside .bg-\\[var\\(--color-bg-surface-1\\)\\] .text-2xl');
        
        if (textNodes.length >= 2 && totalNode) {
             modalSubtotal.textContent = textNodes[0].textContent;
             modalFees.textContent = textNodes[1].textContent;
             modalTotal.textContent = totalNode.textContent;
        }

        // Trigger animation
        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            box.classList.remove('scale-95', 'opacity-0');
            box.classList.add('scale-100', 'opacity-100');
        });
        
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        backdrop.classList.add('opacity-0');
        box.classList.remove('scale-100', 'opacity-100');
        box.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }, 300);
    }

    if (btnClose && backdrop) {
        btnClose.addEventListener('click', closeModal);
        backdrop.addEventListener('click', closeModal);
    }

    // Intercept main form
    if (checkoutDetailsForm) {
        checkoutDetailsForm.addEventListener('submit', (e) => {
            if (!isConfirmed) {
                e.preventDefault();
                // Validate form manually if needed, else HTML5 validation handles the required fields prior to 'submit' firing
                openModal();
            }
        });
    }

    // Actual submission
    if (btnConfirmPay && checkoutDetailsForm) {
        btnConfirmPay.addEventListener('click', () => {
            isConfirmed = true;
            btnConfirmPay.disabled = true;
            btnConfirmPay.classList.add('opacity-80', 'cursor-wait');
            
            // Toggle spinners
            const textSpan = btnConfirmPay.querySelector('span:nth-child(1)');
            const spinner = btnConfirmPay.querySelector('.btn-spinner');
            
            if (textSpan) textSpan.classList.add('hidden');
            if (spinner) spinner.classList.remove('hidden');

            // Optionally: close it or let redirection happen
            checkoutDetailsForm.submit();
        });
    }
});
