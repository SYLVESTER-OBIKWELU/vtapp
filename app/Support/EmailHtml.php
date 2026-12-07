<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

/**
 * Sanitises rich-text HTML written in the admin editor and prepares it for email.
 *
 * clean()    keeps an allowlist of formatting tags/attributes and drops everything else
 *            (scripts, event handlers, javascript: links, unknown tags keep only their text).
 * forEmail() cleans the HTML, makes image URLs absolute and adds inline styles plus the
 *            m-* dark-mode classes used by the mail layout. Plain text (older messages) is
 *            converted to paragraphs.
 */
class EmailHtml
{
    private const ALLOWED = [
        'p' => ['style'], 'br' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [],
        's' => [], 'strike' => [], 'code' => [], 'h2' => ['style'], 'h3' => ['style'], 'ul' => [], 'ol' => ['start'],
        'li' => [], 'blockquote' => [], 'hr' => [], 'a' => ['href', 'title'], 'img' => ['src', 'alt', 'width', 'height'],
    ];

    /** Inline styles for email clients, keyed by tag: [style, dark-mode class]. */
    private const EMAIL_STYLES = [
        'p' => ['margin:0 0 14px; font-size:15px; line-height:1.75; color:#4a5160;', 'm-body'],
        'h2' => ['margin:26px 0 10px; font-size:21px; line-height:1.3; font-weight:600; letter-spacing:-0.01em; color:#0c0f17;', 'm-strong'],
        'h3' => ['margin:22px 0 8px; font-size:17px; line-height:1.35; font-weight:600; color:#0c0f17;', 'm-strong'],
        'ul' => ['margin:0 0 14px; padding-left:22px; color:#4a5160;', 'm-body'],
        'ol' => ['margin:0 0 14px; padding-left:22px; color:#4a5160;', 'm-body'],
        'li' => ['margin:0 0 6px; font-size:15px; line-height:1.7;', null],
        'blockquote' => ['margin:0 0 14px; padding:4px 0 4px 16px; border-left:3px solid #2f5bff; color:#5a6170; font-style:italic;', 'm-body'],
        'a' => ['color:#2f5bff; text-decoration:underline;', 'm-accent'],
        'img' => ['display:block; max-width:100%; height:auto; margin:6px 0 16px; border-radius:10px; border:0;', null],
        'hr' => ['border:0; border-top:1px solid #e4e6eb; margin:24px 0;', 'm-line'],
        'strong' => ['font-weight:600; color:#0c0f17;', 'm-strong'],
        'code' => ["font-family:'Geist Mono', ui-monospace, Menlo, monospace; font-size:13px; padding:1px 5px; border-radius:4px; background:#f1f3f6;", null],
    ];

    public static function isHtml(?string $value): bool
    {
        return $value !== null && preg_match('/<\s*(p|br|h[1-6]|ul|ol|li|strong|em|a|img|blockquote|div|span)\b/i', $value) === 1;
    }

    /** Plain-text preview, e.g. for inbox preheaders and tables. */
    public static function excerpt(?string $value, int $limit = 120): string
    {
        $text = self::isHtml($value)
            ? html_entity_decode(strip_tags(preg_replace('/<\/(p|h2|h3|li|blockquote)>|<br\s*\/?>/i', ' ', self::clean($value))), ENT_QUOTES | ENT_HTML5)
            : (string) $value;

        return Str::limit(trim(preg_replace('/\s+/u', ' ', $text)), $limit);
    }

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $doc = self::load($html);
        $root = $doc->getElementById('__root');
        self::sanitizeChildren($root);

