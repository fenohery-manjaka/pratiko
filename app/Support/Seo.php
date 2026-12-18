<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Balises SEO d'une page publique, lues par le layout public.
 */
final readonly class Seo
{
    public const int TITLE_MAX = 60;

    public const int DESCRIPTION_MAX = 155;

    /**
     * @param  list<array{name: string, url: string}>  $breadcrumbs
     * @param  list<array<string, mixed>>  $schemas  Données structurées propres à la page.
     * @param  bool  $analytics  Faux sur les pages dont l'adresse contient un secret ou qui ne sont pas publiques.
     */
    public function __construct(
        public string $title,
        public string $description,
        public ?string $canonical = null,
        public ?string $image = null,
        public string $type = 'website',
        public bool $noindex = false,
        public array $breadcrumbs = [],
        public array $schemas = [],
        public ?int $imageWidth = null,
        public ?int $imageHeight = null,
        public bool $analytics = true,
    ) {}

    public function fullTitle(string $siteName): string
    {
        if ($this->title === $siteName) {
            return Str::limit($siteName, self::TITLE_MAX, '');
        }

        $suffix = ' · '.$siteName;

        if (mb_strlen($this->title.$suffix) <= self::TITLE_MAX) {
            return $this->title.$suffix;
        }

        return Str::limit($this->title, self::TITLE_MAX - 1, '…');
    }

    public function metaDescription(): string
    {
        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($this->description)) ?? ''), self::DESCRIPTION_MAX - 1, '…');
    }

    public function canonicalUrl(): string
    {
        return $this->canonical ?? url()->current();
    }
}
