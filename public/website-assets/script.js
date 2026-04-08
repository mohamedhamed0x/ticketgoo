$(document).ready(() => {
    window.loginFromPayNow = false;
        

        

    // League logos now use pure CSS animation for seamless scrolling

        

    // Smooth scrolling for anchor links
    $('a[href^="#"]').on("click", function (event) {
        var target = $(this.getAttribute("href"));
        if (target.length) {
            event.preventDefault();
            $("html, body")
                .stop()
                .animate(
                    {
                        scrollTop: target.offset().top - 80,
                    },
                    1000
                );
        }
    });

    // Highlight current page in navigation without blocking links
    const currentPath = window.location.pathname;
    $(".main-nav__link").each(function () {
        if (this.pathname === currentPath) {
            $(this).addClass("main-nav__link--active");
        }
    });

    // Button hover effects
    $(".match-card__book-btn, .hero-section__btn--primary").hover(
        function () {
            $(this).css("transform", "translateY(-2px)");
        },
        function () {
            $(this).css("transform", "translateY(0)");
        }
    );

    $(".navbar-toggler").on("click", function () {
        $(this).toggleClass("collapsed");
    });

    $("#pay-now-btn").on("click", function (e) {
        if (!window.isAuthenticated) {
            e.preventDefault();
            const inlineAuth = document.getElementById("inlineCheckoutAuth");
            if (inlineAuth) {
                inlineAuth.scrollIntoView({
                    behavior: "smooth",
                    block: "start",
                });
                if (window.appToast) {
                    window.appToast(
                        "Please sign in to continue checkout.",
                        "info"
                    );
                }
                return;
            }

            window.location.href = "/login";
        }
    });

    $(".league-logos__track").hover(
        function () {
            $(this).css("animation-play-state", "paused");
        },
        function () {
            $(this).css("animation-play-state", "running");
        }
    );
});

$(document).ready(function () {
    var $track = $(".league-logos__track");
    var $items = $track.children().clone(); // Clone all items
    $track.append($items); // Append cloned items
});

$(function () {
    if (
        $("body").data("otp") &&
        !document.getElementById("inlineCheckoutAuth")
    ) {
        window.location.href = "/verify-otp";
    }
});

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("img.js-skeleton-image").forEach(function (img) {
        const markLoaded = () => img.classList.add("is-loaded");

        if (img.complete && img.naturalWidth > 0) {
            markLoaded();
            return;
        }

        img.addEventListener("load", markLoaded, { once: true });
        img.addEventListener("error", markLoaded, { once: true });
    });
});

// Ticket quantities and prices
let tickets = {
    vip: { quantity: 2, price: 300 },
    category1: { quantity: 1, price: 180 },
};

let discount = 75;
let appliedCoupon = "TicketGo75";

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
    document.getElementById(
        "vip-label"
    ).textContent = `x${tickets.vip.quantity} VIP + Premium`;
    document.getElementById("vip-price").textContent = `$${vipTotal.toFixed(
        2
    )}`;
    document.getElementById("category1-label").textContent =
        tickets.category1.quantity > 1
            ? `x${tickets.category1.quantity} Category 1 Premium`
            : "Category 1 Premium";
    document.getElementById(
        "category1-price"
    ).textContent = `$${category1Total.toFixed(2)}`;
    document.getElementById("total-amount").textContent = `$${total.toFixed(
        2
    )}`;
}

function applyCoupon() {
    const couponInput = document.getElementById("coupon-input");
    if (!couponInput) return;
    const couponCode = couponInput.value.trim();

    if (couponCode && !appliedCoupon) {
        appliedCoupon = couponCode;
        document.querySelector(".coupon-code").textContent = couponCode;
        document.getElementById("applied-coupon").style.display = "flex";
        couponInput.value = "";

        // Apply discount (for demo purposes, any coupon gives $75 discount)
        discount = 75;
        document.getElementById(
            "discount-amount"
        ).textContent = `-$${discount.toFixed(2)}`;
        updatePriceBreakdown();
    }
}

function removeCoupon() {
    appliedCoupon = null;
    discount = 0;
    document.getElementById("applied-coupon").style.display = "none";
    document.getElementById(
        "discount-amount"
    ).textContent = `-$${discount.toFixed(2)}`;
    updatePriceBreakdown();
}

// Allow Enter key to apply coupon if field exists
const couponInputEl = document.getElementById("coupon-input");
if (couponInputEl) {
    couponInputEl.addEventListener("keypress", function (e) {
        if (e.key === "Enter") {
            applyCoupon();
        }
    });
}

