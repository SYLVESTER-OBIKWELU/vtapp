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
            document.documentElement.classList.contains("modal-open") ||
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
 * desktop. When there are more projects than fit, the row loops endlessly:
 * copies of the cards sit on both sides and the track silently jumps back to
 * the real cards, so chevrons, swipes and auto-advance never hit an end.
 */
const CAROUSEL_AUTOPLAY_MS = 5000;

function initCarousels() {
    document.querySelectorAll("[data-carousel]").forEach((root) => {
        const track = root.querySelector("[data-carousel-track]");
        const prev = root.querySelector("[data-carousel-prev]");
        const next = root.querySelector("[data-carousel-next]");
        const current = root.querySelector("[data-carousel-current]");
        const total = root.querySelector("[data-carousel-total]");
        const controls = prev?.closest(".flex.items-center.justify-between");
        if (!track || !prev || !next) return;

        const originals = [...track.children];
        let looping = false;
        let count = 0;

        const visible = () => originals.filter((el) => !el.hidden);
        const step = () => {
            const [a, b] = [...track.children].filter((el) => !el.hidden);
            if (!a) return track.clientWidth;
            return b ? b.offsetLeft - a.offsetLeft : a.offsetWidth;
        };
        const setWidth = () => count * step();
        const jumpTo = (left) => {
            track.style.scrollBehavior = "auto";
            track.style.scrollSnapType = "none";
            track.scrollLeft = left;
            requestAnimationFrame(() => {
                track.style.scrollSnapType = "";
                track.style.scrollBehavior = "";
            });
        };

        const makeClone = (el) => {
            const c = el.cloneNode(true);
            c.dataset.clone = "";
            c.removeAttribute("data-reveal");
            c.removeAttribute("style");
            c.setAttribute("aria-hidden", "true");
            c.inert = true;
            c.querySelectorAll("a, button").forEach((n) => n.setAttribute("tabindex", "-1"));
            return c;
        };

        const build = () => {
            track.querySelectorAll("[data-clone]").forEach((c) => c.remove());
            const list = visible();
            count = list.length;
            looping = count > 1 && track.scrollWidth > track.clientWidth + 2;
            controls?.classList.toggle("invisible", !looping);
            if (!looping) {
                jumpTo(0);
                update();
                return;
            }
            const before = document.createDocumentFragment();
            const after = document.createDocumentFragment();
            list.forEach((el) => { before.appendChild(makeClone(el)); after.appendChild(makeClone(el)); });
            track.insertBefore(before, track.firstChild);
            track.appendChild(after);
            jumpTo(setWidth());
            update();
        };

        // Keep the position inside the middle (real) set of cards.
        const recentre = () => {
            if (!looping) return;
            const w = setWidth();
            const half = step() / 2;
            if (track.scrollLeft < w - half) jumpTo(track.scrollLeft + w);
            else if (track.scrollLeft >= 2 * w - half) jumpTo(track.scrollLeft - w);
        };

        const update = () => {
            if (total) total.textContent = String(count || visible().length);
            if (!current) return;
            if (!looping) { current.textContent = String(Math.min(1, count)); return; }
            const index = Math.round(track.scrollLeft / Math.max(step(), 1));
            current.textContent = String((((index % count) + count) % count) + 1);
        };

        let settleTimer;
        track.addEventListener("scroll", () => {
            requestAnimationFrame(update);
            clearTimeout(settleTimer);
            settleTimer = setTimeout(recentre, 140);
        }, { passive: true });

        const go = (dir) => {
            recentre();
            track.scrollBy({ left: dir * step(), behavior: reduceMotion ? "auto" : "smooth" });
        };
        prev.addEventListener("click", () => { go(-1); pauseFor(8000); });
        next.addEventListener("click", () => { go(1); pauseFor(8000); });

        // Auto-advance: pauses on hover, touch, keyboard focus, when off-screen
        // or when the tab is hidden; disabled for reduced-motion users.
        let paused = false;
        let pausedUntil = 0;
        let inView = false;
        const pauseFor = (ms) => { pausedUntil = Date.now() + ms; };
        root.addEventListener("pointerenter", () => { paused = true; });
        root.addEventListener("pointerleave", () => { paused = false; });
        root.addEventListener("focusin", () => { paused = true; });
        root.addEventListener("focusout", () => { paused = false; });
        track.addEventListener("touchstart", () => pauseFor(8000), { passive: true });
        track.addEventListener("wheel", () => pauseFor(8000), { passive: true });
        if ("IntersectionObserver" in window) {
            new IntersectionObserver(([e]) => { inView = e.isIntersecting; }, { threshold: 0.3 }).observe(root);
        }
        if (!reduceMotion) {
            setInterval(() => {
                if (looping && inView && !paused && Date.now() > pausedUntil && !document.hidden) go(1);
            }, CAROUSEL_AUTOPLAY_MS);
        }

        // Rebuild when the project filter shows or hides cards, or the layout changes.
        let rebuildFrame;
        const scheduleBuild = () => { cancelAnimationFrame(rebuildFrame); rebuildFrame = requestAnimationFrame(build); };
        const mo = new MutationObserver(scheduleBuild);
        originals.forEach((el) => mo.observe(el, { attributes: true, attributeFilter: ["hidden"] }));
        let lastWidth = window.innerWidth;
        window.addEventListener("resize", () => {
            if (window.innerWidth !== lastWidth) { lastWidth = window.innerWidth; scheduleBuild(); }
        });

        build();
    });
}

