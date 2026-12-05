/**
 * Public site behaviour: theme switching, header state, mobile navigation,
 * and project filtering. Kept deliberately small and dependency-free.
 */

const STORAGE_KEY = "vtapp-theme";
const media = window.matchMedia("(prefers-color-scheme: dark)");

function storedTheme() {
    const value = localStorage.getItem(STORAGE_KEY);
    return value === "dark" || value === "system" ? value : "light";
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

function initTheme() {
    applyTheme(storedTheme());

    document.querySelectorAll("[data-theme-set]").forEach((button) => {
        button.addEventListener("click", () => {
            localStorage.setItem(STORAGE_KEY, button.dataset.themeSet);
            applyTheme(button.dataset.themeSet);
        });
    });

    media.addEventListener("change", () => {
        if (storedTheme() === "system") applyTheme("system");
    });
}

function initHeader() {
    const header = document.querySelector(".site-header");
    if (!header) return;

    const update = () => {
        header.dataset.scrolled = String(window.scrollY > 8);
    };
    update();
    window.addEventListener("scroll", update, { passive: true });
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
        document.body.style.overflow = open ? "hidden" : "";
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

initTheme();

document.addEventListener("DOMContentLoaded", () => {
    applyTheme(storedTheme());
    initHeader();
    initMobileNav();
    initProjectFilter();
});
