<?php

namespace App\Services;

use App\Models\Redirect;

/**
 * Redirections 301 : enregistrement au changement d'URL et résolution des 404.
 */
class RedirectManager
{
    /**
     * Fait pointer l'ancienne URL vers la nouvelle, sans chaîne de redirections.
     * À appeler dans la transaction qui change l'URL.
     */
    public function record(string $oldPath, string $newPath): void
    {
        $from = Redirect::normalizePath($oldPath);
        $to = Redirect::normalizePath($newPath);

        if ($from === $to) {
            return;
        }

        // La nouvelle URL est vivante : elle ne doit plus rediriger ailleurs.
        Redirect::query()->where('from_path', $to)->delete();

        // Les anciennes redirections vers l'ancienne URL pointent directement sur la nouvelle.
        Redirect::query()->where('to_path', $from)->update(['to_path' => $to]);

        Redirect::query()->updateOrCreate(['from_path' => $from], ['to_path' => $to]);
    }

    /**
     * Cible de redirection d'un chemin inconnu, en comptant le passage ; null si aucune.
     */
    public function resolve(string $path): ?string
    {
        $redirect = Redirect::query()->where('from_path', Redirect::normalizePath($path))->first();

        if ($redirect === null) {
            return null;
        }

        $redirect->newQuery()->whereKey($redirect->id)->update([
            'hits' => $redirect->hits + 1,
            'last_hit_at' => now(),
        ]);

        return $redirect->to_path;
    }
}
