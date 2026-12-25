<?php

use App\Http\Middleware\CachePublicPage;
use App\Http\Middleware\EnsureAdminHasTwoFactor;
use App\Http\Middleware\EnsureMember;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\NoIndex;
use App\Services\RedirectManager;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        // Hors local et tests : seul le domaine d'APP_URL (et ses sous-domaines) est accepté.
        $middleware->trustHosts();

        $middleware->alias([
            'page.cache' => CachePublicPage::class,
            'admin.2fa' => EnsureAdminHasTwoFactor::class,
            'noindex' => NoIndex::class,
            'member' => EnsureMember::class,
        ]);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Une adresse publiée ne finit jamais en 404 : on suit les redirections du CMS.
        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
            if (! in_array($request->getMethod(), ['GET', 'HEAD'], true) || $request->is('admin', 'admin/*')) {
                return null;
            }

            $target = app(RedirectManager::class)->resolve($request->getPathInfo());

            if ($target === null) {
                return null;
            }

            $query = $request->getQueryString();

            return redirect($query ? $target.'?'.$query : $target, 301);
        });
    })->create();
