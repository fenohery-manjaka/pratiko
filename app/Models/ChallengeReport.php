<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Problème signalé par un joueur sur un défi.
 *
 * @property int $id
 * @property int $challenge_id
 * @property string $reason Clé de config('challenges.report_reasons').
 * @property string|null $message
 * @property CarbonImmutable|null $handled_at
 * @property CarbonImmutable|null $created_at
 */
#[Fillable(['reason', 'message'])]
class ChallengeReport extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['handled_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<Challenge, $this>
     */
    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }
}