// Project details modal and full-size image viewer (x-site.project-dialogs).
function initProjectDialogs() {
    const modal = document.getElementById("project-modal");
    const lightbox = document.getElementById("image-lightbox");
    if (!modal || !lightbox) return;
    const body = modal.querySelector("[data-project-modal-body]");
    const img = lightbox.querySelector("[data-lightbox-img]");
    const root = document.documentElement;

    const syncLock = () => {
        // Lock the page like the mobile nav does (Lenis ignores input while
        // modal-open is set); lenis.stop() would break the sticky header.
        root.classList.toggle("modal-open", modal.open || lightbox.open);
    };
    const show = (dialog) => { if (!dialog.open) dialog.showModal(); syncLock(); };

    const openProject = (card) => {
        const tpl = card.querySelector("template[data-project-detail]");
        if (!tpl) return;
        body.replaceChildren(tpl.content.cloneNode(true));
        modal.scrollTop = 0;
        show(modal);
    };
    const openImage = (src, alt) => {
        img.src = src;
        img.alt = alt || "";
        lightbox.scrollTop = 0;
        show(lightbox);
    };

    document.addEventListener("click", (e) => {
        const expand = e.target.closest("[data-image-expand]");
        if (expand) {
            e.preventDefault();
            openImage(expand.dataset.src, expand.dataset.alt);
            return;
        }
        const open = e.target.closest("[data-project-open]");
        if (open) {
            const card = open.closest("[data-project-card]");
            if (card) openProject(card);
        }
    });

    [modal, lightbox].forEach((dialog) => {
        dialog.addEventListener("click", (e) => {
            // Close on the close button, the backdrop, or the empty area around the image.
            if (e.target.closest("[data-dialog-close]") || e.target === dialog || e.target.matches("[data-lightbox-frame]")) {
                dialog.close();
            }
        });
        dialog.addEventListener("close", syncLock);
    });
    lightbox.addEventListener("close", () => { img.removeAttribute("src"); });
    modal.addEventListener("close", () => { body.replaceChildren(); });
}

initTheme();
initSmoothScroll();

document.addEventListener("DOMContentLoaded", () => {
    applyTheme(storedTheme());
    initHeader();
    initMobileNav();
    initProjectFilter();
    initCarousels();
    initProjectDialogs();
    initReveal();
    initCounters();
    initSpotlight();
    initTilt();
});
