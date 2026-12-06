/**
 * Shared colour theme handling (light / dark / system) for the public site and
 * the admin panel. The inline script in each <head> applies the saved theme
 * before first paint; this module keeps it in sync and animates changes.
 */

const STORAGE_KEY = "vtapp-theme";
const media = window.matchMedia("(prefers-color-scheme: dark)");

export function storedTheme() {
    const value = localStorage.getItem(STORAGE_KEY);
    return value === "light" || value === "dark" ? value : "system";
}

export function applyTheme(theme) {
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
export function fadeTheme(theme) {
    const root = document.documentElement;
    root.classList.add("theme-fading");
    applyTheme(theme);
    clearTimeout(fadeTheme.timer);
    fadeTheme.timer = setTimeout(() => root.classList.remove("theme-fading"), 500);
}

/** Circular reveal from the clicked control, via the View Transitions API. */
export function switchTheme(theme, origin) {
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

export function prefersReducedMotion() {
    return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
}

export function initTheme() {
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
