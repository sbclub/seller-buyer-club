<?php

namespace App\Services\Blog;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Cleans article HTML from the admin rich-text editor before it is stored and shown publicly.
 *
 * Allow-list based: only the tags and attributes below survive. Unknown tags are unwrapped
 * (their text is kept), dangerous tags are removed with their content, and links/images may only
 * point to http(s), mailto, tel or site-relative URLs.
 */
class BlogContentSanitizer
{
    /** @var array<string, list<string>> tag => allowed attributes */
    private const ALLOWED = [
        'p' => [], 'br' => [], 'hr' => [],
        'h2' => [], 'h3' => [], 'h4' => [],
        'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [], 'sub' => [], 'sup' => [], 'mark' => [],
        'blockquote' => [], 'pre' => [], 'code' => [],
        'ul' => [], 'ol' => ['start'], 'li' => [],
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'figure' => [], 'figcaption' => [],
        'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => ['colspan', 'rowspan', 'scope'], 'td' => ['colspan', 'rowspan'],
    ];

    /** The post title is the page's only <h1>, so headings inside the body start at <h2>. */
    private const RENAME = ['h1' => 'h2', 'h5' => 'h4', 'h6' => 'h4'];

    private const REMOVE_WITH_CONTENT = [
        'script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet', 'form', 'input', 'button',
        'select', 'textarea', 'option', 'noscript', 'template', 'svg', 'math', 'link', 'meta', 'base', 'head',
        'title', 'audio', 'video', 'source', 'track', 'canvas', 'dialog', 'portal',
    ];

    private const NUMERIC_ATTRIBUTES = ['width', 'height', 'colspan', 'rowspan', 'start'];

    public function clean(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="sbc-blog-root">'.$html.'</div></body></html>',
            LIBXML_NONET,
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('sbc-blog-root');

        if (! $root) {
            return '';
        }

        $this->cleanChildren($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return trim($output);
    }

    /**
     * True when the HTML has no readable text and no image (e.g. the editor's empty "<p><br></p>").
     */
    public function isEmpty(?string $html): bool
    {
        $html = (string) $html;

        if (stripos($html, '<img') !== false) {
            return false;
        }

        $text = html_entity_decode(strip_tags(str_replace('<', ' <', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(str_replace("\u{00A0}", ' ', $text)) === '';
    }

    public function readingTime(?string $html, int $wordsPerMinute = 200): int
    {
        $text = html_entity_decode(strip_tags(str_replace('<', ' <', (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return max(1, (int) ceil(count($words) / $wordsPerMinute));
    }

    private function cleanChildren(DOMNode $node): void
    {
        // Copy first: the live list changes while nodes are removed or unwrapped.
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                continue;
            }

            if (! $child instanceof DOMElement) {
                $node->removeChild($child); // comments, CDATA, processing instructions

                continue;
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, self::REMOVE_WITH_CONTENT, true)) {
                $node->removeChild($child);

                continue;
            }

            $this->cleanChildren($child);

            if (isset(self::RENAME[$tag])) {
                $child = $this->rename($child, self::RENAME[$tag]);
                $tag = self::RENAME[$tag];
            }

            if (! array_key_exists($tag, self::ALLOWED)) {
                $this->unwrap($child);

                continue;
            }

            $this->cleanAttributes($child, $tag);
        }
    }

    private function cleanAttributes(DOMElement $element, string $tag): void
    {
        $allowed = self::ALLOWED[$tag];

        foreach (iterator_to_array($element->attributes) as $attribute) {
            $name = strtolower($attribute->nodeName);
            $value = trim($attribute->nodeValue ?? '');

            $keep = in_array($name, $allowed, true)
                && (! in_array($name, self::NUMERIC_ATTRIBUTES, true) || ctype_digit($value));

            if (! $keep) {
                $element->removeAttribute($attribute->nodeName);
            }
        }

        if ($tag === 'a') {
            $href = $element->getAttribute('href');

            if ($href !== '' && ! $this->isSafeUrl($href, allowMail: true)) {
                $element->removeAttribute('href');
            }

            // Only external links may open in a new tab; links to our own pages stay in the same tab.
            $isInternal = $href === '' || str_starts_with($href, '/') || str_starts_with($href, '#') || str_starts_with($href, (string) config('app.url'));

            if ($isInternal || $element->getAttribute('target') !== '_blank') {
                $element->removeAttribute('target');
            }

            if ($element->getAttribute('target') === '_blank') {
                $element->setAttribute('rel', 'noopener noreferrer');
            } else {
                $element->removeAttribute('rel');
            }
        }

        if ($tag === 'img') {
            if (! $this->isSafeUrl($element->getAttribute('src'), allowMail: false)) {
                $element->parentNode?->removeChild($element);

                return;
            }

            $element->setAttribute('loading', 'lazy');
        }
    }

    private function isSafeUrl(string $url, bool $allowMail): bool
    {
        // Browsers ignore control characters and whitespace inside a scheme ("java\tscript:"), so strip them before checking.
        $normalized = strtolower(preg_replace('/[\x00-\x20\x7F]+/', '', html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        if ($normalized === '') {
            return false;
        }

        if (! preg_match('/^([a-z][a-z0-9+.\-]*):/', $normalized, $match)) {
            return true; // relative URL such as "/blog/post", "#section" or "//cdn.example.com/a.png"
        }

        $schemes = $allowMail ? ['http', 'https', 'mailto', 'tel'] : ['http', 'https'];

        return in_array($match[1], $schemes, true);
    }

    private function rename(DOMElement $element, string $tag): DOMElement
    {
        $replacement = $element->ownerDocument->createElement($tag);

        while ($element->firstChild) {
            $replacement->appendChild($element->firstChild);
        }

        $element->parentNode->replaceChild($replacement, $element);

        return $replacement;
    }

    private function unwrap(DOMElement $element): void
    {
        $parent = $element->parentNode;

        while ($element->firstChild) {
            $parent->insertBefore($element->firstChild, $element);
        }

        $parent->removeChild($element);
    }
}
