<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\MemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Visiteur inscrit (guard « members »). Il se connecte par un lien reçu par e-mail.
 *
 * @property int $id
 * @property string $email
 * @property string|null $login_token_hash
 * @property CarbonImmutable|null $login_token_expires_at
 * @property CarbonImmutable|null $confirmed_at
 * @property CarbonImmutable|null $last_seen_at
 * @property list<int>|null $dismissed_suggestions
 * @property string|null $remember_token
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['email'])]
#[Hidden(['login_token_hash', 'remember_token'])]
class Member extends Authenticatable
{
    /** @use HasFactory<MemberFactory> */
    use HasFactory, MassPrunable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'login_token_expires_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'dismissed_suggestions' => 'array',
        ];
    }

    /**
     * Pas de mot de passe : le cookie « rester connecté » repose sur son seul jeton secret.
     */
    public function getAuthPassword(): string
    {
        return '';
    }

    /**
     * Une écriture par jour au plus, pour savoir quels comptes sont oubliés.
     */
    public function markSeen(): void
    {
        if ($this->last_seen_at === null || ! $this->last_seen_at->isToday()) {
            $this->forceFill(['last_seen_at' => now()])->save();
        }
    }

    /**
     * @return HasMany<MemberToolData, $this>
     */
    public function toolData(): HasMany
    {
        return $this->hasMany(MemberToolData::class);
    }

    /**
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        return static::query()
            ->where(fn (Builder $query) => $query->whereNull('confirmed_at')
                ->where('created_at', '<', now()->subDays(config('members.unconfirmed_retention_days')))
                // Un lien vient d'être demandé : on laisse le temps de cliquer.
                ->where(fn (Builder $query) => $query->whereNull('login_token_expires_at')->orWhere('login_token_expires_at', '<', now())))
            ->orWhere('last_seen_at', '<', now()->subDays(config('members.inactive_retention_days')));
    }
}
