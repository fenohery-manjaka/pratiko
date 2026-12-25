<?php

namespace App\Models;

use App\Models\Concerns\FlushesPageCache;
use Carbon\CarbonImmutable;
use Database\Factories\ToolSuggestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * L'étape suivante proposée après un résultat : un autre outil ou un guide.
 *
 * @property int $id
 * @property int $tool_id
 * @property string|null $mechanism Réservée à un mécanisme raté dans le jeu de défis.
 * @property string $phrase
 * @property int|null $target_tool_id
 * @property int|null $target_post_id
 * @property bool $is_active
 * @property int $position
 * @property int $clicks
 * @property CarbonImmutable|null $created_at
 * @property-read Tool $tool
 * @property-read Tool|null $targetTool
 * @property-read Post|null $targetPost
 */
#[Fillable(['tool_id', 'mechanism', 'phrase', 'target_tool_id', 'target_post_id', 'is_active', 'position'])]
class ToolSuggestion extends Model
{
    /** @use HasFactory<ToolSuggestionFactory> */
    use FlushesPageCache, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'position' => 'integer', 'clicks' => 'integer'];
    }

    /**
     * Active, et dont la cible est publiée.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_active', true)
            ->where(fn (Builder $target) => $target
                ->whereHas('targetTool', fn (Builder $tool) => $tool->published())
                ->orWhereHas('targetPost', fn (Builder $post) => $post->published()))
            ->with(['targetTool', 'targetPost.category'])
            ->orderBy('position')
            ->orderBy('id');
    }

    public function url(): string
    {
        return $this->targetTool !== null
            ? route('tools.show', $this->targetTool)
            : (string) $this->targetPost?->url();
    }

    /**
     * @return BelongsTo<Tool, $this>
     */
    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    /**
     * @return BelongsTo<Tool, $this>
     */
    public function targetTool(): BelongsTo
    {
        return $this->belongsTo(Tool::class, 'target_tool_id');
    }

    /**
     * @return BelongsTo<Post, $this>
     */
    public function targetPost(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'target_post_id');
    }
}
