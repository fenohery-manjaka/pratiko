<?php

namespace App\Models;

use App\Models\Concerns\FlushesPageCache;
use Carbon\CarbonImmutable;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Page fixe du site (À propos, Mentions légales, Confidentialité).
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $body_html
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['title', 'slug', 'body_html', 'seo_title', 'seo_description'])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use FlushesPageCache, HasFactory;

    public const string SLUG_ABOUT = 'a-propos';

    public const string SLUG_LEGAL = 'mentions-legales';

    public const string SLUG_PRIVACY = 'confidentialite';
}
