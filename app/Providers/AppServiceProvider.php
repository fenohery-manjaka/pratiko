<?php

namespace App\Providers;

use App\Models\User;
use App\Services\SiteSettings;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SiteSettings::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureRateLimiting();
        $this->configureAuthorization();
    }

    /**
     * Sections du CMS réservées à l'administrateur (réglages, comptes, outils…).
     */
    protected function configureAuthorization(): void
    {
        Gate::define('admin', fn (User $user): bool => $user->isAdmin());
    }

    /**
     * Limites d'envoi des formulaires et compteurs publics.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('contact', fn (Request $request): Limit => Limit::perHour(5)->by($request->ip()));
        RateLimiter::for('newsletter', fn (Request $request): Limit => Limit::perHour(5)->by($request->ip()));
        RateLimiter::for('newsletter-links', fn (Request $request): Limit => Limit::perMinute(20)->by($request->ip()));
        RateLimiter::for('tool-usage', fn (Request $request): Limit => Limit::perHour(30)->by($request->ip()));
        RateLimiter::for('challenge-answers', fn (Request $request): Limit => Limit::perHour(300)->by($request->ip()));
        RateLimiter::for('challenge-reports', fn (Request $request): Limit => Limit::perHour(10)->by($request->ip()));
        RateLimiter::for('suggestion-clicks', fn (Request $request): Limit => Limit::perHour(60)->by($request->ip()));
        RateLimiter::for('member-login', fn (Request $request): array => [
            Limit::perHour(10)->by($request->ip()),
            // Une même boîte n'est pas inondée, même depuis plusieurs adresses.
            Limit::perHour(5)->by('email:'.mb_strtolower(trim($request->string('email')->toString()))),
        ]);
        RateLimiter::for('member-links', fn (Request $request): Limit => Limit::perMinute(20)->by($request->ip()));
        RateLimiter::for('member-data', fn (Request $request): Limit => Limit::perMinute(60)->by('member:'.Auth::guard('members')->id()));
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
