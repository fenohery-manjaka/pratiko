<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;

test('la commande crée un administrateur et lui envoie le lien pour choisir son mot de passe', function () {
    Notification::fake();

    $this->artisan('pratiko:create-admin', ['email' => 'fenohery@example.com', '--name' => 'Fenohery'])
        ->assertSuccessful();

    $user = User::query()->where('email', 'fenohery@example.com')->sole();

    expect($user->role)->toBe(Role::Admin)
        ->and($user->slug)->toBe('fenohery')
        ->and($user->email_verified_at)->not->toBeNull();

    Notification::assertSentTo($user, ResetPassword::class);
});

test('la commande refuse une adresse déjà utilisée', function () {
    User::factory()->create(['email' => 'pris@example.com']);

    $this->artisan('pratiko:create-admin', ['email' => 'pris@example.com', '--name' => 'X'])->assertFailed();
});