        return self::inner($root);
    }

    /** HTML ready to drop into an email body. */
    public static function forEmail(?string $value): string
    {
        if (! self::isHtml($value)) {
            $paragraphs = preg_split('/\R{2,}/', trim((string) $value)) ?: [];

            return collect($paragraphs)->filter()->map(fn ($p) => '<p class="m-body" style="' . self::EMAIL_STYLES['p'][0] . '">' . nl2br(e(trim($p))) . '</p>')->implode('');
        }

        $doc = self::load(self::clean($value));
        $root = $doc->getElementById('__root');

        foreach (iterator_to_array($root->getElementsByTagName('*')) as $el) {
            /** @var DOMElement $el */
            $tag = strtolower($el->tagName);
            if ($tag === 'img') {
                $el->setAttribute('src', self::absoluteUrl($el->getAttribute('src')));
                $el->setAttribute('width', $el->getAttribute('width') ?: '512');
            }
            if ($tag === 'a') {
                $el->setAttribute('target', '_blank');
                $el->setAttribute('rel', 'noopener');
            }
            if (isset(self::EMAIL_STYLES[$tag])) {
                [$style, $class] = self::EMAIL_STYLES[$tag];
                if ($tag === 'p' && $el->parentNode instanceof DOMElement && strtolower($el->parentNode->tagName) === 'li') {
                    $style = 'margin:0; font-size:15px; line-height:1.7; color:#4a5160;';
                }
                $el->setAttribute('style', $style . ' ' . $el->getAttribute('style'));
                if ($class) {
                    $el->setAttribute('class', $class);
                }
            }
        }

        return self::inner($root);
    }

    /**
     * HTML for an email sent without the VTAPP template: cleaned, absolute image URLs and
     * only the bare minimum of inline styling, so it reads like a message from any mail app
     * (the recipient's client picks the fonts and colours, including dark mode).
     */
    public static function forPlainEmail(?string $value): string
    {
        if (! self::isHtml($value)) {
            $paragraphs = preg_split('/\R{2,}/', trim((string) $value)) ?: [];

            return collect($paragraphs)->filter()->map(fn ($p) => '<p>' . nl2br(e(trim($p))) . '</p>')->implode('');
        }

        $doc = self::load(self::clean($value));
        $root = $doc->getElementById('__root');

        foreach (iterator_to_array($root->getElementsByTagName('*')) as $el) {
            /** @var DOMElement $el */
            match (strtolower($el->tagName)) {
                'img' => (function () use ($el) {
                    $el->setAttribute('src', self::absoluteUrl($el->getAttribute('src')));
                    $el->setAttribute('style', 'max-width:100%; height:auto;');
                })(),
                'a' => $el->setAttribute('target', '_blank'),
                'blockquote' => $el->setAttribute('style', 'margin:0 0 0 0.8ex; padding-left:1ex; border-left:1px solid #ccc;'),
                default => null,
            };
        }

        return self::inner($root);
    }

    private static function load(string $html): DOMDocument
    {
        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?><div id="__root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $doc;
    }

    private static function inner(DOMNode $node): string
    {
        $html = '';
        foreach ($node->childNodes as $child) {
            $html .= $node->ownerDocument->saveHTML($child);
        }

        return trim($html);
    }

    private static function sanitizeChildren(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                continue;
            }
            if (! $child instanceof DOMElement) {
                $node->removeChild($child); // comments, processing instructions

                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'svg', 'math', 'template', 'head', 'meta', 'link'], true)) {
                $node->removeChild($child);

                continue;
            }

            self::sanitizeChildren($child);

            if (! array_key_exists($tag, self::ALLOWED)) {
                // Unknown wrapper (div, span, h1…): keep its content.
                $replacement = in_array($tag, ['h1', 'h4', 'h5', 'h6'], true) ? $child->ownerDocument->createElement($tag === 'h1' ? 'h2' : 'h3') : null;
                $target = $replacement ?? $child->ownerDocument->createDocumentFragment();
                while ($child->firstChild) {
                    $target->appendChild($child->firstChild);
                }
                $node->replaceChild($target, $child);

                continue;
            }

            foreach (iterator_to_array($child->attributes) as $attr) {
                $name = strtolower($attr->name);
                if (! in_array($name, self::ALLOWED[$tag], true)) {
                    $child->removeAttribute($attr->name);

                    continue;
                }
                if ($name === 'style') {
                    // Only text alignment survives (set by the editor's align buttons).
                    preg_match('/text-align\s*:\s*(left|center|right|justify)/i', $attr->value, $m);
                    $m ? $child->setAttribute('style', 'text-align:' . strtolower($m[1]) . ';') : $child->removeAttribute('style');
                }
                if (in_array($name, ['href', 'src'], true) && ! self::safeUrl($attr->value, $name === 'src')) {
                    $child->removeAttribute($attr->name);
                }
            }

            if ($tag === 'img' && ! $child->hasAttribute('src')) {
                $node->removeChild($child);
            }
        }
    }

    private static function safeUrl(string $url, bool $image): bool
    {
        $url = trim($url);
        if ($url === '' || str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return $url !== '';
        }
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return $image ? in_array($scheme, ['http', 'https'], true) : in_array($scheme, ['http', 'https', 'mailto', 'tel'], true);
    }

    private static function absoluteUrl(string $url): string
    {
        return str_starts_with($url, '/') && ! str_starts_with($url, '//') ? url($url) : $url;
    }
}
