<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

#[Signature('pratiko:create-admin {email : Adresse e-mail de connexion} {--name= : Nom affiché}')]
#[Description('Crée un compte administrateur et lui envoie le lien pour choisir son mot de passe')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $email = Str::lower((string) $this->argument('email'));
        $name = (string) ($this->option('name') ?: Str::before($email, '@'));

        $validator = Validator::make(['email' => $email, 'name' => $name], [
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'name' => ['required', 'string', 'max:120'],
        ]);

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first());

            return self::FAILURE;
        }

        $slug = Str::slug($name);

        if (User::query()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $user = new User;
        $user->forceFill([
            'name' => $name,
            'slug' => $slug,
            'email' => $email,
            'role' => Role::Admin,
            'password' => Str::password(40),
            'email_verified_at' => now(),
        ])->save();

        Password::sendResetLink(['email' => $email]);

        $this->components->info("Administrateur créé : {$email}. Un e-mail contient le lien pour choisir le mot de passe ; la double authentification sera demandée à la première ouverture de /admin.");

        return self::SUCCESS;
    }
}
