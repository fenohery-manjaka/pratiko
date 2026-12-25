<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\ToolDataRequest;
use App\Models\Member;
use App\Models\MemberToolData;
use App\Models\Tool;
use App\Services\MemberToolDataStore;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Sauvegarde d'un outil dans le compte, la même pour tous les outils.
 */
class ToolDataController extends Controller
{
    public function show(Tool $tool, MemberToolDataStore $store): JsonResponse
    {
        abort_unless($tool->isPublished(), 404);

        $member = Auth::guard('members')->user();

        return $member instanceof Member
            ? response()->json(['connecte' => true, ...$this->state($member, $store->find($member, $tool))])
            : response()->json(['connecte' => false]);
    }

    public function update(ToolDataRequest $request, Tool $tool, #[CurrentUser('members')] Member $member, MemberToolDataStore $store): JsonResponse
    {
        abort_unless($tool->isPublished(), 404);

        $member->markSeen();
        $revision = $store->save($member, $tool, $request->integer('revision'), $request->validated('donnees'), $request->validated('resume'));

        return $revision === null
            ? response()->json($this->state($member, $store->find($member, $tool)), 409)
            : response()->json(['revision' => $revision]);
    }

    /**
     * « compte » permet au navigateur de savoir à qui est sa copie locale, sans révéler l'identifiant.
     *
     * @return array{compte: string, revision: int, donnees: array<string, mixed>|null}
     */
    private function state(Member $member, ?MemberToolData $row): array
    {
        return [
            'compte' => substr(hash_hmac('sha256', 'member-'.$member->id, (string) config('app.key')), 0, 16),
            'revision' => $row->revision ?? 0,
            'donnees' => $row?->data,
        ];
    }
}
