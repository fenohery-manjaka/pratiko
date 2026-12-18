<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use App\Services\ToolUsageCounter;
use Illuminate\Http\Response;

class ToolUsageController extends Controller
{
    /**
     * Compte un calcul lancé, sans rien enregistrer sur le visiteur.
     */
    public function __invoke(Tool $tool, ToolUsageCounter $counter): Response
    {
        abort_unless($tool->isPublished(), 404);

        $counter->record($tool);

        return response()->noContent();
    }
}
