import "./bootstrap";

const loadHomeEnhancements = async () => {
    const hasHomeSliders = document.querySelector(
        "[data-hero-card], .home-featured-swiper, .home-trending-swiper, .home-news-swiper, .home-leagues-swiper, .home-teams-swiper"
    );

    if (!hasHomeSliders) {
        return;
    }

    await Promise.all([
        import("swiper/css"),
        import("swiper/css/navigation"),
        import("./home/sliders"),
    ]);
};

const loadCheckoutEnhancements = async () => {
    const imports = [];

    if (document.getElementById("checkout-form")) {
        imports.push(import("./ticket-selection.js"));
    }

    if (
        document.getElementById("checkoutDetailsForm") ||
        document.getElementById("inlineCheckoutAuth")
    ) {
        imports.push(import("./inline-auth.js"));
    }

    if (document.getElementById("order-review-modal")) {
        imports.push(import("./order-review.js"));
    }

    if (imports.length > 0) {
        await Promise.all(imports);
    }
};

const syncSiteNavOffset = () => {
    const header = document.querySelector(".site-header, .navbar");

    if (!header) {
        return;
    }

    const offset = Math.ceil(header.getBoundingClientRect().height);
    document.documentElement.style.setProperty(
        "--site-nav-offset",
        `${offset}px`
    );
};

const updateDropdownFieldState = (select) => {
    if (!select) {
        return;
    }

    const isEmptyValue =
        !select.multiple &&
        (select.value === "" ||
            select.value === null ||
            select.value === undefined);

    if (isEmptyValue) {
        select.classList.add("tg-dropdown-empty");
    } else {
        select.classList.remove("tg-dropdown-empty");
    }
};

const decorateDropdownFields = (root = document) => {
    root.querySelectorAll("select").forEach((select) => {
        if (select.classList.contains("select2-hidden-accessible")) {
            return;
        }

        select.classList.add("tg-dropdown-field");

        const isSearchable =
            select.multiple || (select.options && select.options.length >= 8);
        if (isSearchable) {
            select.classList.add("tg-dropdown-searchable");
            if (!select.getAttribute("title")) {
                select.setAttribute("title", "Searchable dropdown list");
            }
        }

        updateDropdownFieldState(select);

        if (!select.dataset.dropdownBound) {
            select.addEventListener("change", () =>
                updateDropdownFieldState(select)
            );
            select.dataset.dropdownBound = "1";
        }
    });
};

let dropdownObserverStarted = false;
const observeDropdownMutations = () => {
    if (dropdownObserverStarted || !document.body) {
        return;
    }

    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (!(node instanceof HTMLElement)) {
                    return;
                }

                if (node.matches("select")) {
                    decorateDropdownFields(node.parentElement || document);
                    return;
                }

                if (node.querySelector("select")) {
                    decorateDropdownFields(node);
                }
            });
        });
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true,
    });

    dropdownObserverStarted = true;
};

const injectGlobalRevealItems = () => {
    const pageMain = document.querySelector("main.flex-grow");
    if (!pageMain) {
        return;
    }

    const wrappers = Array.from(pageMain.children).filter(
        (node) => node instanceof HTMLElement
    );

    const semanticTargets = [];

    wrappers.forEach((wrapper) => {
        if (wrapper.matches("section, article, aside, form")) {
            semanticTargets.push(wrapper);
            return;
        }

        const nestedTargets = wrapper.querySelectorAll(
            ":scope > section, :scope > article, :scope > aside, :scope > form"
        );

        nestedTargets.forEach((node) => {
            if (node instanceof HTMLElement) {
                semanticTargets.push(node);
            }
        });
    });

    const fallbackTarget = wrappers.find(
        (node) => !node.matches("script, style")
    );

    const candidates =
        semanticTargets.length > 0
            ? semanticTargets
            : fallbackTarget
            ? [fallbackTarget]
            : [];

    const uniqueTargets = [...new Set(candidates)].filter((node) => {
        if (node.classList.contains("reveal-item")) {
            return false;
        }

        return !node.closest(".reveal-item");
    });

    uniqueTargets.forEach((node, index) => {
        node.classList.add("reveal-item", "reveal-item--auto");
        node.style.setProperty(
            "--reveal-delay",
            `${Math.min(index, 6) * 60}ms`
        );
    });
};

document.addEventListener("DOMContentLoaded", () => {
    void loadHomeEnhancements();
    void loadCheckoutEnhancements();

    syncSiteNavOffset();
    decorateDropdownFields();
    observeDropdownMutations();
    window.addEventListener("resize", syncSiteNavOffset);
});

