<?php

use App\Http\Controllers\Member\SessionController;
use App\Http\Controllers\Member\SpaceController;
use App\Http\Controllers\Member\ToolDataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Espace des visiteurs inscrits : /compte (guard « members », hors index)
|--------------------------------------------------------------------------
*/

Route::prefix('compte')->name('members.')->middleware('noindex')->group(function () {
    Route::get('connexion', [SessionController::class, 'create'])->name('login');
    Route::post('connexion', [SessionController::class, 'store'])->middleware('throttle:member-login')->name('login.store');
    Route::get('verifie-ta-boite', [SessionController::class, 'pending'])->name('pending');
    Route::get('entrer/{token}', [SessionController::class, 'confirm'])->middleware('throttle:member-links')->name('enter');
    Route::post('entrer/{token}', [SessionController::class, 'enter'])->middleware('throttle:member-links')->name('enter.store');

    // Lue par chaque page d'outil : répond aussi « non connecté ».
    Route::get('donnees/{tool:slug}', [ToolDataController::class, 'show'])->name('data.show');

    Route::middleware('member')->group(function () {
        Route::get('/', [SpaceController::class, 'show'])->name('space');
        Route::delete('/', [SpaceController::class, 'destroy'])->name('destroy');
        Route::get('export', [SpaceController::class, 'export'])->name('export');
        Route::post('deconnexion', [SessionController::class, 'destroy'])->name('logout');
        Route::post('suggestions/{suggestion}/masquer', [SpaceController::class, 'hideSuggestion'])->name('suggestions.hide');
        Route::put('donnees/{tool:slug}', [ToolDataController::class, 'update'])->middleware('throttle:member-data')->name('data.update');
    });
});
