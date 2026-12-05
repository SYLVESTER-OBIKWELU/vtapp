/**
 * Public site behaviour: smooth scrolling (Lenis), theme switching with
 * animated transitions, header state, mobile navigation, reveals and filters.
 */

import Lenis from "lenis";
import "lenis/dist/lenis.css";

let lenis = null;

const STORAGE_KEY = "vtapp-theme";
const media = window.matchMedia("(prefers-color-scheme: dark)");

function storedTheme() {
    const value = localStorage.getItem(STORAGE_KEY);
    return value === "light" || value === "dark" ? value : "system";
}

function applyTheme(theme) {
    const dark = theme === "dark" || (theme === "system" && media.matches);
    document.documentElement.classList.toggle("dark", dark);

    document.querySelectorAll("[data-theme-set]").forEach((button) => {
        button.setAttribute(
            "aria-pressed",
            String(button.dataset.themeSet === theme)
        );
    });
}

/** Cross-fade colours briefly (fallback, and for system-driven changes). */
function fadeTheme(theme) {
    const root = document.documentElement;
    root.classList.add("theme-fading");
    applyTheme(theme);
    clearTimeout(fadeTheme.timer);
    fadeTheme.timer = setTimeout(() => root.classList.remove("theme-fading"), 500);
}

/** Circular reveal from the clicked control, via the View Transitions API. */
function switchTheme(theme, origin) {
    const willBeDark = theme === "dark" || (theme === "system" && media.matches);
    const changes = willBeDark !== document.documentElement.classList.contains("dark");

    if (!changes) return applyTheme(theme);
    if (!document.startViewTransition || prefersReducedMotion()) return fadeTheme(theme);

    const rect = origin.getBoundingClientRect();
    const x = rect.left + rect.width / 2;
    const y = rect.top + rect.height / 2;
    const radius = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));

    const transition = document.startViewTransition(() => applyTheme(theme));
    transition.ready.then(() => {
        document.documentElement.animate(
            { clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${radius}px at ${x}px ${y}px)`] },
            { duration: 650, easing: "cubic-bezier(0.22, 1, 0.36, 1)", pseudoElement: "::view-transition-new(root)" }
        );
    });
}

function prefersReducedMotion() {
    return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
}

function initTheme() {
    applyTheme(storedTheme());

    document.querySelectorAll("[data-theme-set]").forEach((button) => {
        button.addEventListener("click", () => {
            localStorage.setItem(STORAGE_KEY, button.dataset.themeSet);
            switchTheme(button.dataset.themeSet, button);
        });
    });

    media.addEventListener("change", () => {
        if (storedTheme() === "system") fadeTheme("system");
    });
}

function initSmoothScroll() {
    if (prefersReducedMotion()) return;
    lenis = new Lenis({
        autoRaf: true,
        // Responsive rather than floaty; touch devices keep native scrolling.
        lerp: 0.16,
        smoothWheel: true,
        syncTouch: false,
        anchors: { offset: -72 },
        prevent: (node) =>
            document.documentElement.classList.contains("nav-open") ||
            node.closest?.("[data-lenis-prevent], .swal2-container") != null,
    });
    window.lenis = lenis;
}

function updateHeader() {
    const header = document.querySelector(".site-header");
    if (!header) return;
    const scrolled = window.scrollY > 8;
    const panel = header.querySelector("[data-nav-panel]");
    const menuOpen = panel && !panel.hidden;
    header.dataset.scrolled = String(scrolled);
    header.classList.toggle(
        "is-over",
        header.hasAttribute("data-overlay") && !scrolled && !menuOpen
    );
}

function initHeader() {
    updateHeader();
    window.addEventListener("scroll", updateHeader, { passive: true });
}

function initMobileNav() {
    const toggle = document.querySelector("[data-nav-toggle]");
    const panel = document.querySelector("[data-nav-panel]");
    if (!toggle || !panel) return;

    const setOpen = (open) => {
        panel.hidden = !open;
        toggle.setAttribute("aria-expanded", String(open));
        toggle.querySelector("[data-icon-open]").hidden = open;
        toggle.querySelector("[data-icon-close]").hidden = !open;
        // Lock the page behind the menu. overflow:hidden (not Lenis' stop(), which
        // uses overflow:clip) keeps the scroll position and the sticky header intact.
        document.documentElement.classList.toggle("nav-open", open);
        updateHeader();
    };

    toggle.addEventListener("click", () => setOpen(panel.hidden));
    panel.querySelectorAll("a").forEach((link) =>
        link.addEventListener("click", () => setOpen(false))
    );
    window.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && !panel.hidden) setOpen(false);
    });
    window.matchMedia("(min-width: 1024px)").addEventListener("change", (e) => {
        if (e.matches) setOpen(false);
    });
}

function initProjectFilter() {
    const buttons = document.querySelectorAll("[data-filter]");
    const items = document.querySelectorAll("[data-category]");
    if (!buttons.length) return;

    buttons.forEach((button) => {
        button.addEventListener("click", () => {
            const filter = button.dataset.filter;
            buttons.forEach((b) =>
                b.setAttribute("aria-pressed", String(b === button))
            );
            items.forEach((item) => {
                item.hidden =
                    filter !== "all" && item.dataset.category !== filter;
            });
        });
    });
}

const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

function initReveal() {
    const items = document.querySelectorAll("[data-reveal]");
    if (!("IntersectionObserver" in window) || reduceMotion) {
        items.forEach((el) => el.classList.add("is-visible"));
        return;
    }
    const observer = new IntersectionObserver(
        (entries) => {
            // Fade in when entering the viewport, fade out again when leaving it.
            entries.forEach((entry) => {
                entry.target.classList.toggle("is-visible", entry.isIntersecting);
            });
        },
        { rootMargin: "0px 0px -6% 0px", threshold: 0.1 }
    );
    items.forEach((el) => observer.observe(el));
}

function initCounters() {
    const counters = document.querySelectorAll("[data-count]");
    const run = (el) => {
        const target = parseFloat(el.dataset.count);
        const suffix = el.dataset.suffix || "";
        const prefix = el.dataset.prefix || "";
        if (reduceMotion) {
            el.textContent = prefix + target + suffix;
            return;
        }
        const start = performance.now();
        const duration = 1400;
        const step = (now) => {
            const p = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = prefix + Math.round(target * eased) + suffix;
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };
    if (!("IntersectionObserver" in window)) {
        counters.forEach(run);
        return;
    }
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                run(entry.target);
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.6 }
    );
    counters.forEach((el) => observer.observe(el));
}

function initSpotlight() {
    if (!finePointer) return;
    document.querySelectorAll(".spotlight").forEach((card) => {
        card.addEventListener("pointermove", (e) => {
            const r = card.getBoundingClientRect();
            card.style.setProperty("--mx", `${e.clientX - r.left}px`);
            card.style.setProperty("--my", `${e.clientY - r.top}px`);
        });
    });
}

function initTilt() {
    if (!finePointer || reduceMotion) return;
    document.querySelectorAll("[data-tilt]").forEach((el) => {
        const max = parseFloat(el.dataset.tilt) || 4;
        el.addEventListener("pointermove", (e) => {
            const r = el.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;
            el.style.transform = `perspective(1400px) rotateY(${x * max}deg) rotateX(${-y * max}deg)`;
        });
        el.addEventListener("pointerleave", () => {
            el.style.transform = "";
        });
    });
}

/**
 * Project carousels: one card per view on phones, two on tablets, three on
 * desktop; the rest scroll horizontally (swipe, trackpad or chevrons).
 */
function initCarousels() {
    document.querySelectorAll("[data-carousel]").forEach((root) => {
        const track = root.querySelector("[data-carousel-track]");
        const prev = root.querySelector("[data-carousel-prev]");
        const next = root.querySelector("[data-carousel-next]");
        const current = root.querySelector("[data-carousel-current]");
        const total = root.querySelector("[data-carousel-total]");
        if (!track || !prev || !next) return;

        const items = () => [...track.children].filter((el) => !el.hidden);
        const step = () => {
            const [first, second] = items();
            if (!first) return track.clientWidth;
            return second ? second.offsetLeft - first.offsetLeft : first.offsetWidth;
        };
        const update = () => {
            const list = items();
            const max = track.scrollWidth - track.clientWidth - 2;
            prev.disabled = track.scrollLeft <= 2;
            next.disabled = track.scrollLeft >= max;
            const perView = Math.max(1, Math.round((track.clientWidth + 1) / Math.max(step(), 1)));
            let first = Math.round(track.scrollLeft / Math.max(step(), 1)) + 1;
            if (track.scrollLeft >= max) first = Math.max(1, list.length - perView + 1);
            first = Math.min(Math.max(first, 1), Math.max(list.length, 1));
            const last = Math.min(list.length, first + perView - 1);
            if (current) current.textContent = last > first ? `${first}–${last}` : String(first);
            if (total) total.textContent = String(list.length);
            const controls = prev.closest(".flex.items-center.justify-between");
            controls?.classList.toggle("invisible", track.scrollWidth <= track.clientWidth + 2);
        };

        prev.addEventListener("click", () => track.scrollBy({ left: -step(), behavior: "smooth" }));
        next.addEventListener("click", () => track.scrollBy({ left: step(), behavior: "smooth" }));
        track.addEventListener("scroll", () => requestAnimationFrame(update), { passive: true });
        window.addEventListener("resize", update);
        // Re-evaluate when the project filter hides or shows items.
        new MutationObserver(() => { track.scrollTo({ left: 0 }); update(); })
            .observe(track, { attributes: true, subtree: true, attributeFilter: ["hidden"] });
        update();
    });
}

initTheme();
initSmoothScroll();

document.addEventListener("DOMContentLoaded", () => {
    applyTheme(storedTheme());
    initHeader();
    initMobileNav();
    initProjectFilter();
    initReveal();
    initCounters();
    initSpotlight();
    initTilt();
    initCarousels();
});
