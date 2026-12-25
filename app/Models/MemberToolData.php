<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Sauvegarde d'un outil pour un membre. Son contenu n'a de sens que pour l'outil.
 *
 * @property int $id
 * @property int $member_id
 * @property int $tool_id
 * @property int $revision Augmente à chaque écriture ; repère un appareil en retard.
 * @property array<string, mixed> $data
 * @property string|null $summary Phrase affichée dans « Mon espace ».
 * @property CarbonImmutable $last_used_at
 * @property-read Tool $tool
 */
#[Fillable(['tool_id', 'revision', 'data', 'summary', 'last_used_at'])]
class MemberToolData extends Model
{
    protected $table = 'member_tool_data';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['data' => 'array', 'revision' => 'integer', 'last_used_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<Tool, $this>
     */
    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }
}
