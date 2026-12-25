<?php

use App\Http\Controllers\Site\AuthorController;
use App\Http\Controllers\Site\BlogController;
use App\Http\Controllers\Site\ChallengeController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\FeedController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\NewsletterController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\SeoFilesController;
use App\Http\Controllers\Site\SuggestionClickController;
use App\Http\Controllers\Site\ToolController;
use App\Http\Controllers\Site\ToolUsageController;
use App\Models\Page;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Site public (Blade, mis en cache pour les visiteurs anonymes)
|--------------------------------------------------------------------------
*/

Route::middleware('page.cache')->group(function () {
    Route::get('/', HomeController::class)->name('home');

    Route::get('/a-propos', PageController::class)->defaults('slug', Page::SLUG_ABOUT)->name('pages.about');
    Route::get('/mentions-legales', PageController::class)->defaults('slug', Page::SLUG_LEGAL)->name('pages.legal');
    Route::get('/confidentialite', PageController::class)->defaults('slug', Page::SLUG_PRIVACY)->name('pages.privacy');

    Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');

    Route::get('/outils', [ToolController::class, 'index'])->name('tools.index');
    Route::get('/outils/{tool:slug}', [ToolController::class, 'show'])->name('tools.show');

    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/rss.xml', FeedController::class)->name('blog.feed');
    Route::get('/blog/{category:slug}', [BlogController::class, 'category'])->name('blog.category');
    Route::get('/blog/{category:slug}/{slug}', [BlogController::class, 'show'])->name('blog.show');

    Route::get('/auteur/{user:slug}', [AuthorController::class, 'show'])->name('authors.show');
});

Route::post('/outils/{tool:slug}/calcul', ToolUsageController::class)->middleware('throttle:tool-usage')->name('tools.usage');

// Données du jeu de défis (JSON), lues par son composant Vue.
Route::prefix('jeu/defis')->name('challenges.')->middleware('noindex')->group(function () {
    Route::get('/', [ChallengeController::class, 'index'])->name('index');
    Route::get('/{challenge:slug}', [ChallengeController::class, 'show'])->name('show');
    Route::post('/{challenge:slug}/reponse', [ChallengeController::class, 'answer'])->middleware('throttle:challenge-answers')->name('answer');
    Route::post('/{challenge:slug}/signalement', [ChallengeController::class, 'report'])->middleware('throttle:challenge-reports')->name('report');
});

Route::post('/suggestions/{suggestion}/clic', SuggestionClickController::class)->middleware('throttle:suggestion-clicks')->name('suggestions.click');

Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::get('/contact/merci', [ContactController::class, 'thanks'])->name('contact.thanks');

Route::post('/inscription', [NewsletterController::class, 'store'])->middleware('throttle:newsletter')->name('newsletter.store');
Route::get('/inscription/verifie-ta-boite', [NewsletterController::class, 'pending'])->name('newsletter.pending');
Route::get('/inscription/confirmer/{token}', [NewsletterController::class, 'confirm'])->middleware('throttle:newsletter-links')->name('newsletter.confirm');
Route::get('/inscription/merci', [NewsletterController::class, 'thanks'])->name('newsletter.thanks');
Route::get('/desinscription/{token}', [NewsletterController::class, 'unsubscribe'])->middleware('throttle:newsletter-links')->name('newsletter.unsubscribe');
Route::post('/desinscription/{token}', [NewsletterController::class, 'destroy'])->middleware('throttle:newsletter-links')->name('newsletter.unsubscribe.store');

Route::get('/ads.txt', [SeoFilesController::class, 'adsTxt'])->name('ads-txt');
Route::get('/sitemap.xml', [SeoFilesController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoFilesController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Espace connecté
|--------------------------------------------------------------------------
*/

require __DIR__.'/members.php';

require __DIR__.'/admin.php';

require __DIR__.'/settings.php';
