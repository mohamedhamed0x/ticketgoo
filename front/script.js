

$(document).ready(() => {
  // Initialize Owl Carousel for Champions League matches
  $(".champions-carousel").owlCarousel({
    loop: true,
    margin: 10,
    nav: false,
    dots: true,
    autoplay: false,
    navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
    responsive: {
      0: {
        items: 1,
      },
      768: {
        items: 2,
      },
      992: {
        items: 3,
      },
      1200: {
        items: 3.5,
      },
    },
  })

  // Initialize Owl Carousel for Qualifying Round matches
  $(".qualifying-carousel").owlCarousel({
    loop: false,
    margin: 10,
    nav: false,
    dots: true,
    autoplay: false,
    navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
    responsive: {
      0: {
        items: 1,
      },
      768: {
        items: 2,
      },
      992: {
        items: 3,
      },
      1200: {
        items: 3.5,
      },
    },
  })

  // League logos now use pure CSS animation for seamless scrolling

  // Initialize Fancybox for images
  $("[data-fancybox]").fancybox({
    buttons: ["slideShow", "thumbs", "zoom", "fullScreen", "share", "close"],
    loop: false,
    protect: true,
  })

  // Smooth scrolling for anchor links
  $('a[href^="#"]').on("click", function (event) {
    var target = $(this.getAttribute("href"))
    if (target.length) {
      event.preventDefault()
      $("html, body")
        .stop()
        .animate(
          {
            scrollTop: target.offset().top - 80,
          },
          1000,
        )
    }
  })

  // Highlight current page in navigation without blocking links
  const currentPath = window.location.pathname
  $(".main-nav__link").each(function () {
    if (this.pathname === currentPath) {
      $(this).addClass("main-nav__link--active")
    }
  })

  // Button hover effects
  $(".match-card__book-btn, .hero-section__btn--primary").hover(
    function () {
      $(this).css("transform", "translateY(-2px)")
    },
    function () {
      $(this).css("transform", "translateY(0)")
    },
  )

  $(".navbar-toggler").on("click", function () {
    $(this).toggleClass("collapsed")
  })

  $(".league-logos__track").hover(
    function () {
      $(this).css("animation-play-state", "paused")
    },
    function () {
      $(this).css("animation-play-state", "running")
    },
  )
})

$(document).ready(function() {
    var $track = $(".league-logos__track");
    var $items = $track.children().clone(); // Clone all items
    $track.append($items); // Append cloned items
});

