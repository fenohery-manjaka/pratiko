<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreChallengeAnswerRequest;
use App\Http\Requests\Site\StoreChallengeReportRequest;
use App\Models\Challenge;
use App\Services\ChallengeCatalog;
use App\Services\ChallengeResultCounter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * Données du jeu de défis, lues par resources/js/tools/defis.
 */
class ChallengeController extends Controller
{
    public function index(ChallengeCatalog $catalog): JsonResponse
    {
        return response()->json($catalog->toArray());
    }

    public function show(Challenge $challenge): JsonResponse
    {
        abort_unless($challenge->is_published, 404);

        return response()->json($challenge->toGame());
    }

    public function answer(StoreChallengeAnswerRequest $request, Challenge $challenge, ChallengeResultCounter $counter): Response
    {
        abort_unless($challenge->is_published, 404);

        $counter->record($challenge, $request->boolean('reussi'));

        return response()->noContent();
    }

    public function report(StoreChallengeReportRequest $request, Challenge $challenge): Response
    {
        abort_unless($challenge->is_published, 404);

        $challenge->reports()->create([
            'reason' => $request->validated('raison'),
            'message' => $request->validated('message'),
        ]);

        return response()->noContent();
    }
}
