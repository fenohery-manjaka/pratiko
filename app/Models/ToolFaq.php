<?php

namespace App\Models;

use App\Models\Concerns\FlushesPageCache;
use Database\Factories\ToolFaqFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $tool_id
 * @property string $question
 * @property string $answer_html
 * @property int $position
 */
#[Fillable(['question', 'answer_html', 'position'])]
class ToolFaq extends Model
{
    /** @use HasFactory<ToolFaqFactory> */
    use FlushesPageCache, HasFactory;

    /**
     * @return BelongsTo<Tool, $this>
     */
    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }
}
