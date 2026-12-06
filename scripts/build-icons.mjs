/**
 * Builds resources/css/icons.css: SVG icons drawn with CSS masks, so they inherit the
 * text colour and size like a font, without shipping an icon font.
 *
 *   <i class="icon icon-mail" aria-hidden="true"></i>
 *
 * Icons come from Lucide (ISC) and Simple Icons (CC0, brand logos); LinkedIn and
 * Windows are drawn here. Only the icons listed in ICONS are included. Add a line to
 * ICONS and run `npm run icons` to use a new one.
 */
import { readFileSync, writeFileSync } from "node:fs";
import { fileURLToPath } from "node:url";
import path from "node:path";

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const lucide = (name) => path.join(root, "node_modules/lucide-static/icons", `${name}.svg`);
const simple = (name) => path.join(root, "node_modules/simple-icons/icons", `${name}.svg`);

const CUSTOM = {
    linkedin:
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>',
    windows:
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M0 3.45 9.83 2.1v9.48H0zM10.96 1.94 24 0v11.48H10.96zM0 12.6h9.83v9.5L0 20.74zM10.96 12.6H24V24l-13.04-1.84z"/></svg>',
};

// icon name => [source, name, options]
const ICONS = {
    activity: ["lucide", "activity"],
    android2: ["simple", "android"],
    apple: ["simple", "apple"],
    "arrow-clockwise": ["lucide", "rotate-cw"],
    "arrow-counterclockwise": ["lucide", "rotate-ccw"],
    "arrow-down": ["lucide", "arrow-down"],
    "arrow-down-left": ["lucide", "arrow-down-left"],
    "arrow-left": ["lucide", "arrow-left"],
    "arrow-repeat": ["lucide", "refresh-cw"],
    "arrow-right": ["lucide", "arrow-right"],
    "arrow-up": ["lucide", "arrow-up"],
    "arrow-up-right": ["lucide", "arrow-up-right"],
    "arrows-angle-contract": ["lucide", "minimize-2"],
    "arrows-angle-expand": ["lucide", "maximize-2"],
    bag: ["lucide", "shopping-bag"],
    "bar-chart": ["lucide", "chart-column"],
    bezier2: ["lucide", "pen-tool"],
    "box-arrow-right": ["lucide", "log-out"],
    "box-arrow-up-right": ["lucide", "external-link"],
    boxes: ["lucide", "boxes"],
    briefcase: ["lucide", "briefcase"],
    "calendar-week": ["lucide", "calendar-days"],
    "chat-square-dots": ["lucide", "message-square-more"],
    "chat-square-text": ["lucide", "message-square-text"],
    "check-circle-fill": ["lucide", "circle-check"],
    check2: ["lucide", "check"],
    "check2-circle": ["lucide", "circle-check"],
    "chevron-down": ["lucide", "chevron-down"],
    "chevron-expand": ["lucide", "chevrons-up-down"],
    "chevron-left": ["lucide", "chevron-left"],
    "chevron-right": ["lucide", "chevron-right"],
    "chevron-up": ["lucide", "chevron-up"],
    "circle-fill": ["lucide", "circle", { fill: true }],
    "circle-half": ["lucide", "contrast"],
    clock: ["lucide", "clock"],
    "clock-history": ["lucide", "history"],
    cloud: ["lucide", "cloud"],
    "code-slash": ["lucide", "code"],
    "code-square": ["lucide", "square-code"],
    compass: ["lucide", "compass"],
    cpu: ["lucide", "cpu"],
    "credit-card": ["lucide", "credit-card"],
    database: ["lucide", "database"],
    "diagram-2": ["lucide", "network"],
    "diagram-3": ["lucide", "workflow"],
    display: ["lucide", "monitor"],
    envelope: ["lucide", "mail"],
    "envelope-at": ["lucide", "at-sign"],
    "envelope-check": ["lucide", "mail-check"],
    "envelope-dash": ["lucide", "mail-minus"],
    "envelope-open": ["lucide", "mail-open"],
    "envelope-paper": ["lucide", "newspaper"],
    "exclamation-circle": ["lucide", "circle-alert"],
    "exclamation-octagon": ["lucide", "octagon-alert"],
    "exclamation-triangle": ["lucide", "triangle-alert"],
    "exclamation-triangle-fill": ["lucide", "triangle-alert"],
    eye: ["lucide", "eye"],
    "eye-slash": ["lucide", "eye-off"],
    "file-earmark-arrow-down": ["lucide", "file-down"],
    "file-earmark-arrow-up": ["lucide", "file-up"],
    "filetype-html": ["lucide", "code-xml"],
    "filetype-js": ["lucide", "file-code"],
    "filetype-jsx": ["lucide", "atom"],
    "filetype-php": ["lucide", "file-code-2"],
    forward: ["lucide", "forward"],
    gear: ["lucide", "settings"],
    "gear-wide-connected": ["lucide", "cog"],
    "geo-alt": ["lucide", "map-pin"],
    git: ["lucide", "git-branch"],
    github: ["simple", "github"],
    gitlab: ["simple", "gitlab"],
    globe2: ["lucide", "globe"],
    "graph-up": ["lucide", "chart-line"],
    "graph-up-arrow": ["lucide", "trending-up"],
    grid: ["lucide", "layout-grid"],
    "grid-1x2": ["lucide", "layout-dashboard"],
    "hdd-network": ["lucide", "hard-drive"],
    "hdd-stack": ["lucide", "server"],
    "hourglass-split": ["lucide", "hourglass"],
    house: ["lucide", "house"],
    "house-door": ["lucide", "house"],
    hr: ["lucide", "minus"],
    image: ["lucide", "image"],
    images: ["lucide", "images"],
    inbox: ["lucide", "inbox"],
    "info-circle": ["lucide", "info"],
    "info-circle-fill": ["lucide", "info"],
    kanban: ["lucide", "square-kanban"],
    key: ["lucide", "key-round"],
    laptop: ["lucide", "laptop"],
    layers: ["lucide", "layers"],
    "layout-text-window": ["lucide", "panels-top-left"],
    "lightning-charge": ["lucide", "zap"],
    "link-45deg": ["lucide", "link"],
    linkedin: ["custom", "linkedin"],
    list: ["lucide", "menu"],
    "list-ol": ["lucide", "list-ordered"],
    "list-ul": ["lucide", "list"],
    "lock-fill": ["lucide", "lock"],
    moon: ["lucide", "moon"],
    mortarboard: ["lucide", "graduation-cap"],
    paperclip: ["lucide", "paperclip"],
    paragraph: ["lucide", "pilcrow"],
    "pc-display": ["lucide", "monitor-smartphone"],
    pencil: ["lucide", "pencil"],
    "pencil-square": ["lucide", "square-pen"],
    people: ["lucide", "users"],
    person: ["lucide", "user"],
    "person-badge": ["lucide", "id-card"],
    "person-lines-fill": ["lucide", "contact"],
    "person-lock": ["lucide", "user-lock"],
    "person-plus": ["lucide", "user-plus"],
    phone: ["lucide", "smartphone"],
    "play-circle": ["lucide", "circle-play"],
    "plus-lg": ["lucide", "plus"],
    "question-circle": ["lucide", "circle-question-mark"],
    quote: ["lucide", "quote"],
    reply: ["lucide", "reply"],
    "reply-all": ["lucide", "reply-all"],
    "reply-fill": ["lucide", "reply"],
    "rocket-takeoff": ["lucide", "rocket"],
    search: ["lucide", "search"],
    send: ["lucide", "send"],
    server: ["lucide", "server"],
    "shield-check": ["lucide", "shield-check"],
    "shield-lock": ["lucide", "shield"],
    "sign-stop": ["lucide", "octagon-x"],
    "signpost-split": ["lucide", "signpost"],
    sliders: ["lucide", "sliders-horizontal"],
    speedometer2: ["lucide", "gauge"],
    star: ["lucide", "star"],
    "star-fill": ["lucide", "star", { fill: true }],
    stopwatch: ["lucide", "timer"],
    sun: ["lucide", "sun"],
    tablet: ["lucide", "tablet"],
    telephone: ["lucide", "phone"],
    "text-center": ["lucide", "text-align-center"],
    "text-left": ["lucide", "text-align-start"],
    "text-right": ["lucide", "text-align-end"],
    tools: ["lucide", "wrench"],
    trash3: ["lucide", "trash-2"],
    triangle: ["lucide", "triangle"],
    "twitter-x": ["simple", "x"],
    "type-bold": ["lucide", "bold"],
    "type-h3": ["lucide", "heading-3"],
    "type-italic": ["lucide", "italic"],
    "type-strikethrough": ["lucide", "strikethrough"],
    "type-underline": ["lucide", "underline"],
    ubuntu: ["simple", "ubuntu"],
    upload: ["lucide", "upload"],
    "vector-pen": ["lucide", "pen-tool"],
    wind: ["lucide", "wind"],
    window: ["lucide", "app-window"],
    windows: ["custom", "windows"],
    wordpress: ["simple", "wordpress"],
    x: ["lucide", "x"],
    "x-circle-fill": ["lucide", "circle-x"],
    "x-lg": ["lucide", "x"],
};

