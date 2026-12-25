<?php

namespace App\Services;

use App\Models\Member;
use App\Models\MemberToolData;
use App\Models\Tool;
use Illuminate\Database\UniqueConstraintViolationException;

/**
 * Sauvegarde d'un outil dans le compte. Il ne lit jamais ce que l'outil y range.
 */
class MemberToolDataStore
{
    public function find(Member $member, Tool $tool): ?MemberToolData
    {
        return $member->toolData()->where('tool_id', $tool->id)->first();
    }

    /**
     * Écrit si l'appareil part de la dernière version connue, sinon ne change rien.
     *
     * @param  array<string, mixed>  $data
     * @return int|null Nouvelle révision, ou null si un autre appareil a écrit entre-temps.
     */
    public function save(Member $member, Tool $tool, int $knownRevision, array $data, ?string $summary): ?int
    {
        $values = ['data' => $data, 'summary' => $summary, 'last_used_at' => now()];

        if ($knownRevision === 0) {
            try {
                return $member->toolData()->create([...$values, 'tool_id' => $tool->id, 'revision' => 1])->revision;
            } catch (UniqueConstraintViolationException) {
                return null;
            }
        }

        $updated = $member->toolData()
            ->where('tool_id', $tool->id)
            ->where('revision', $knownRevision)
            ->update([...$values, 'data' => json_encode($data, JSON_THROW_ON_ERROR), 'revision' => $knownRevision + 1]);

        return $updated === 1 ? $knownRevision + 1 : null;
    }
}
