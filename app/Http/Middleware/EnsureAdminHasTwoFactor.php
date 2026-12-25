<?php

namespace App\Http\Middleware;

use App\Support\Toast;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Un administrateur doit activer la double authentification avant d'ouvrir le CMS.
 */
class EnsureAdminHasTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('web');

        if ($user !== null && $user->isAdmin() && ! $user->hasTwoFactorEnabled()) {
            Toast::warning('Active la double authentification pour ouvrir l\'administration.');

            return redirect()->route('security.edit');
        }

        return $next($request);
    }
}