function load(source, name, options = {}) {
    let svg = source === "custom" ? CUSTOM[name] : readFileSync(source === "lucide" ? lucide(name) : simple(name), "utf8");
    svg = svg
        .replace(/<!--[\s\S]*?-->/g, "")
        .replace(/<title>[\s\S]*?<\/title>/g, "")
        // Size and class only on the root <svg>; inner shapes (rect, etc.) keep their geometry.
        .replace(/<svg\b[^>]*>/, (tag) => tag.replace(/\s(class|width|height|role)="[^"]*"/g, ""))
        .replace(/currentColor/g, "#000")
        .replace(/\s+/g, " ")
        .trim();
    if (options.fill) svg = svg.replace('fill="none"', 'fill="#000"');
    return svg;
}

const missing = [];
const rules = [];
for (const [icon, [source, name, options]] of Object.entries(ICONS)) {
    try {
        const svg = load(source, name, options);
        rules.push(`.icon-${icon}{--icon:url("data:image/svg+xml,${encodeURIComponent(svg).replace(/'/g, "%27")}")}`);
    } catch {
        missing.push(`${icon} -> ${source}:${name}`);
    }
}
if (missing.length) {
    console.error("Missing icons:\n  " + missing.join("\n  "));
    process.exit(1);
}

const css = `/* Generated by scripts/build-icons.mjs. Do not edit by hand: run \`npm run icons\`. */
.icon {
    display: inline-block;
    width: 1em;
    height: 1em;
    flex-shrink: 0;
    vertical-align: -0.125em;
    background-color: currentColor;
    -webkit-mask: var(--icon) center / contain no-repeat;
    mask: var(--icon) center / contain no-repeat;
}
${rules.join("\n")}
`;
writeFileSync(path.join(root, "resources/css/icons.css"), css);
console.log(`icons.css: ${rules.length} icons, ${(css.length / 1024).toFixed(1)} KB`);
