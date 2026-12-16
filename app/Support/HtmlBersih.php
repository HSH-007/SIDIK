<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Sanitizer HTML sederhana berbasis allowlist untuk konten editor (deskripsi, materi teks).
 * Membuang tag/atribut berbahaya (script, on*, javascript:), hanya <a href> http/https/mailto yang dipertahankan.
 */
class HtmlBersih
{
    private const TAG_BOLEH = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ul', 'ol', 'li', 'a', 'h2', 'h3', 'h4', 'blockquote', 'table', 'thead', 'tbody', 'tr', 'th', 'td'];
    private const TAG_BUANG_TOTAL = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'svg', 'math', 'img', 'video', 'audio'];

    public static function bersihkan(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><div>' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $dom->getElementsByTagName('div')->item(0);
        if (! $root) {
            return e($html);
        }

        self::telusuri($root);

        $out = '';
        foreach ($root->childNodes as $anak) {
            $out .= $dom->saveHTML($anak);
        }

        return trim($out);
    }

    private static function telusuri(DOMNode $induk): void
    {
        foreach (iterator_to_array($induk->childNodes) as $node) {
            if (! $node instanceof DOMElement) {
                if ($node->nodeType !== XML_TEXT_NODE) {
                    $induk->removeChild($node); // komentar, PI, dsb.
                }
                continue;
            }

            $tag = strtolower($node->nodeName);

            if (in_array($tag, self::TAG_BUANG_TOTAL, true)) {
                $induk->removeChild($node);
                continue;
            }

            self::telusuri($node);

            if (! in_array($tag, self::TAG_BOLEH, true)) {
                // buka bungkus: pertahankan isi teks, buang tag
                while ($node->firstChild) {
                    $induk->insertBefore($node->firstChild, $node);
                }
                $induk->removeChild($node);
                continue;
            }

            $href = $tag === 'a' ? trim((string) $node->getAttribute('href')) : '';
            foreach (iterator_to_array($node->attributes) as $attr) {
                $node->removeAttribute($attr->nodeName);
            }

            if ($tag === 'a') {
                if (preg_match('#^(https?://|mailto:)#i', $href)) {
                    $node->setAttribute('href', $href);
                    $node->setAttribute('target', '_blank');
                    $node->setAttribute('rel', 'noopener noreferrer');
                }
            }
        }
    }
}