// Ticket quantities and prices
        let tickets = {
            vip: { quantity: 2, price: 300 },
            category1: { quantity: 1, price: 180 }
        };
        
        let discount = 75;
        let appliedCoupon = 'TicketGo75';

        function updateQuantity(ticketType, change) {
            const currentQuantity = tickets[ticketType].quantity;
            const newQuantity = Math.max(0, currentQuantity + change);
            
            tickets[ticketType].quantity = newQuantity;
            
            // Update display
            document.getElementById(`${ticketType}-quantity`).textContent = newQuantity;
            
            // Update price breakdown
            updatePriceBreakdown();
        }

        function updatePriceBreakdown() {
            const vipTotal = tickets.vip.quantity * tickets.vip.price;
            const category1Total = tickets.category1.quantity * tickets.category1.price;
            const subtotal = vipTotal + category1Total;
            const total = subtotal - discount;

            // Update labels and prices
            document.getElementById('vip-label').textContent = `x${tickets.vip.quantity} VIP + Premium`;
            document.getElementById('vip-price').textContent = `$${vipTotal.toFixed(2)}`;
            document.getElementById('category1-label').textContent = tickets.category1.quantity > 1 ? `x${tickets.category1.quantity} Category 1 Premium` : 'Category 1 Premium';
            document.getElementById('category1-price').textContent = `$${category1Total.toFixed(2)}`;
            document.getElementById('total-amount').textContent = `$${total.toFixed(2)}`;
        }

        function applyCoupon() {
            const couponInput = document.getElementById('coupon-input');
            if (!couponInput) return;
            const couponCode = couponInput.value.trim();

            if (couponCode && !appliedCoupon) {
                appliedCoupon = couponCode;
                document.querySelector('.coupon-code').textContent = couponCode;
                document.getElementById('applied-coupon').style.display = 'flex';
                couponInput.value = '';

                // Apply discount (for demo purposes, any coupon gives $75 discount)
                discount = 75;
                document.getElementById('discount-amount').textContent = `-$${discount.toFixed(2)}`;
                updatePriceBreakdown();
            }
        }

        function removeCoupon() {
            appliedCoupon = null;
            discount = 0;
            document.getElementById('applied-coupon').style.display = 'none';
            document.getElementById('discount-amount').textContent = `-$${discount.toFixed(2)}`;
            updatePriceBreakdown();
        }

        // Allow Enter key to apply coupon if the field exists
        const couponInputEl = document.getElementById('coupon-input');
        if (couponInputEl) {
            couponInputEl.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    applyCoupon();
                }
            });
        }


                function handleInput(input, index) {
            // Only allow numbers
            input.value = input.value.replace(/[^0-9]/g, '');
            
            // Move to next input if current is filled
            if (input.value && index < 5) {
                const nextInput = document.querySelectorAll('.code-input')[index + 1];
                nextInput.focus();
            }
            
            // Enable/disable verify button based on completion
            checkCompletion();
        }

        function checkCompletion() {
            const inputs = document.querySelectorAll('.code-input');
            const verifyButton = document.querySelector('.verify-button');
            if (!verifyButton) return;
            let allFilled = true;

            inputs.forEach(input => {
                if (!input.value) {
                    allFilled = false;
                }
            });

            verifyButton.disabled = !allFilled;
        }

        function verifyCode() {
            const inputs = document.querySelectorAll('.code-input');
            let code = '';
            
            inputs.forEach(input => {
                code += input.value;
            });
            
            if (code.length === 6) {
                console.log('[v0] Verification code:', code);
                // Here you would typically send the code to your backend
                alert('Verification code: ' + code);
            }
        }

        function goBack() {
            window.history.back();
        }

        // Handle backspace to move to previous input
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace') {
                const activeElement = document.activeElement;
                if (activeElement.classList.contains('code-input')) {
                    const inputs = Array.from(document.querySelectorAll('.code-input'));
                    const currentIndex = inputs.indexOf(activeElement);
                    
                    if (!activeElement.value && currentIndex > 0) {
                        inputs[currentIndex - 1].focus();
                    }
                }
            }
        });

        // Initialize button state
        checkCompletion();


        const billingForm = document.getElementById('billingForm');
        if (billingForm) {
            billingForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // Get form data
                const formData = new FormData(this);
                const billingData = Object.fromEntries(formData);

                console.log('[v0] Billing form submitted:', billingData);

                // Here you would typically send the data to your backend
                // For now, we'll just show an alert
                alert('Proceeding to payment...');
            });
        }

        const backArrow = document.querySelector('.back-arrow');
        if (backArrow) {
            backArrow.addEventListener('click', function() {
                window.history.back();
            });
        }

        const countrySelect = document.getElementById('country');
        if (countrySelect) {
            countrySelect.addEventListener('change', function() {
                const citySelect = document.getElementById('city');
                if (!citySelect) return;
                const country = this.value;

                // Clear current options
                citySelect.innerHTML = '';

                let cities = [];
                switch(country) {
                    case 'England':
                        cities = ['Liverpool', 'Manchester', 'London', 'Birmingham', 'Leeds', 'Sheffield', 'Bristol', 'Newcastle'];
                        break;
                    case 'Scotland':
                        cities = ['Glasgow', 'Edinburgh', 'Aberdeen', 'Dundee', 'Stirling'];
                        break;
                    case 'Wales':
                        cities = ['Cardiff', 'Swansea', 'Newport', 'Wrexham', 'Bangor'];
                        break;
                    case 'France':
                        cities = ['Paris', 'Lyon', 'Marseille', 'Toulouse', 'Nice'];
                        break;
                    case 'Germany':
                        cities = ['Berlin', 'Munich', 'Hamburg', 'Cologne', 'Frankfurt'];
                        break;
                    case 'Spain':
                        cities = ['Madrid', 'Barcelona', 'Valencia', 'Seville', 'Bilbao'];
                        break;
                    case 'Italy':
                        cities = ['Rome', 'Milan', 'Naples', 'Turin', 'Florence'];
                        break;
                    default:
                        cities = ['Liverpool'];
                }

                cities.forEach(city => {
                    const option = document.createElement('option');
                    option.value = city;
                    option.textContent = city;
                    if (city === 'Liverpool' && country === 'England') {
                        option.selected = true;
                    }
                    citySelect.appendChild(option);
                });
            });
        }

