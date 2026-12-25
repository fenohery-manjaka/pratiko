<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;

/**
 * Réussites et échecs d'un défi, un jour donné.
 *
 * @property int $id
 * @property int $challenge_id
 * @property CarbonImmutable $day
 * @property int $passed
 * @property int $failed
 */
class ChallengeResult extends Model
{
    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['day' => 'date', 'passed' => 'integer', 'failed' => 'integer'];
    }
}
