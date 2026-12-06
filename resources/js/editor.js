/**
 * Tiptap editor factory. Loaded on demand by admin.js (dynamic import), so pages
 * without an editor do not download it.
 */
import { Editor } from "@tiptap/core";
import StarterKit from "@tiptap/starter-kit";
import Image from "@tiptap/extension-image";
import TextAlign from "@tiptap/extension-text-align";
import Placeholder from "@tiptap/extension-placeholder";

export function createEditor({ element, content, placeholder, onUpdate, onTransaction }) {
    return new Editor({
        element,
        extensions: [
            StarterKit.configure({
                heading: { levels: [2, 3] },
                codeBlock: false,
                link: { openOnClick: false, autolink: true, defaultProtocol: "https" },
            }),
            Image.configure({ inline: false }),
            TextAlign.configure({ types: ["heading", "paragraph"] }),
            Placeholder.configure({ placeholder: placeholder || "Write your message…" }),
        ],
        content: content || "",
        onUpdate,
        onTransaction,
    });
}
