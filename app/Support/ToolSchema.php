<?php

namespace App\Support;

use App\Models\Tool;

/**
 * Données structurées d'une page d'outil : WebApplication, et FAQPage s'il y a une FAQ.
 */
final class ToolSchema
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function for(Tool $tool): array
    {
        $url = route('tools.show', $tool);

        $schemas = [[
            '@type' => 'WebApplication',
            'name' => $tool->name,
            'url' => $url,
            'description' => $tool->seo_description ?: $tool->summary,
            'applicationCategory' => 'UtilitiesApplication',
            'operatingSystem' => 'Tous (navigateur web)',
            'inLanguage' => 'fr',
            'isAccessibleForFree' => true,
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'],
            'publisher' => ['@id' => url('/').'#organization'],
        ]];

        if ($tool->faqs->isNotEmpty()) {
            $schemas[] = [
                '@type' => 'FAQPage',
                'mainEntity' => $tool->faqs->map(fn ($faq): array => [
                    '@type' => 'Question',
                    'name' => $faq->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($faq->answer_html))],
                ])->values()->all(),
            ];
        }

        return $schemas;
    }
}
