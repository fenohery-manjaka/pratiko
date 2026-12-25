<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Réserve une route aux membres connectés. Le guard par défaut reste celui du CMS.
 */
class EnsureMember
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('members')->check()) {
            return $next($request);
        }

        abort_if($request->expectsJson(), 401);

        return to_route('members.login');
    }
}
