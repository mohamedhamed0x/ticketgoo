import Swiper from "swiper";
import { Navigation } from "swiper/modules";

const updateHeroSideDots = (dots, activeIndex) => {
    dots.forEach((dot, index) => {
        const isActive = index === activeIndex;
        dot.classList.toggle("w-12", isActive);
        dot.classList.toggle("bg-[#F97316]", isActive);
        dot.classList.toggle("w-8", !isActive);
        dot.classList.toggle("bg-white/35", !isActive);
    });
};

const initHeroCountdown = () => {
    const countdownEls = document.querySelectorAll(
        ".home-countdown[data-target]"
    );
    if (!countdownEls.length) {
        return;
    }

    const render = () => {
        countdownEls.forEach((countdownEl) => {
            const target = new Date(countdownEl.dataset.target).getTime();
            if (Number.isNaN(target)) {
                return;
            }

            const now = Date.now();
            const diff = Math.max(0, target - now);

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor(
                (diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
            );
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

            countdownEl.textContent = `${String(days).padStart(
                2,
                "0"
            )}d : ${String(hours).padStart(2, "0")}h : ${String(
                minutes
            ).padStart(2, "0")}m`;
        });
    };

    render();
    setInterval(render, 1000 * 30);
};

const initHeroSideSwitcher = () => {
    const cards = Array.from(document.querySelectorAll("[data-hero-card]"));
    if (!cards.length) {
        return;
    }

    const dots = Array.from(document.querySelectorAll("[data-hero-dot-index]"));
    const prevButton = document.querySelector(".hero-side-prev");
    const nextButton = document.querySelector(".hero-side-next");
    let activeIndex = 0;

    const showCard = (index) => {
        activeIndex = (index + cards.length) % cards.length;

        cards.forEach((card, cardIndex) => {
            card.classList.toggle("hidden", cardIndex !== activeIndex);
        });

        if (dots.length) {
            updateHeroSideDots(dots, activeIndex);
        }
    };

    prevButton?.addEventListener("click", () => showCard(activeIndex - 1));
    nextButton?.addEventListener("click", () => showCard(activeIndex + 1));

    dots.forEach((dot) => {
        dot.addEventListener("click", () => {
            const dotIndex = Number(dot.dataset.heroDotIndex);
            if (!Number.isNaN(dotIndex)) {
                showCard(dotIndex);
            }
        });
    });

    showCard(0);

    if (cards.length > 1) {
        setInterval(() => showCard(activeIndex + 1), 5200);
    }
};

const initSlider = (selector, options) => {
    const el = document.querySelector(selector);
    if (!el) {
        return null;
    }

    return new Swiper(el, {
        modules: [Navigation],
        speed: 650,
        grabCursor: true,
        ...options,
    });
};

const initHomeSectionSwipers = () => {
    initSlider(".home-featured-swiper", {
        slidesPerView: 1.1,
        spaceBetween: 16,
        navigation: {
            prevEl: ".home-featured-prev",
            nextEl: ".home-featured-next",
        },
        breakpoints: {
            640: { slidesPerView: 1.35, spaceBetween: 20 },
            900: { slidesPerView: 1.9, spaceBetween: 24 },
            1200: { slidesPerView: 2.35, spaceBetween: 24 },
        },
    });

    initSlider(".home-trending-swiper", {
        slidesPerView: 1.1,
        spaceBetween: 16,
        navigation: {
            prevEl: ".home-trending-prev",
            nextEl: ".home-trending-next",
        },
        breakpoints: {
            640: { slidesPerView: 1.35, spaceBetween: 20 },
            900: { slidesPerView: 1.9, spaceBetween: 24 },
            1200: { slidesPerView: 2.35, spaceBetween: 24 },
        },
    });

    initSlider(".home-news-swiper", {
        slidesPerView: 1,
        spaceBetween: 18,
        navigation: {
            prevEl: ".home-news-prev",
            nextEl: ".home-news-next",
        },
        breakpoints: {
            900: { slidesPerView: 1.5, spaceBetween: 22 },
            1200: { slidesPerView: 2, spaceBetween: 24 },
        },
    });

    initSlider(".home-leagues-swiper", {
        slidesPerView: 1.15,
        spaceBetween: 16,
        navigation: {
            prevEl: ".home-leagues-prev",
            nextEl: ".home-leagues-next",
        },
        breakpoints: {
            640: { slidesPerView: 1.6, spaceBetween: 18 },
            900: { slidesPerView: 3, spaceBetween: 20 },
            1200: { slidesPerView: 4, spaceBetween: 22 },
        },
    });

    initSlider(".home-teams-swiper", {
        slidesPerView: 1.15,
        spaceBetween: 16,
        navigation: {
            prevEl: ".home-teams-prev",
            nextEl: ".home-teams-next",
        },
        breakpoints: {
            640: { slidesPerView: 1.6, spaceBetween: 18 },
            900: { slidesPerView: 3, spaceBetween: 20 },
            1200: { slidesPerView: 4, spaceBetween: 22 },
        },
    });
};

document.addEventListener("DOMContentLoaded", () => {
    initHeroSideSwitcher();
    initHeroCountdown();
    initHomeSectionSwipers();
});