// Generic password visibility toggle for forms using .toggle-password buttons
$(document).on('click', '.toggle-password', function () {
    if ($(this).attr('onclick')) return;
    const $button = $(this);
    const $input = $button.siblings('input');
    const $icon = $button.find('i');
    $input.attr('type', $input.attr('type') === 'password' ? 'text' : 'password');
    if ($icon.length) {
        $icon.toggleClass('fa-eye fa-eye-slash');
    }
});


         var selectedPaymentMethod = 'credit';

        function selectPaymentMethod(method) {
            console.log('[v0] Selecting payment method:', method);
            selectedPaymentMethod = method;
            
            const methodOptions = document.querySelectorAll('.method-option');
            methodOptions.forEach(option => {
                option.classList.remove('active');
            });
            
            if (method === 'credit') {
                methodOptions[0].classList.add('active');
                document.getElementById('creditCardForm').style.display = 'block';
                document.getElementById('paypalForm').style.display = 'none';
            } else {
                methodOptions[1].classList.add('active');
                document.getElementById('creditCardForm').style.display = 'none';
                document.getElementById('paypalForm').style.display = 'block';
            }
            
            updateBookButton();
        }

        function formatCardNumber(input) {
            let value = input.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            input.value = formattedValue;
            updateBookButton();
        }

        function formatExpiration(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            input.value = value;
            updateBookButton();
        }

        function formatCVV(input) {
            input.value = input.value.replace(/[^0-9]/g, '');
            updateBookButton();
        }

        function updateBookButton() {
            const bookBtn = document.getElementById('bookBtn');
            if (!bookBtn) {
                console.log('[v0] Book button not found');
                return;
            }
            
            if (typeof selectedPaymentMethod === 'undefined') {
                selectedPaymentMethod = 'credit';
            }
            
            if (selectedPaymentMethod === 'paypal') {
                const paypalEmailEl = document.getElementById('paypalEmail');
                const paypalPasswordEl = document.getElementById('paypalPassword');
                
                if (!paypalEmailEl || !paypalPasswordEl) {
                    console.log('[v0] PayPal form elements not found');
                    return;
                }
                
                const paypalEmail = paypalEmailEl.value.trim();
                const paypalPassword = paypalPasswordEl.value.trim();
                
                if (paypalEmail && paypalPassword && paypalEmail.includes('@')) {
                    bookBtn.classList.add('active');
                    bookBtn.disabled = false;
                } else {
                    bookBtn.classList.remove('active');
                    bookBtn.disabled = true;
                }
                return;
            }
            
            const cardNumberEl = document.getElementById('cardNumber');
            const cardHolderEl = document.getElementById('cardHolder');
            const expirationEl = document.getElementById('expiration');
            const cvvEl = document.getElementById('cvv');
            
            if (!cardNumberEl || !cardHolderEl || !expirationEl || !cvvEl) {
                console.log('[v0] Some form elements not found');
                return;
            }
            
            const cardNumber = cardNumberEl.value.replace(/\s/g, '');
            const cardHolder = cardHolderEl.value.trim();
            const expiration = expirationEl.value;
            const cvv = cvvEl.value;
            
            if (cardNumber.length === 16 && cardHolder && expiration.length === 5 && cvv.length === 3) {
                bookBtn.classList.add('active');
                bookBtn.disabled = false;
            } else {
                bookBtn.classList.remove('active');
                bookBtn.disabled = true;
            }
        }

        function processPayment() {
            const bookBtn = document.getElementById('bookBtn');
            
            if (typeof selectedPaymentMethod === 'undefined') {
                selectedPaymentMethod = 'credit';
            }
            
            if (selectedPaymentMethod === 'paypal') {
                const paypalEmail = document.getElementById('paypalEmail').value;
                if (!paypalEmail || !paypalEmail.includes('@')) {
                    alert('Please enter a valid PayPal email');
                    return;
                }
                alert(`Redirecting to PayPal for ${paypalEmail}... Your tickets will be confirmed after payment!`);
                return;
            }
            
            if (!bookBtn || bookBtn.disabled || !bookBtn.classList.contains('active')) {
                alert('Please fill in all required fields');
                return;
            }
            
            alert('Processing payment... Your tickets will be confirmed shortly!');
        }

        function goBack() {
            window.history.back();
        }

        function initializePage() {
            if (typeof selectedPaymentMethod === 'undefined') {
                selectedPaymentMethod = 'credit';
            }
            
            const bookBtn = document.getElementById('bookBtn');
            if (bookBtn) {
                bookBtn.disabled = true;
                updateBookButton();
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initializePage);
        } else {
            initializePage();
        }



        $(function () {
            const categorySections = {
                category1: ['S_LAT2', 'S_LAT3'],
                category2: ['S_TRB2', 'S_TRB3'],
                vip: ['S_VIP_CENTER'],
                executive: ['S_EXECUTIVE'],
                teams: ['S_TEAM_ZONE'],
                other: ['S_LAT1', 'S_LAT4', 'S_TRB1', 'S_TRB4']
            };

            const svgObject = document.getElementById('stadiumMap');
            const sectionSelect = document.getElementById('sectionSelect');
            const areaSelect = document.getElementById('areaSelect');
            function clearHighlights(svgDoc) {
                svgDoc.querySelectorAll('[class*="highlight-"]').forEach(el => {
                    el.classList.remove(...Array.from(el.classList).filter(c => c.startsWith('highlight-')));
                });
            }

            function clearHoverHighlights(svgDoc) {
                svgDoc
                    .querySelectorAll('[class*="hover-"]')
                    .forEach(el => {
                        el.classList.remove(
                            ...Array.from(el.classList).filter(c => c.startsWith('hover-')),
                        );
                    });
            }

            function findSections(svgDoc, id) {
                return Array.from(
                    svgDoc.querySelectorAll(`[id="${id}"], [data-id="${id}"]`),
                );
            }

            function applyClassToFirstPath(el, className) {
                if (el.tagName.toLowerCase() === 'path') {
                    el.classList.add(className);
                } else {
                    const path = el.querySelector('path');
                    if (path) path.classList.add(className);
                }
            }

            const shapeSelector = 'path[class], polygon[class], rect[class], circle[class], ellipse[class], polyline[class]';

            function applyClassToShapes(el, className) {
                if (el.matches(shapeSelector)) {
                    el.classList.add(className);
                }
                el.querySelectorAll(shapeSelector).forEach(shape => shape.classList.add(className));
            }

            function applyHighlight(el, className) {
                if (
                    el.tagName.toLowerCase() === 'g' &&
                    el.hasAttribute('id') &&
                    !el.hasAttribute('data-id')
                ) {
                    applyClassToFirstPath(el, className);
                } else {
                    applyClassToShapes(el, className);
                }
            }

            function parseViewBoxValues(viewBox) {
                if (!viewBox) {
                    return null;
                }

                const values = viewBox
                    .trim()
                    .split(/[\s,]+/)
                    .map(Number)
                    .filter(value => !Number.isNaN(value));

                return values.length === 4 ? values : null;
            }

            function ensureViewBox(svgEl, target) {
                let values = parseViewBoxValues(svgEl.getAttribute('viewBox'));

                if (!values || values[2] === 0 || values[3] === 0) {
                    const bbox = (target || svgEl).getBBox();
                    values = [bbox.x, bbox.y, bbox.width, bbox.height];
                    svgEl.setAttribute('viewBox', values.join(' '));
                }

                return values;
            }

            if (svgObject) {
                svgObject.addEventListener('load', () => {
                    const svgDoc = svgObject.contentDocument;
                    if (!svgDoc || !sectionSelect) return;

                    const style = svgDoc.createElementNS('http://www.w3.org/2000/svg', 'style');
                    style.textContent = `
.highlight-category1 { fill: #28a745 !important; stroke: #28a745 !important; stroke-width: 2 !important; }
.highlight-category2 { fill: #007bff !important; stroke: #007bff !important; stroke-width: 2 !important; }
.highlight-vip { fill: #ffd700 !important; stroke: #ffd700 !important; stroke-width: 2 !important; }
.highlight-executive { fill: #ff5722 !important; stroke: #ff5722 !important; stroke-width: 2 !important; }
.highlight-teams { fill: #8b008b !important; stroke: #8b008b !important; stroke-width: 2 !important; }
.highlight-other { fill: #999999 !important; stroke: #999999 !important; stroke-width: 2 !important; }
.highlight-selected { fill: #ff9800 !important; stroke: #ff9800 !important; stroke-width: 2 !important; }
.highlight-area { fill: #00bcd4 !important; stroke: #00bcd4 !important; stroke-width: 2 !important; }
.hover-category1 { fill: #28a745 !important; stroke: #28a745 !important; stroke-width: 2 !important; }
.hover-category2 { fill: #007bff !important; stroke: #007bff !important; stroke-width: 2 !important; }
.hover-vip { fill: #ffd700 !important; stroke: #ffd700 !important; stroke-width: 2 !important; }
.hover-executive { fill: #ff5722 !important; stroke: #ff5722 !important; stroke-width: 2 !important; }
.hover-teams { fill: #8b008b !important; stroke: #8b008b !important; stroke-width: 2 !important; }
.hover-other { fill: #999999 !important; stroke: #999999 !important; stroke-width: 2 !important; }
                    `;
                    svgDoc.documentElement.appendChild(style);

                    const svgEl = svgDoc.documentElement;
                    const viewBoxValues = ensureViewBox(svgEl);
                    svgEl.removeAttribute('width');
                    svgEl.removeAttribute('height');
                    const [, , viewBoxWidth, viewBoxHeight] = viewBoxValues;
                    if (viewBoxWidth && viewBoxHeight) {
                        const aspectRatio = viewBoxHeight / viewBoxWidth;
                        if (Number.isFinite(aspectRatio) && aspectRatio > 0) {
                            svgObject.style.height = `${svgObject.clientWidth * aspectRatio}px`;
                        }
                    }

                    const sectionGroups = svgDoc.querySelectorAll(
                        'g.section, g[id], g[data-id]'
                    );
                    sectionGroups.forEach(sec => {
                        const label = sec
                            .querySelector('text')
                            ?.textContent.trim();
                        const id =
                            sec.getAttribute('id') || sec.getAttribute('data-id');
                        if (label && id) {
                            const option = document.createElement('option');
                            option.value = id;
                            option.textContent = label;
                            sectionSelect.appendChild(option);
                        }
                    });

                    if (areaSelect) {
                        const areaGroups = svgDoc.querySelectorAll('g[data-section-name]');
                        areaGroups.forEach(area => {
                            const name = area.getAttribute('data-section-name') || area.getAttribute('title') || area.id;
                            const id = area.id;
                            if (name && id) {
                                const option = document.createElement('option');
                                option.value = id;
                                option.textContent = name;
                                areaSelect.appendChild(option);
                            }
                        });

                        areaSelect.addEventListener('change', () => {
                            clearHighlights(svgDoc);
                            if (sectionSelect) {
                                sectionSelect.value = '';
                            }
                            Array.from(areaSelect.selectedOptions).forEach(opt => {
                                const area = svgDoc.getElementById(opt.value);
                                if (area) {
                                    area.querySelectorAll(
                                        'g.section, g[id], g[data-id]'
                                    ).forEach(sec => {
                                        applyHighlight(sec, 'highlight-area');
                                    });
                                }
                            });
                        });
                    }

                    sectionSelect.addEventListener('change', () => {
                        clearHighlights(svgDoc);
                        if (areaSelect) {
                            Array.from(areaSelect.options).forEach(o => (o.selected = false));
                        }
                        const val = sectionSelect.value;
                        if (val) {
                            findSections(svgDoc, val).forEach(sec => {
                                applyHighlight(sec, 'highlight-selected');
                            });
                        }
                    });
                });

                // Reload SVG when navigating back to this page to restore hover functionality
                window.addEventListener('pageshow', event => {
                    if (event.persisted) {
                        // Reset selects to avoid duplicate options and reload the SVG
                        if (sectionSelect) {
                            sectionSelect.innerHTML = '<option value="">Select Section</option>';
                        }
                        if (areaSelect) {
                            areaSelect.innerHTML = '';
                        }
                        const data = svgObject.getAttribute('data');
                        svgObject.setAttribute('data', data);
                    }
                });
            }

            $('.ticket-row').hover(
                function () {
                    const category = $(this).data('category');
                    if (!svgObject || !category) return;
                    const svgDoc = svgObject.contentDocument;
                    if (!svgDoc) return;
                    clearHoverHighlights(svgDoc);
                    const sections = categorySections[category] || [];
                    sections.forEach(id => {
                        findSections(svgDoc, id).forEach(sec => {
                            applyHighlight(sec, `hover-${category}`);
                        });
                    });
                },
                function () {
                    const svgDoc = svgObject?.contentDocument;
                    if (!svgDoc) return;
                    clearHoverHighlights(svgDoc);
                },
            );
        });

