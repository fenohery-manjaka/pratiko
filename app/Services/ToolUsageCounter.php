<?php

namespace App\Services;

use App\Models\Tool;
use Illuminate\Support\Facades\DB;

/**
 * Compteur de calculs par outil et par jour (une ligne par jour, ajout atomique).
 */
class ToolUsageCounter
{
    public function record(Tool $tool): void
    {
        DB::table('tool_usages')->upsert(
            [['tool_id' => $tool->id, 'day' => today()->toDateString(), 'count' => 1]],
            ['tool_id', 'day'],
            ['count' => DB::raw('count + 1')],
        );
    }
}
