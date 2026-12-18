<?php

namespace App\Models;

use App\Enums\PostIdeaStatus;
use Database\Factories\PostIdeaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $question
 * @property string|null $keyword
 * @property int|null $tool_id
 * @property PostIdeaStatus $status
 * @property int|null $post_id
 */
#[Fillable(['question', 'keyword', 'tool_id', 'status', 'post_id'])]
class PostIdea extends Model
{
    /** @use HasFactory<PostIdeaFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => PostIdeaStatus::class];
    }

    /**
     * @return BelongsTo<Tool, $this>
     */
    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    /**
     * @return BelongsTo<Post, $this>
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
