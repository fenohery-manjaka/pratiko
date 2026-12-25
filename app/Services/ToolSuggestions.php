<?php

namespace App\Services;

use App\Models\Member;
use App\Models\Tool;
use App\Models\ToolSuggestion;

/**
 * Choisit l'étape suivante à proposer, avec les règles réglées dans l'administration.
 */
class ToolSuggestions
{
    /**
     * @return list<array{id: int, phrase: string, url: string, clicUrl: string, masquerUrl: string, mecanisme: string|null}>
     */
    public function forTool(Tool $tool): array
    {
        return array_values(ToolSuggestion::query()->visible()->where('tool_id', $tool->id)->get()
            ->map(fn (ToolSuggestion $suggestion): array => [
                'id' => $suggestion->id,
                'phrase' => $suggestion->phrase,
                'url' => $suggestion->url(),
                'clicUrl' => route('suggestions.click', $suggestion),
                'masquerUrl' => route('members.suggestions.hide', $suggestion),
                'mecanisme' => $suggestion->mechanism,
            ])->all());
    }

    /**
     * Une seule suggestion, liée au dernier outil utilisé, jamais une masquée ni un outil déjà connu.
     *
     * @param  list<int>  $usedToolIds  Du plus récent au plus ancien.
     */
    public function forMember(Member $member, array $usedToolIds): ?ToolSuggestion
    {
        return ToolSuggestion::query()->visible()
            ->whereIn('tool_id', $usedToolIds)
            ->whereNull('mechanism')
            ->whereNotIn('id', $member->dismissed_suggestions ?? [])
            ->where(fn ($query) => $query->whereNull('target_tool_id')->orWhereNotIn('target_tool_id', $usedToolIds))
            ->get()
            ->sortBy(fn (ToolSuggestion $suggestion): int => (int) array_search($suggestion->tool_id, $usedToolIds, true))
            ->first();
    }

    public function dismiss(Member $member, ToolSuggestion $suggestion): void
    {
        $dismissed = array_values(array_unique([...$member->dismissed_suggestions ?? [], $suggestion->id]));

        $member->forceFill(['dismissed_suggestions' => $dismissed])->save();
    }
}