function handleInput(input, index) {
    // Only allow numbers
    input.value = input.value.replace(/[^0-9]/g, "");

    // Move to next input if current is filled
    if (input.value && index < 5) {
        const nextInput = document.querySelectorAll(".code-input")[index + 1];
        nextInput.focus();
    }

    // Enable/disable verify button based on completion
    checkCompletion();
}

function checkCompletion() {
    const inputs = document.querySelectorAll(".code-input");
    const verifyButton = document.querySelector(".verify-button");
    if (!verifyButton) return;
    let allFilled = true;

    inputs.forEach((input) => {
        if (!input.value) {
            allFilled = false;
        }
    });

    verifyButton.disabled = !allFilled;
}

function verifyCode() {
    const inputs = document.querySelectorAll(".code-input");
    let code = "";

    inputs.forEach((input) => {
        code += input.value;
    });

    if (code.length === 6) {
        console.log("[v0] Verification code:", code);
        // Here you would typically send the code to your backend
        alert("Verification code: " + code);
    }
}

function goBack() {
    window.history.back();
}

// Handle backspace to move to previous input
document.addEventListener("keydown", function (e) {
    if (e.key === "Backspace") {
        const activeElement = document.activeElement;
        if (activeElement.classList.contains("code-input")) {
            const inputs = Array.from(document.querySelectorAll(".code-input"));
            const currentIndex = inputs.indexOf(activeElement);

            if (!activeElement.value && currentIndex > 0) {
                inputs[currentIndex - 1].focus();
            }
        }
    }
});

// Initialize button state
checkCompletion();

const billingForm = document.getElementById("billingForm");
if (billingForm) {
    billingForm.addEventListener("submit", function (e) {
        e.preventDefault();

        // Get form data
        const formData = new FormData(this);
        const billingData = Object.fromEntries(formData);

        console.log("[v0] Billing form submitted:", billingData);

        // Here you would typically send the data to your backend
        // For now, we'll just show an alert
        alert("Proceeding to payment...");
    });
}

const backArrow = document.querySelector(".back-arrow");
if (backArrow) {
    backArrow.addEventListener("click", function () {
        window.history.back();
    });
}

const countrySelect = document.getElementById("country");
if (countrySelect) {
    countrySelect.addEventListener("change", function () {
        const citySelect = document.getElementById("city");
        if (!citySelect) return;
        const country = this.value;

        // Clear current options
        citySelect.innerHTML = "";

        let cities = [];
        switch (country) {
            case "England":
                cities = [
                    "Liverpool",
                    "Manchester",
                    "London",
                    "Birmingham",
                    "Leeds",
                    "Sheffield",
                    "Bristol",
                    "Newcastle",
                ];
                break;
            case "Scotland":
                cities = [
                    "Glasgow",
                    "Edinburgh",
                    "Aberdeen",
                    "Dundee",
                    "Stirling",
                ];
                break;
            case "Wales":
                cities = ["Cardiff", "Swansea", "Newport", "Wrexham", "Bangor"];
                break;
            case "France":
                cities = ["Paris", "Lyon", "Marseille", "Toulouse", "Nice"];
                break;
            case "Germany":
                cities = [
                    "Berlin",
                    "Munich",
                    "Hamburg",
                    "Cologne",
                    "Frankfurt",
                ];
                break;
            case "Spain":
                cities = [
                    "Madrid",
                    "Barcelona",
                    "Valencia",
                    "Seville",
                    "Bilbao",
                ];
                break;
            case "Italy":
                cities = ["Rome", "Milan", "Naples", "Turin", "Florence"];
                break;
            default:
                cities = ["Liverpool"];
        }

        cities.forEach((city) => {
            const option = document.createElement("option");
            option.value = city;
            option.textContent = city;
            if (city === "Liverpool" && country === "England") {
                option.selected = true;
            }
            citySelect.appendChild(option);
        });
    });
}

var selectedPaymentMethod = "credit";

function selectPaymentMethod(method) {
    console.log("[v0] Selecting payment method:", method);
    selectedPaymentMethod = method;

    const methodOptions = document.querySelectorAll(".method-option");
    methodOptions.forEach((option) => {
        option.classList.remove("active");
    });

    if (method === "credit") {
        methodOptions[0].classList.add("active");
        document.getElementById("creditCardForm").style.display = "block";
        document.getElementById("paypalForm").style.display = "none";
    } else {
        methodOptions[1].classList.add("active");
        document.getElementById("creditCardForm").style.display = "none";
        document.getElementById("paypalForm").style.display = "block";
    }

    updateBookButton();
}

function formatCardNumber(input) {
    let value = input.value.replace(/\s/g, "").replace(/[^0-9]/gi, "");
    let formattedValue = value.match(/.{1,4}/g)?.join(" ") || value;
    input.value = formattedValue;
    updateBookButton();
}

