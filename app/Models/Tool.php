<?php

namespace App\Models;

use App\Models\Concerns\FlushesPageCache;
use Carbon\CarbonImmutable;
use Database\Factories\ToolFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Page d'un outil gratuit : texte en Blade, calculateur en composant Vue.
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $component_key Clé de config('pratiko.tool_components').
 * @property string|null $summary Une phrase pour les listes.
 * @property string|null $intro_html
 * @property string|null $howto_html
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property bool $is_published
 * @property CarbonImmutable|null $published_at
 * @property int $position
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['name', 'slug', 'component_key', 'summary', 'intro_html', 'howto_html', 'seo_title', 'seo_description', 'is_published', 'published_at', 'position'])]
class Tool extends Model
{
    /** @use HasFactory<ToolFactory> */
    use FlushesPageCache, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->is_published && $this->published_at !== null && $this->published_at->lte(now());
    }

    /**
     * Point d'entrée Vite du composant, chargé seulement sur la page de l'outil.
     */
    public function viteEntry(): ?string
    {
        return config("pratiko.tool_components.{$this->component_key}.entry");
    }

    /**
     * Ce que le visiteur veut faire avec l'outil, pour la liste « Je veux… » de l'accueil.
     */
    public function goal(): ?string
    {
        return config("pratiko.tool_components.{$this->component_key}.goal");
    }

    /**
     * Slug de la catégorie (le domaine) où l'accueil range l'outil.
     */
    public function domainSlug(): ?string
    {
        return config("pratiko.tool_components.{$this->component_key}.domain");
    }

    /**
     * Vrai si l'outil affiche lui-même l'étape suivante.
     */
    public function showsOwnSuggestions(): bool
    {
        return (bool) config("pratiko.tool_components.{$this->component_key}.own_suggestions", false);
    }

    /**
     * Guide publié le plus récent qui renvoie vers cet outil.
     *
     * @return HasOne<Post, $this>
     */
    public function latestGuide(): HasOne
    {
        return $this->hasOne(Post::class)->ofMany(
            ['published_at' => 'max', 'id' => 'max'],
            fn ($query) => $query->published(),
        );
    }

    /**
     * @return HasMany<ToolFaq, $this>
     */
    public function faqs(): HasMany
    {
        return $this->hasMany(ToolFaq::class)->orderBy('position')->orderBy('id');
    }

    /**
     * @return HasMany<ToolUsage, $this>
     */
    public function usages(): HasMany
    {
        return $this->hasMany(ToolUsage::class);
    }
}
