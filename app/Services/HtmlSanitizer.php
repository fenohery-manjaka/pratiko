<?php

namespace App\Services;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer as SymfonySanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Nettoie le HTML saisi dans le CMS avant enregistrement (liste blanche).
 * Seul ce HTML nettoyé est affiché sans échappement sur le site.
 */
class HtmlSanitizer
{
    private SymfonySanitizer $sanitizer;

    public function __construct()
    {
        $config = (new HtmlSanitizerConfig)
            ->allowLinkSchemes(['https', 'http', 'mailto', 'tel'])
            ->allowRelativeLinks()
            ->allowMediaSchemes(['https', 'http'])
            ->allowRelativeMedias()
            ->withMaxInputLength(1_000_000);

        foreach (['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'sup', 'sub', 'ul', 'ol', 'li', 'blockquote', 'figure', 'figcaption', 'table', 'thead', 'tbody', 'tr', 'code', 'pre', 'hr'] as $element) {
            $config = $config->allowElement($element);
        }

        $config = $config
            ->allowElement('h2', ['id'])
            ->allowElement('h3', ['id'])
            ->allowElement('h4', ['id'])
            ->allowElement('a', ['href', 'title', 'rel', 'target'])
            ->allowElement('img', ['src', 'alt', 'width', 'height', 'loading'])
            ->allowElement('th', ['colspan', 'rowspan', 'scope'])
            ->allowElement('td', ['colspan', 'rowspan']);

        $this->sanitizer = new SymfonySanitizer($config);
    }

    public function clean(?string $html): string
    {
        return trim($this->sanitizer->sanitize((string) $html));
    }

    /**
     * Temps de lecture en minutes (200 mots par minute, 1 minute au moins).
     */
    public static function readingTime(string $html): int
    {
        $words = str_word_count(strip_tags($html), 0, 'àâäçéèêëîïôöùûüÿœæÀÂÄÇÉÈÊËÎÏÔÖÙÛÜŸŒÆ\'’-');

        return max(1, (int) ceil($words / 200));
    }
}
