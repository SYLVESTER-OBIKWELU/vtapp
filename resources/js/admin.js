/**
 * Admin panel behaviour. Livewire (and Alpine) are bundled here and started
 * manually, so the editor and chips components are registered before Alpine
 * boots. The layout uses @livewireScriptConfig instead of auto-injected scripts.
 */
import { Livewire, Alpine } from "../../vendor/livewire/livewire/dist/livewire.esm";
import { applyTheme, fadeTheme, storedTheme, switchTheme } from "./theme.js";

/* ---------- Theme (delegated, so it survives wire:navigate) ---------- */
const STORAGE_KEY = "vtapp-theme";
document.addEventListener("click", (e) => {
    const button = e.target.closest("[data-theme-set]");
    if (!button) return;
    localStorage.setItem(STORAGE_KEY, button.dataset.themeSet);
    switchTheme(button.dataset.themeSet, button);
});
window.matchMedia("(prefers-color-scheme: dark)").addEventListener("change", () => {
    if (storedTheme() === "system") fadeTheme("system");
});
const syncTheme = () => applyTheme(storedTheme());
document.addEventListener("DOMContentLoaded", syncTheme);
document.addEventListener("livewire:navigated", syncTheme);

/* ---------- Mobile sidebar ---------- */
const setSidebar = (open) => {
    document.documentElement.classList.toggle("sidebar-open", open);
    document.querySelectorAll("[data-sidebar-toggle]").forEach((b) => b.setAttribute("aria-expanded", String(open)));
};
document.addEventListener("click", (e) => {
    if (e.target.closest("[data-sidebar-toggle]")) setSidebar(!document.documentElement.classList.contains("sidebar-open"));
    else if (e.target.closest("[data-sidebar-close], .adm-scrim")) setSidebar(false);
});
document.addEventListener("keydown", (e) => { if (e.key === "Escape") setSidebar(false); });
document.addEventListener("livewire:navigated", () => setSidebar(false));

/* ---------- Toasts ---------- */
const ICONS = {
    success: "icon-check-circle-fill text-emerald-500",
    error: "icon-x-circle-fill text-red-500",
    warning: "icon-exclamation-triangle-fill text-amber-500",
    info: "icon-info-circle-fill text-accent",
};
export function toast(text, icon = "success") {
    let region = document.querySelector(".adm-toasts");
    if (!region) {
        region = document.createElement("div");
        region.className = "adm-toasts";
        region.setAttribute("role", "status");
        region.setAttribute("aria-live", "polite");
        document.body.appendChild(region);
    }
    const el = document.createElement("div");
    el.className = "adm-toast";
    const i = document.createElement("i");
    i.className = `icon ${ICONS[icon] || ICONS.info} mt-0.5 text-base`;
    const p = document.createElement("p");
    p.className = "flex-1 leading-snug";
    p.textContent = text;
    el.append(i, p);
    region.appendChild(el);
    setTimeout(() => {
        el.classList.add("is-leaving");
        setTimeout(() => el.remove(), 250);
    }, 4200);
}
window.toast = toast;

// Livewire: $this->dispatch('alert', text: '...', icon: 'success')
window.addEventListener("alert", (e) => toast(e.detail?.text || e.detail?.title || "Done", e.detail?.icon));
window.addEventListener("response", (e) => toast(e.detail?.text || "Done", e.detail?.icon));

// Flash messages rendered by the layout (session 'success' / 'error').
const showFlash = () => {
    document.querySelectorAll("[data-flash]").forEach((el) => {
        toast(el.dataset.flash, el.dataset.flashType || "success");
        el.remove();
    });
};
document.addEventListener("DOMContentLoaded", showFlash);
document.addEventListener("livewire:navigated", showFlash);

