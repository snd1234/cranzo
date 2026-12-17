<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlCleaner
{
    private const ALLOWED = [
        'p', 'br', 'h2', 'h3', 'h4', 'ul', 'ol', 'li',
        'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup', 'code', 'pre',
        'blockquote', 'a', 'span', 'figure', 'figcaption',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption', 'colgroup', 'col',
        'hr', 'img', 'mark', 'div',
    ];

    private const STYLE_PROPS = [
        'text-align', 'vertical-align', 'width', 'height', 'min-width',
        'background-color', 'color', 'border', 'border-color', 'border-style', 'border-width',
        'border-collapse', 'padding', 'white-space', 'page-break-after',
    ];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $html = preg_replace('#<(script|style|iframe|object|embed|form|link|meta)\b[^>]*>.*?</\1>#is', '', $html) ?? '';
        $html = preg_replace('#<(script|style|iframe|object|embed|form|link|meta)\b[^>]*/?>#is', '', $html) ?? '';
        $html = strip_tags($html, '<'.implode('><', self::ALLOWED).'>');

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><div id="cranzo-html">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('cranzo-html');
        if (! $root) {
            return trim(strip_tags($html));
        }

        self::sanitize($root);
        self::dropBlank($root);
        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return trim($output);
    }

    private static function sanitize(DOMNode $node): void
    {
        if (! $node->hasChildNodes()) {
            return;
        }

        for ($index = $node->childNodes->length - 1; $index >= 0; $index--) {
            $child = $node->childNodes->item($index);
            if (! $child instanceof DOMElement) {
                continue;
            }
            if (! in_array(strtolower($child->nodeName), self::ALLOWED, true)) {
                $node->removeChild($child);

                continue;
            }
            self::attributes($child);
            self::sanitize($child);
        }
    }

    private static function attributes(DOMElement $element): void
    {
        $allowed = match (strtolower($element->nodeName)) {
            'a' => ['href', 'target', 'rel'],
            'img' => ['src', 'alt', 'width', 'height', 'style', 'class'],
            'th', 'td' => ['colspan', 'rowspan', 'style', 'class'],
            'col' => ['span', 'style'],
            'ol' => ['start', 'reversed', 'style', 'class'],
            default => ['style', 'class'],
        };

        $remove = [];
        foreach ($element->attributes as $attribute) {
            $name = strtolower($attribute->name);
            $value = trim($attribute->value);
            if (str_starts_with($name, 'on') || ! in_array($name, $allowed, true)) {
                $remove[] = $attribute->name;

                continue;
            }
            if ($name === 'href' && ! self::safeHref($value)) {
                $remove[] = $attribute->name;
            }
            if ($name === 'src' && ! self::safeSrc($value)) {
                $remove[] = $attribute->name;
            }
            if ($name === 'style') {
                $style = self::safeStyle($value);
                if ($style === '') {
                    $remove[] = $attribute->name;
                } else {
                    $element->setAttribute('style', $style);
                }
            }
            if ($name === 'class' && ! preg_match('/^[A-Za-z0-9 _-]+$/', $value)) {
                $remove[] = $attribute->name;
            }
            if ($name === 'target' && $value !== '_blank') {
                $remove[] = $attribute->name;
            }
            if ($name === 'reversed' && ! in_array(strtolower($value), ['', 'reversed'], true)) {
                $remove[] = $attribute->name;
            }
            if (in_array($name, ['colspan', 'rowspan', 'span', 'start', 'width', 'height'], true) && ! preg_match('/^[0-9]{1,4}$/', $value)) {
                $remove[] = $attribute->name;
            }
        }

        foreach ($remove as $name) {
            $element->removeAttribute($name);
        }

        if (strtolower($element->nodeName) === 'a' && $element->getAttribute('target') === '_blank') {
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function dropBlank(DOMNode $node): void
    {
        if (! $node->hasChildNodes()) {
            return;
        }

        for ($index = $node->childNodes->length - 1; $index >= 0; $index--) {
            $child = $node->childNodes->item($index);
            if (! $child instanceof DOMElement) {
                continue;
            }
            self::dropBlank($child);
            if (self::isBlankBlock($child)) {
                $node->removeChild($child);
            }
        }
    }

    private static function isBlankBlock(DOMElement $element): bool
    {
        if (! in_array(strtolower($element->nodeName), ['p', 'div'], true)) {
            return false;
        }
        if ($element->getElementsByTagName('img')->length || $element->getElementsByTagName('table')->length) {
            return false;
        }

        $text = str_replace("\u{00A0}", ' ', html_entity_decode($element->textContent, ENT_QUOTES, 'UTF-8'));

        return trim($text) === '';
    }

    private static function safeHref(string $value): bool
    {
        return (bool) preg_match('#^(https?:|mailto:|tel:|/[^/]|\#)#i', $value)
            && ! preg_match('/^\s*javascript:/i', $value);
    }

    private static function safeSrc(string $value): bool
    {
        return (bool) preg_match('#^(https?:|data:image/(?:png|jpe?g|gif|webp);base64,)#i', $value);
    }

    private static function safeStyle(string $style): string
    {
        $kept = [];
        foreach (explode(';', $style) as $part) {
            if (! str_contains($part, ':')) {
                continue;
            }
            [$property, $value] = array_map('trim', explode(':', $part, 2));
            $property = strtolower($property);
            if (! in_array($property, self::STYLE_PROPS, true) || preg_match('/url\s*\(|expression|javascript/i', $value)) {
                continue;
            }
            $kept[] = $property.': '.$value;
        }

        return implode('; ', $kept);
    }
}
