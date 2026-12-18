<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;

/**
 * Compte administrateur de développement, créé seulement en local.
 * Connexion : admin@pratiko.test / password, puis code de double
 * authentification (secret en base, à lire avec tinker si besoin).
 */
class LocalAdminSeeder extends Seeder
{
    public function run(TwoFactorAuthenticationProvider $twoFactor): void
    {
        if (! app()->isLocal()) {
            return;
        }

        $user = User::query()->firstOrNew(['email' => 'admin@pratiko.test']);

        if ($user->exists) {
            return;
        }

        $user->forceFill([
            'name' => 'Admin local',
            'slug' => 'admin-local',
            'role' => Role::Admin,
            'password' => 'password',
            'email_verified_at' => now(),
            'two_factor_secret' => encrypt($twoFactor->generateSecretKey()),
            'two_factor_recovery_codes' => encrypt(json_encode(['local-recovery-code'])),
            'two_factor_confirmed_at' => now(),
        ])->save();
    }
}
