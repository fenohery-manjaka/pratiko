<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Texte brut tiré d'un HTML déjà nettoyé, pour une description ou une présentation courte.
 */
final class HtmlText
{
    public static function excerpt(?string $html, int $limit = Seo::DESCRIPTION_MAX): string
    {
        $text = Str::squish(html_entity_decode(strip_tags(str_replace('<', ' <', (string) $html)), ENT_QUOTES | ENT_HTML5));

        return Str::limit($text, $limit - 1, '…', preserveWords: true);
    }
}
