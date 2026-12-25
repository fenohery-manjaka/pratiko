<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\ChallengeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Un défi du jeu. Sa fiche (`source`) fait foi ; ChallengeEditor en tire le reste.
 *
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property string $type Clé de config('challenges.types').
 * @property string $technology
 * @property string|null $technology_version
 * @property string $mechanism
 * @property string $level Clé de config('challenges.levels').
 * @property string $source
 * @property array<string, mixed> $payload
 * @property string|null $imported_hash Empreinte de la fiche au dernier import.
 * @property bool $is_published
 * @property CarbonImmutable|null $published_at
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['title', 'type', 'technology', 'technology_version', 'mechanism', 'level', 'source', 'payload'])]
class Challenge extends Model
{
    /** @use HasFactory<ChallengeFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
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
        $query->where('is_published', true);
    }

    public function publish(): void
    {
        $this->forceFill(['is_published' => true, 'published_at' => $this->published_at ?? now()])->save();
    }

    public function unpublish(): void
    {
        $this->forceFill(['is_published' => false])->save();
    }

    public static function hashOf(string $source): string
    {
        return hash('sha256', $source);
    }

    /**
     * Vrai si la fiche n'a pas changé à la main depuis son dernier import.
     */
    public function isUntouchedSinceImport(): bool
    {
        return $this->imported_hash !== null && hash_equals($this->imported_hash, self::hashOf($this->source));
    }

    /**
     * Ce qui suffit pour choisir un défi, sans son contenu ni ses réponses.
     *
     * @return array{slug: string, titre: string, type: string, techno: string, version: string|null, mecanisme: string, niveau: string}
     */
    public function toCatalogEntry(): array
    {
        return [
            'slug' => $this->slug,
            'titre' => $this->title,
            'type' => $this->type,
            'techno' => $this->technology,
            'version' => $this->technology_version,
            'mecanisme' => $this->mechanism,
            'niveau' => $this->level,
        ];
    }

    /**
     * Le défi complet, prêt à jouer.
     *
     * @return array<string, mixed>
     */
    public function toGame(): array
    {
        return [...$this->toCatalogEntry(), ...$this->payload];
    }

    /**
     * @return HasMany<ChallengeResult, $this>
     */
    public function results(): HasMany
    {
        return $this->hasMany(ChallengeResult::class);
    }

    /**
     * @return HasMany<ChallengeReport, $this>
     */
    public function reports(): HasMany
    {
        return $this->hasMany(ChallengeReport::class);
    }
}
