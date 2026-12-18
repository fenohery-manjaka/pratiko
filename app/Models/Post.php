<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Enums\PostType;
use App\Models\Concerns\FlushesPageCache;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Article du blog : /blog/{categorie}/{slug}.
 *
 * @property int $id
 * @property PostType $type
 * @property string $title
 * @property string $slug
 * @property string|null $excerpt
 * @property string $body_html HTML déjà nettoyé (HtmlSanitizer) à l'enregistrement.
 * @property int $category_id
 * @property int|null $tool_id
 * @property int|null $cover_media_id
 * @property int $author_id
 * @property PostStatus $status
 * @property CarbonImmutable|null $published_at
 * @property CarbonImmutable|null $updated_content_at
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property string|null $canonical_url
 * @property bool $noindex
 * @property int $reading_time Minutes.
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Category $category
 * @property-read Tool|null $tool
 * @property-read Media|null $cover
 * @property-read User $author
 */
#[Fillable(['type', 'title', 'slug', 'excerpt', 'body_html', 'category_id', 'tool_id', 'cover_media_id', 'author_id', 'status', 'published_at', 'updated_content_at', 'seo_title', 'seo_description', 'canonical_url', 'noindex', 'reading_time'])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use FlushesPageCache, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => PostType::class,
            'status' => PostStatus::class,
            'published_at' => 'datetime',
            'updated_content_at' => 'datetime',
            'noindex' => 'boolean',
            'reading_time' => 'integer',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', PostStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->status === PostStatus::Published && $this->published_at !== null && $this->published_at->lte(now());
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<Tool, $this>
     */
    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Chemin public, sans domaine ; sert aussi aux redirections.
     */
    public function path(): string
    {
        return '/blog/'.$this->category->slug.'/'.$this->slug;
    }

    public function url(): string
    {
        return url($this->path());
    }

    /**
     * Date affichée « mis à jour le » : dernière modification du contenu, sinon publication.
     */
    public function contentDate(): ?CarbonInterface
    {
        return $this->updated_content_at ?? $this->published_at;
    }
}
