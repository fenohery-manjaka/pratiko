<?php

namespace App\Models;

use App\Models\Concerns\FlushesPageCache;
use Carbon\CarbonImmutable;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Catégorie du blog : /blog/{slug}.
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $intro_html
 * @property int|null $tool_id
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property int $position
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['name', 'slug', 'intro_html', 'tool_id', 'seo_title', 'seo_description', 'position'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use FlushesPageCache, HasFactory;

    /**
     * @return HasMany<Post, $this>
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * @return BelongsTo<Tool, $this>
     */
    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    public function url(): string
    {
        return route('blog.category', $this);
    }
}