/* ---------- Rich text editor ---------- */
// Usage (see x-admin.editor): x-data="richEditor($wire.entangle('body'), { placeholder, uploads })"
Alpine.data("richEditor", (model, options = {}) => {
    let editor = null; // kept outside Alpine's reactive proxy on purpose
    let destroyed = false;

    return {
        html: model,
        state: {},
        uploading: false,

        async init() {
            const { createEditor } = await import("./editor.js");
            if (destroyed) return; // removed while the editor chunk was loading
            editor = createEditor({
                element: this.$refs.editor,
                content: this.html,
                placeholder: options.placeholder,
                onUpdate: ({ editor: ed }) => {
                    this.html = ed.isEmpty ? "" : ed.getHTML();
                },
                onTransaction: () => this.refresh(),
            });

            // External resets (e.g. after sending) clear or replace the content.
            this.$watch("html", (value) => {
                if (!editor) return;
                const current = editor.isEmpty ? "" : editor.getHTML();
                if ((value || "") !== current) editor.commands.setContent(value || "", { emitUpdate: false });
            });
            this.refresh();
        },

        destroy() {
            destroyed = true;
            editor?.destroy();
            editor = null;
        },

        refresh() {
            if (!editor) return;
            const is = (name, attrs) => editor.isActive(name, attrs);
            this.state = {
                bold: is("bold"), italic: is("italic"), underline: is("underline"), strike: is("strike"),
                h2: is("heading", { level: 2 }), h3: is("heading", { level: 3 }),
                bullet: is("bulletList"), ordered: is("orderedList"), quote: is("blockquote"), link: is("link"),
                left: editor.isActive({ textAlign: "left" }), center: editor.isActive({ textAlign: "center" }), right: editor.isActive({ textAlign: "right" }),
                canUndo: editor.can().undo(), canRedo: editor.can().redo(),
            };
        },

        run(command, ...args) {
            const chain = editor.chain().focus();
            chain[command](...args).run();
        },

        setLink() {
            const previous = editor.getAttributes("link").href || "";
            const url = window.prompt("Link URL (leave empty to remove)", previous || "https://");
            if (url === null) return;
            if (url.trim() === "" || url.trim() === "https://") {
                editor.chain().focus().extendMarkRange("link").unsetLink().run();
                return;
            }
            editor.chain().focus().extendMarkRange("link").setLink({ href: url.trim() }).run();
        },

        pickImage() {
            if (options.uploads) this.$refs.file.click();
            else this.insertImageUrl();
        },

        insertImageUrl() {
            const url = window.prompt("Image URL", "https://");
            if (url && url.trim() !== "https://") editor.chain().focus().setImage({ src: url.trim() }).run();
        },

        // Uploads through the Livewire component (HandlesEditorImages trait).
        uploadImage(event) {
            const file = event.target.files?.[0];
            event.target.value = "";
            if (!file) return;
            if (!file.type.startsWith("image/")) return toast("Please choose an image file.", "error");
            if (file.size > 4 * 1024 * 1024) return toast("Images must be 4 MB or smaller.", "error");

            this.uploading = true;
            this.$wire.upload(
                "editorImage",
                file,
                async () => {
                    try {
                        const url = await this.$wire.call("storeEditorImage");
                        if (url) editor.chain().focus().setImage({ src: url, alt: file.name.replace(/\.[^.]+$/, "") }).run();
                    } finally {
                        this.uploading = false;
                    }
                },
                () => {
                    this.uploading = false;
                    toast("The image could not be uploaded.", "error");
                }
            );
        },
    };
});