// 1.2 Scroll-Linked Behaviors (Navbar)
document.addEventListener("DOMContentLoaded", () => {
    injectGlobalRevealItems();

    const navbar = document.querySelector(".navbar");
    // We expect a .hero-sentinel element at the top of the page. If not present, we can append it.
    let sentinel = document.querySelector(".hero-sentinel");
    if (!sentinel && navbar) {
        sentinel = document.createElement("div");
        sentinel.className = "hero-sentinel";
        sentinel.style.position = "absolute";
        sentinel.style.top = "0";
        sentinel.style.height = "1px";
        sentinel.style.width = "100%";
        document.body.prepend(sentinel);
    }

    if (navbar && sentinel) {
        const observer = new IntersectionObserver(
            ([e]) =>
                navbar.classList.toggle("navbar--scrolled", !e.isIntersecting),
            { threshold: [1], rootMargin: "-80px 0px 0px 0px" }
        );
        observer.observe(sentinel);
    }

    // 1.3 Section Reveal (Staggered)
    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    e.target.classList.add("visible");
                }
            });
        },
        { threshold: 0.15 }
    );

    document.querySelectorAll(".reveal-item").forEach((el) => {
        revealObserver.observe(el);
    });
});

// Toast System (S3-06)
window.showToast = function (message, type = "success") {
    const container = document.getElementById("toast-container");
    if (!container) {
        return;
    }

    const palette = {
        success: {
            color: "#F97316",
            softBg: "#fff7ed",
            icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`,
        },
        error: {
            color: "#EA580C",
            softBg: "#fff7ed",
            icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`,
        },
        warning: {
            color: "#F59E0B",
            softBg: "#fffbeb",
            icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>`,
        },
        info: {
            color: "#1D4ED8",
            softBg: "#eff6ff",
            icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`,
        },
    };

    const visual = palette[type] || palette.info;

    const toast = document.createElement("div");
    toast.className =
        "toast relative overflow-hidden rounded-2xl border border-[#d5d7dd] bg-white px-4 py-3 shadow-[0_18px_36px_rgba(25,28,30,0.14)] flex items-start gap-3 w-[23rem] max-w-[calc(100vw-2rem)] pointer-events-auto";

    toast.style.borderTop = `3px solid ${visual.color}`;

    toast.innerHTML = `
        <div class="mt-0.5 flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full" style="background:${visual.softBg}; color:${visual.color};">
            ${visual.icon}
        </div>
        <div class="flex-1">
            <div class="text-sm font-semibold text-[#191c1e] leading-6 break-words">${message}</div>
        </div>
        <button class="mt-0.5 text-[#6a6f77] hover:text-[#191c1e] transition-colors" onclick="this.closest('.toast').classList.remove('toast--visible'); setTimeout(() => this.closest('.toast').remove(), 280);">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        <div class="toast__progress absolute bottom-0 left-0" style="color: ${visual.color}"></div>
    `;

    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.add("toast--visible");
    });

    setTimeout(() => {
        if (toast.parentElement) {
            toast.classList.remove("toast--visible");
            toast.classList.add("toast--exit");
            setTimeout(() => {
                if (toast.parentElement) toast.remove();
            }, 300);
        }
    }, 5000);
};

// Form Components (S3-07) - Button Loaders & Stepper Logic
document.addEventListener("DOMContentLoaded", () => {
    // Steppers
    document.querySelectorAll(".qty-stepper").forEach((stepper) => {
        const minus = stepper.querySelector(".stepper-btn-minus");
        const plus = stepper.querySelector(".stepper-btn-plus");
        const input = stepper.querySelector(".stepper-input");
        const valueDisplay = stepper.querySelector(".qty-stepper__value");

        if (!input) return;

        const min = parseInt(input.dataset.min || 0);
        const max = parseInt(input.dataset.max || 10);

        const updateState = (newVal, direction) => {
            if (newVal >= min && newVal <= max) {
                input.value = newVal;
                valueDisplay.textContent = newVal;

                valueDisplay.classList.remove(
                    "qty-stepper__value--increment",
                    "qty-stepper__value--decrement"
                );
                void valueDisplay.offsetWidth; // Trigger reflow
                valueDisplay.classList.add(
                    direction === "up"
                        ? "qty-stepper__value--increment"
                        : "qty-stepper__value--decrement"
                );

                minus.disabled = newVal <= min;
                plus.disabled = newVal >= max;
            }
        };

        minus.addEventListener("click", () =>
            updateState(parseInt(input.value) - 1, "down")
        );
        plus.addEventListener("click", () =>
            updateState(parseInt(input.value) + 1, "up")
        );

        // Init states
        updateState(parseInt(input.value), "none");
    });

    // Loaders
    document.querySelectorAll("form").forEach((form) => {
        form.addEventListener("submit", (e) => {
            if (form.checkValidity()) {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.classList.add("btn--loading");
                    // Prevent double submits
                    setTimeout(() => {
                        submitBtn.disabled = true;
                    }, 10);
                }
            }
        });
    });
});