// Search filter for football matches
$(document).ready(function () {
    function filterFootballMatches() {
        const query = $(".top-search .search-input").val().toLowerCase().trim();
        $(".fb-matches-list .col-md-6").each(function () {
            const text = $(this).text().toLowerCase();
            $(this).toggle(!query || text.indexOf(query) !== -1);
        });
    }

    $(".top-search .search-input").on("keypress", function (e) {
        if (e.key === "Enter") {
            filterFootballMatches();
        }
    });

$(".top-search .fa-search").on("click", filterFootballMatches);
});

$(function () {
    const messageOn = 'You will be seated together';
    const messageOff = 'We cannot guarantee you will be seated together';

    $('.seating-preference .toggle').on('click', function () {
        const $toggle = $(this);
        const $container = $toggle.closest('.seating-preference');
        const $message = $container.find('.preference-info .text p');
        const $input = $container.find('input[name="seating_preference"]');
        $toggle.toggleClass('off');
        if ($toggle.hasClass('off')) {
            $message.text(messageOff);
            $input.val('0');
        } else {
            $message.text(messageOn);
            $input.val('1');
        }
    });
});

// Collapse seating sections to save space
// Use event delegation so dynamically loaded sections also toggle
$(document).on('click', '.seating-section .category-header', function () {
    $(this)
        .next('.box-content')
        .stop(true, true)
        .slideToggle();
    $(this).find('.toggle-icon').toggleClass('fa-plus fa-minus');

});

$(document).on('click', '.btn-add-cart', function () {
    window.location.href = 'contact-info.html';
});
