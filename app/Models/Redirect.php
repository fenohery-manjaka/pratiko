<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Redirection 301 d'une ancienne URL vers la nouvelle.
 *
 * @property int $id
 * @property string $from_path Chemin commençant par « / », sans domaine ni paramètres.
 * @property string $to_path
 * @property int $hits
 * @property CarbonImmutable|null $last_hit_at
 */
#[Fillable(['from_path', 'to_path'])]
class Redirect extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['last_hit_at' => 'datetime', 'hits' => 'integer'];
    }

    /**
     * Normalise un chemin : « / » au début, pas de « / » final, pas de domaine ni de paramètres.
     */
    public static function normalizePath(string $path): string
    {
        $path = (string) (parse_url(trim($path), PHP_URL_PATH) ?? '/');

        return '/'.trim($path, '/');
    }
}