// S4-01: Hero Countdown Timer
function initCountdowns() {
    document.querySelectorAll(".countdown-timer").forEach((timer) => {
        const target = new Date(timer.dataset.kickoff).getTime();
        if (isNaN(target)) return;

        const updateTimer = () => {
            const now = new Date().getTime();
            const diff = target - now;

            if (diff <= 0) {
                clearInterval(interval);
                timer.innerHTML =
                    '<span class="text-2xl font-bold text-[var(--color-accent-primary)] px-4 py-2 border border-[var(--color-accent-primary)] rounded-md animate-pulse">Live Now!</span>';
                return;
            }

            const d = Math.floor(diff / (1000 * 60 * 60 * 24));
            const h = Math.floor(
                (diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
            );
            const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((diff % (1000 * 60)) / 1000);

            const parts = { days: d, hours: h, minutes: m, seconds: s };

            for (const [key, value] of Object.entries(parts)) {
                const el = timer.querySelector(`[data-part="${key}"]`);
                if (el) el.textContent = value.toString().padStart(2, "0");
            }
        };

        const interval = setInterval(updateTimer, 1000);
        updateTimer();
    });
}
document.addEventListener("DOMContentLoaded", initCountdowns);

// S4-04: CSS Scroll-Snap Carousel logic
function initCarousels() {
    document.querySelectorAll(".carousel-wrapper").forEach((wrapper) => {
        const track = wrapper.querySelector("[data-carousel-track]");
        const prevBtn = wrapper.querySelector("[data-carousel-prev]");
        const nextBtn = wrapper.querySelector("[data-carousel-next]");

        if (!track || !prevBtn || !nextBtn) return;

        const updateButtons = () => {
            prevBtn.disabled = track.scrollLeft <= 0;
            nextBtn.disabled =
                track.scrollLeft >= track.scrollWidth - track.clientWidth - 1;
        };

        const scrollAmount = () => {
            const firstItem = track.querySelector(" > *");
            return firstItem ? firstItem.clientWidth + 16 : 300; // 16px for gap
        };

        prevBtn.addEventListener("click", () => {
            track.scrollBy({ left: -scrollAmount(), behavior: "smooth" });
        });

        nextBtn.addEventListener("click", () => {
            track.scrollBy({ left: scrollAmount(), behavior: "smooth" });
        });

        track.addEventListener("scroll", () => {
            requestAnimationFrame(updateButtons);
        });

        // Init drag-to-scroll for mouse
        let isDown = false;
        let startX;
        let scrollLeft;

        track.addEventListener("mousedown", (e) => {
            isDown = true;
            track.classList.remove("scroll-smooth"); // Disable smooth snap while dragging
            startX = e.pageX - track.offsetLeft;
            scrollLeft = track.scrollLeft;
        });

        track.addEventListener("mouseleave", () => {
            isDown = false;
            track.classList.add("scroll-smooth");
        });

        track.addEventListener("mouseup", () => {
            isDown = false;
            track.classList.add("scroll-smooth");
        });

        track.addEventListener("mousemove", (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - track.offsetLeft;
            const walk = (x - startX) * 2; // Scroll speed multiplier
            track.scrollLeft = scrollLeft - walk;
        });

        setTimeout(updateButtons, 100);
        window.addEventListener("resize", updateButtons);
    });
}
document.addEventListener("DOMContentLoaded", initCarousels);

// S4-08: Flash Sale Banner Logic
document.addEventListener("DOMContentLoaded", () => {
    const flashBanner = document.getElementById("flash-sale-banner");
    const closeBanner = document.getElementById("close-flash-sale");

    if (flashBanner && closeBanner) {
        const isDismissed = sessionStorage.getItem("flashSaleDismissed");
        if (!isDismissed) {
            flashBanner.classList.remove("hidden");
            // Allow DOM to update before transition
            requestAnimationFrame(() => {
                flashBanner.classList.add("translate-y-0");
                flashBanner.style.maxHeight = flashBanner.scrollHeight + "px";
            });
        }

        closeBanner.addEventListener("click", () => {
            flashBanner.style.maxHeight = "0px";
            flashBanner.style.padding = "0px";
            flashBanner.style.opacity = "0";
            sessionStorage.setItem("flashSaleDismissed", "true");
            setTimeout(() => flashBanner.classList.add("hidden"), 500);
        });
    }
});