/* ---------- Email chips input ---------- */
// Usage (see x-admin.email-chips): x-data="emailChips($wire.entangle('to'))"
const EMAIL = /^[^\s@<>(),;:"[\]]+@[^\s@<>(),;:"[\]]+\.[^\s@<>(),;:"[\]]{2,}$/i;
Alpine.data("emailChips", (model, options = {}) => ({
    emails: model,
    draft: "",
    suggestions: [],
    active: -1,
    open: false,
    _timer: null,
    _seq: 0,

    valid(email) {
        return EMAIL.test(email);
    },

    add(raw) {
        const found = String(raw || "")
            .split(/[\s,;]+/)
            .map((s) => s.trim().replace(/^<|>$/g, "").toLowerCase())
            .filter(Boolean);
        if (!found.length) return;
        const list = Array.isArray(this.emails) ? [...this.emails] : [];
        found.forEach((email) => { if (!list.includes(email)) list.push(email); });
        this.emails = list;
        this.draft = "";
        this.close();
    },

    commit() {
        this.add(this.draft);
    },

    remove(index) {
        const list = [...(this.emails || [])];
        list.splice(index, 1);
        this.emails = list;
    },

    // Suggestions from people you have emailed, enquiries and subscribers.
    lookup() {
        if (!options.suggest) return;
        clearTimeout(this._timer);
        const q = this.draft.trim();
        if (!q || /[\s,;]/.test(q)) return this.close();
        this._timer = setTimeout(async () => {
            const seq = ++this._seq;
            try {
                const results = await this.$wire.suggestEmails(q, this.emails || []);
                if (seq !== this._seq || this.draft.trim() !== q) return; // a newer search is in flight
                this.suggestions = results || [];
                this.active = this.suggestions.length ? 0 : -1;
                this.open = this.suggestions.length > 0;
            } catch {
                this.close();
            }
        }, 180);
    },

    pick(item) {
        if (item) this.add(item.email);
        this.$refs.input?.focus();
    },

    close() {
        this.open = false;
        this.suggestions = [];
        this.active = -1;
    },

    keydown(e) {
        if (this.open && ["ArrowDown", "ArrowUp"].includes(e.key)) {
            e.preventDefault();
            const n = this.suggestions.length;
            this.active = (this.active + (e.key === "ArrowDown" ? 1 : -1) + n) % n;
            return;
        }
        if (this.open && e.key === "Escape") {
            e.preventDefault();
            return this.close();
        }
        if (this.open && this.active >= 0 && ["Enter", "Tab"].includes(e.key)) {
            e.preventDefault();
            return this.pick(this.suggestions[this.active]);
        }
        if (["Enter", ",", ";", "Tab"].includes(e.key) && this.draft.trim()) {
            e.preventDefault();
            this.commit();
        } else if (e.key === "Backspace" && !this.draft && this.emails?.length) {
            this.remove(this.emails.length - 1);
        }
    },

    blur() {
        // Clicking a suggestion keeps focus (mousedown.prevent), so this is a real blur.
        this.commit();
        this.close();
    },

    paste(e) {
        const text = e.clipboardData?.getData("text") || "";
        if (/[\s,;]/.test(text.trim())) {
            e.preventDefault();
            this.add(this.draft + text);
        }
    },
}));

/* ---------- Loading indicators ---------- */
// 1) A slim progress bar at the top of the page while any Livewire request runs
//    (shown only if it takes longer than 150 ms, so instant actions stay calm).
let inFlight = 0;
let barTimer = null;
const bar = () => {
    let el = document.getElementById("adm-progress");
    if (!el) {
        el = document.createElement("div");
        el.id = "adm-progress";
        el.className = "adm-progress";
        el.setAttribute("aria-hidden", "true");
        document.body.appendChild(el);
    }
    return el;
};
const setBusy = (busy) => {
    document.documentElement.toggleAttribute("data-busy", busy);
    clearTimeout(barTimer);
    if (busy) barTimer = setTimeout(() => bar().classList.add("is-active"), 150);
    else bar().classList.remove("is-active");
};
Livewire.hook("request", ({ respond, fail }) => {
    inFlight++;
    setBusy(true);
    const done = () => {
        inFlight = Math.max(0, inFlight - 1);
        if (!inFlight) setBusy(false);
    };
    respond(done);
    fail(done);
});

// 2) A spinner on the exact control that started the request (buttons, icon
//    buttons, toggles, submit buttons). The class also blocks double clicks.
let trigger = null;
let triggerAt = 0;
const isWireAction = (el) => el.getAttributeNames().some((n) => n.startsWith("wire:click") || n.startsWith("wire:model.live"));
const remember = (el) => {
    trigger = el;
    triggerAt = Date.now();
};
document.addEventListener("click", (e) => {
    let el = e.target instanceof Element ? e.target : null;
    while (el && el !== document.body) {
        if (isWireAction(el)) return remember(el.closest(".toggle") || el);
        el = el.parentElement;
    }
}, true);
document.addEventListener("submit", (e) => {
    const form = e.target;
    if (form.getAttributeNames().some((n) => n.startsWith("wire:submit"))) {
        remember(e.submitter || form.querySelector('[type="submit"]') || document.querySelector(`[type="submit"][form="${form.id}"]`));
    }
}, true);
Livewire.hook("commit", ({ component, succeed, fail }) => {
    const el = trigger;
    if (!el || Date.now() - triggerAt > 1000 || !(component.el.contains(el) || el.form && component.el.contains(el.form))) return;
    trigger = null;
    el.classList.add("is-loading");
    el.setAttribute("aria-busy", "true");
    const clear = () => {
        el.classList.remove("is-loading");
        el.removeAttribute("aria-busy");
    };
    succeed(() => queueMicrotask(() => {
        clear();
        revealErrors(component.el);
    }));
    fail(() => {
        clear();
        toast("Something went wrong. Please try again.", "error");
    });
});

// 3) When an action is rejected by validation, say so and bring the first
//    message into view (errors can sit above the fold on long forms).
function revealErrors(root) {
    requestAnimationFrame(() => {
        const errors = [...root.querySelectorAll(".field-error")].filter((el) => el.offsetParent !== null && el.textContent.trim());
        if (!errors.length) return;
        const first = errors[0];
        toast(errors.length > 1 ? `${first.textContent.trim()} (and ${errors.length - 1} more)` : first.textContent.trim(), "error");
        const rect = first.getBoundingClientRect();
        if (rect.top < 80 || rect.bottom > window.innerHeight) {
            first.scrollIntoView({ behavior: "smooth", block: "center" });
        }
        const field = first.parentElement?.querySelector("input:not([type=hidden]):not([type=file]), textarea, select, .ProseMirror");
        field?.focus?.({ preventScroll: true });
    });
}


/* ---------- Inbox widescreen reading (state on <html>, so Livewire updates never reset it) ---------- */
const WIDE_KEY = "vtapp-inbox-wide";
const applyWide = () => document.documentElement.toggleAttribute("data-inbox-wide", localStorage.getItem(WIDE_KEY) === "1");
applyWide();
document.addEventListener("livewire:navigated", applyWide);
document.addEventListener("click", (e) => {
    const button = e.target.closest("[data-inbox-wide-toggle]");
    if (!button) return;
    const wide = !document.documentElement.hasAttribute("data-inbox-wide");
    localStorage.setItem(WIDE_KEY, wide ? "1" : "0");
    document.documentElement.toggleAttribute("data-inbox-wide", wide);
    button.setAttribute("aria-pressed", String(wide));
});

/* ---------- Inbox message frame ---------- */
// Renders an email in a sandboxed iframe (no scripts; CSP inside the frame).
// Simple emails follow the admin theme; designed emails that set their own
// backgrounds keep their light look, so their text never ends up unreadable.
Alpine.data("mailFrame", (html) => ({
    html: html || "",
    images: true,
    dark: document.documentElement.classList.contains("dark"),
    observer: null,

    init() {
        this.observer = new MutationObserver(() => {
            this.dark = document.documentElement.classList.contains("dark");
        });
        this.observer.observe(document.documentElement, { attributes: true, attributeFilter: ["class"] });
        this._onResize = () => this.fit();
        window.addEventListener("resize", this._onResize);
    },

    destroy() {
        this.observer?.disconnect();
        window.removeEventListener("resize", this._onResize);
    },

    get designed() {
        return /bgcolor\s*=|background(-color)?\s*:|<style[\s>]/i.test(this.html);
    },

    get themed() {
        return this.dark && !this.designed;
    },

    doc() {
        const p = this.themed
            ? { bg: "#151922", fg: "#e3e6ec", muted: "#9ba1ad", link: "#8ea1ff", rule: "#323847" }
            : { bg: "#ffffff", fg: "#1f2430", muted: "#5a6170", link: "#2f5bff", rule: "#d6dae3" };
        const img = this.images ? "* data: blob:" : "data:";
        const csp = `default-src 'none'; img-src ${img}; style-src 'unsafe-inline' https: http:; font-src https: data:; media-src https:`;
        // Closing tags are built from parts so no "</body>"-style text ever appears in page markup.
        const end = (tag) => "<" + "/" + tag + ">";
        const css = [
            "html,body{margin:0}",
            `body{padding:20px 22px;font:14px/1.6 -apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:${p.fg};background:${p.bg};word-wrap:break-word;overflow-wrap:anywhere}`,
            `a{color:${p.link}}`,
            "img{max-width:100%;height:auto}table{max-width:100%}",
            `blockquote{margin:0 0 0 .5em;padding-left:1em;border-left:3px solid ${p.rule};color:${p.muted}}`,
            `hr{border:0;border-top:1px solid ${p.rule}}`,
            // Narrow readers (phones): shrink fixed-width (600px) newsletter layouts to fit instead of cutting them off.
            "@media (max-width:640px){body{padding:14px 12px;overflow-x:auto}table{width:100%!important;max-width:100%!important}td{max-width:100%}img{max-width:100%!important;height:auto!important}}",
        ].join("");
        return `<!doctype html><html><head><meta charset="utf-8"><meta http-equiv="Content-Security-Policy" content="${csp}"><base target="_blank"><style>${css}${end("style")}${end("head")}<body>${this.html}`;
    },

    fit() {
        const frame = this.$refs.frame;
        try {
            frame.style.height = frame.contentDocument.documentElement.scrollHeight + 4 + "px";
        } catch {
            /* cross-origin guard */
        }
    },
}));

/* ---------- Collapsible sidebar (desktop) ---------- */
// State lives on <html> (set before first paint in partials/admin/head), so
// wire:navigate page swaps keep it.
const COLLAPSE_KEY = "vtapp-sidebar-collapsed";
const syncCollapseButton = () => {
    const collapsed = document.documentElement.hasAttribute("data-sidebar-collapsed");
    document.querySelectorAll("[data-sidebar-collapse]").forEach((b) => {
        const label = collapsed ? "Expand sidebar" : "Collapse sidebar";
        b.setAttribute("aria-label", label);
        b.setAttribute("title", label);
        b.setAttribute("aria-expanded", String(!collapsed));
    });
};
document.addEventListener("click", (e) => {
    if (!e.target.closest("[data-sidebar-collapse]")) return;
    const collapsed = !document.documentElement.hasAttribute("data-sidebar-collapsed");
    document.documentElement.toggleAttribute("data-sidebar-collapsed", collapsed);
    localStorage.setItem(COLLAPSE_KEY, collapsed ? "1" : "0");
    syncCollapseButton();
});
document.addEventListener("DOMContentLoaded", syncCollapseButton);
document.addEventListener("livewire:navigated", syncCollapseButton);

// wire:navigate replaces <html> attributes with the new page's, so put the
// remembered layout states back during the swap, before the browser paints.
const restoreLayoutState = () => {
    document.documentElement.toggleAttribute("data-sidebar-collapsed", localStorage.getItem(COLLAPSE_KEY) === "1");
    applyWide();
    syncCollapseButton();
};
document.addEventListener("livewire:navigating", (e) => e.detail?.onSwap?.(restoreLayoutState));
document.addEventListener("livewire:navigated", restoreLayoutState);

/* ---------- Inbox list: open conversations without reloading the list ---------- */
// Rows update instantly (selection, unread dot, reader placeholder); only the
// InboxReader component makes a request. Page state lives on <html> so list
// re-renders never undo it.
Alpine.data("inboxList", (initialId) => ({
    init() {
        this.setActive(initialId);
        this._closed = () => this.close();
        window.addEventListener("conversation-closed", this._closed);
        this._unhook = Livewire.hook("commit", ({ component, succeed }) => {
            if (component.name === "admin.inbox") succeed(() => queueMicrotask(() => this.setActive(this.$root.dataset.active || null)));
            if (component.name === "admin.inbox-reader") succeed(() => queueMicrotask(() => this.$root.querySelector(".inbox-reader")?.classList.remove("is-loading")));
        });
    },
    destroy() {
        window.removeEventListener("conversation-closed", this._closed);
        this._unhook?.();
    },
    setActive(id) {
        this.$root.dataset.active = id ?? "";
        document.documentElement.toggleAttribute("data-inbox-reading", Boolean(id));
        this.$root.querySelectorAll("[data-row]").forEach((row) => row.classList.toggle("is-active", String(id) === row.dataset.row));
    },
    open(id, el) {
        this.setActive(id);
        el.closest("[data-row]")?.querySelector("[data-unread-dot]")?.classList.replace("bg-accent", "bg-transparent");
        this.$root.querySelector(".inbox-reader")?.classList.add("is-loading");
        this.$wire.$set("openId", id, false); // keeps ?m= in the address bar, no request
        Livewire.dispatchTo("admin.inbox-reader", "open-conversation", { id });
    },
    close() {
        this.setActive(null);
        this.$wire.$set("openId", null, false);
    },
}));

// Start last: every Alpine component above must be registered before Alpine boots.
Livewire.start();
