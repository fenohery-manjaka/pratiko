<?php

namespace App\Services;

use App\Models\Challenge;
use Illuminate\Support\Facades\DB;

/**
 * Réussites et échecs par défi et par jour (une ligne par jour, ajout atomique).
 */
class ChallengeResultCounter
{
    public function record(Challenge $challenge, bool $passed): void
    {
        $column = $passed ? 'passed' : 'failed';

        DB::table('challenge_results')->upsert(
            [['challenge_id' => $challenge->id, 'day' => today()->toDateString(), 'passed' => (int) $passed, 'failed' => (int) ! $passed]],
            ['challenge_id', 'day'],
            [$column => DB::raw("{$column} + 1")],
        );
    }
}
