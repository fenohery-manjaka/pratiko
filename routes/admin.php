<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ChallengeController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PostIdeaController;
use App\Http\Controllers\Admin\RedirectController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\SuggestionController;
use App\Http\Controllers\Admin\ToolController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Administration (CMS) : /admin, connecté, hors index Google
|--------------------------------------------------------------------------
|
| Tout compte du CMS : tableau de bord, articles (selon PostPolicy), idées,
| médiathèque. Administrateur seulement (Gate « admin ») : le reste.
|
*/

Route::middleware(['auth', 'verified', 'admin.2fa', 'noindex'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('articles/{post}/apercu', [PostController::class, 'preview'])->name('posts.preview');
        Route::resource('articles', PostController::class)->except('show')
            ->parameters(['articles' => 'post'])->names('posts');

        Route::resource('idees', PostIdeaController::class)->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['idees' => 'idea'])->names('ideas');

        Route::resource('medias', MediaController::class)->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['medias' => 'media'])->names('media');

        Route::middleware('can:admin')->group(function () {
            Route::resource('categories', CategoryController::class)->except('show');

            Route::resource('outils', ToolController::class)->except('show')
                ->parameters(['outils' => 'tool'])->names('tools');

            Route::post('defis/import', [ChallengeController::class, 'import'])->name('challenges.import');
            Route::post('defis/publication', [ChallengeController::class, 'publish'])->name('challenges.publish');
            Route::patch('defis/signalements/{report}', [ChallengeController::class, 'handleReport'])->name('challenges.reports.update');
            Route::get('defis/{challenge}/apercu', [ChallengeController::class, 'preview'])->name('challenges.preview');
            Route::resource('defis', ChallengeController::class)->except('show')
                ->parameters(['defis' => 'challenge'])->names('challenges');

            Route::resource('suggestions', SuggestionController::class)->only(['index', 'store', 'update', 'destroy']);

            Route::resource('pages', PageController::class)->only(['index', 'edit', 'update']);

            Route::resource('comptes', UserController::class)->except('show')
                ->parameters(['comptes' => 'user'])->names('users');

            Route::resource('redirections', RedirectController::class)->only(['index', 'store', 'update', 'destroy'])
                ->parameters(['redirections' => 'redirect'])->names('redirects');

            Route::get('abonnes', [SubscriberController::class, 'index'])->name('subscribers.index');
            Route::get('abonnes/export', [SubscriberController::class, 'export'])->name('subscribers.export');
            Route::delete('abonnes/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');
            Route::resource('messages', ContactMessageController::class)->only(['index', 'update', 'destroy'])
                ->parameters(['messages' => 'message']);

            Route::get('reglages', [SettingsController::class, 'edit'])->name('settings.edit');
            Route::put('reglages', [SettingsController::class, 'update'])->name('settings.update');
        });
    });