function formatExpiration(input) {
    let value = input.value.replace(/\D/g, "");
    if (value.length >= 2) {
        value = value.substring(0, 2) + "/" + value.substring(2, 4);
    }
    input.value = value;
    updateBookButton();
}

function formatCVV(input) {
    input.value = input.value.replace(/[^0-9]/g, "");
    updateBookButton();
}

function updateBookButton() {
    const bookBtn = document.getElementById("bookBtn");
    if (!bookBtn) {
        console.log("[v0] Book button not found");
        return;
    }

    if (typeof selectedPaymentMethod === "undefined") {
        selectedPaymentMethod = "credit";
    }

    if (selectedPaymentMethod === "paypal") {
        const paypalEmailEl = document.getElementById("paypalEmail");
        const paypalPasswordEl = document.getElementById("paypalPassword");

        if (!paypalEmailEl || !paypalPasswordEl) {
            console.log("[v0] PayPal form elements not found");
            return;
        }

        const paypalEmail = paypalEmailEl.value.trim();
        const paypalPassword = paypalPasswordEl.value.trim();

        if (paypalEmail && paypalPassword && paypalEmail.includes("@")) {
            bookBtn.classList.add("active");
            bookBtn.disabled = false;
        } else {
            bookBtn.classList.remove("active");
            bookBtn.disabled = true;
        }
        return;
    }

    const cardNumberEl = document.getElementById("cardNumber");
    const cardHolderEl = document.getElementById("cardHolder");
    const expirationEl = document.getElementById("expiration");
    const cvvEl = document.getElementById("cvv");

    if (!cardNumberEl || !cardHolderEl || !expirationEl || !cvvEl) {
        console.log("[v0] Some form elements not found");
        return;
    }

    const cardNumber = cardNumberEl.value.replace(/\s/g, "");
    const cardHolder = cardHolderEl.value.trim();
    const expiration = expirationEl.value;
    const cvv = cvvEl.value;

    if (
        cardNumber.length === 16 &&
        cardHolder &&
        expiration.length === 5 &&
        cvv.length === 3
    ) {
        bookBtn.classList.add("active");
        bookBtn.disabled = false;
    } else {
        bookBtn.classList.remove("active");
        bookBtn.disabled = true;
    }
}

function processPayment() {
    const bookBtn = document.getElementById("bookBtn");

    if (typeof selectedPaymentMethod === "undefined") {
        selectedPaymentMethod = "credit";
    }

    if (selectedPaymentMethod === "paypal") {
        const paypalEmail = document.getElementById("paypalEmail").value;
        if (!paypalEmail || !paypalEmail.includes("@")) {
            alert("Please enter a valid PayPal email");
            return;
        }
        alert(
            `Redirecting to PayPal for ${paypalEmail}... Your tickets will be confirmed after payment!`
        );
        return;
    }

    if (!bookBtn || bookBtn.disabled || !bookBtn.classList.contains("active")) {
        alert("Please fill in all required fields");
        return;
    }

    alert("Processing payment... Your tickets will be confirmed shortly!");
}

function goBack() {
    window.history.back();
}

function initializePage() {
    if (typeof selectedPaymentMethod === "undefined") {
        selectedPaymentMethod = "credit";
    }

    const bookBtn = document.getElementById("bookBtn");
    if (bookBtn) {
        bookBtn.disabled = true;
        updateBookButton();
    }
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializePage);
} else {
    initializePage();
}

// Generic password visibility toggle for forms using .toggle-password buttons
$(document).on("click", ".toggle-password", function () {
    const $button = $(this);
    const $input = $button.siblings("input");
    const $icon = $button.find("i");
    $input.attr(
        "type",
        $input.attr("type") === "password" ? "text" : "password"
    );
    if ($icon.length) {
        $icon.toggleClass("fa-eye fa-eye-slash");
    }
});

$(function () {
    const messageOn = "You will be seated together";
    const messageOff = "We cannot guarantee you will be seated together";

    $(".seating-preference .toggle").on("click", function () {
        const $toggle = $(this);
        const $container = $toggle.closest(".seating-preference");
        const $message = $container.find(".preference-info .text p");
        const $input = $container.find('input[name="seating_preference"]');
        $toggle.toggleClass("off");
        if ($toggle.hasClass("off")) {
            $message.text(messageOff);
            $input.val("0");
        } else {
            $message.text(messageOn);
            $input.val("1");
        }
    });
});

// Use event delegation so dynamically loaded sections also toggle
$(document).on("click", ".seating-section .category-header", function () {
    $(this).next(".box-content").stop(true, true).slideToggle();
    $(this).find(".toggle-icon").toggleClass("fa-plus fa-minus");
});

