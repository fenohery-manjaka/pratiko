<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ToolSuggestion;
use Illuminate\Http\Response;

class SuggestionClickController extends Controller
{
    /**
     * Compte un clic, sans rien enregistrer sur le visiteur.
     */
    public function __invoke(ToolSuggestion $suggestion): Response
    {
        // Sans événement de modèle : un clic ne doit pas vider le cache des pages.
        ToolSuggestion::query()->whereKey($suggestion->id)->toBase()->increment('clicks');

        return response()->noContent();
    }
}
