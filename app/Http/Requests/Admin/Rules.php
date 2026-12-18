<?php

namespace App\Http\Requests\Admin;

/**
 * Règles partagées par les formulaires du CMS.
 */
final class Rules
{
    public const string SLUG = 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    /**
     * @return array<string, list<string>>
     */
    public static function seo(): array
    {
        return [
            'seo_title' => ['nullable', 'string', 'max:60'],
            'seo_description' => ['nullable', 'string', 'max:155'],
        ];
    }
}
