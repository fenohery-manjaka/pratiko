<?php

use App\Models\Category;
use App\Models\Challenge;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tool;
use App\Models\User;

test('un visiteur non connecté est renvoyé vers la connexion', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('un administrateur sans double authentification est renvoyé vers la page sécurité', function () {
    $admin = User::factory()->admin()->create(['two_factor_secret' => null, 'two_factor_confirmed_at' => null]);

    $this->actingAs($admin)->get(route('admin.dashboard'))->assertRedirect(route('security.edit'));
});

test('un administrateur avec double authentification ouvre le tableau de bord, hors index Google', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

test('un rédacteur ouvre les articles mais pas les réglages ni les comptes', function () {
    $editor = User::factory()->create();

    $this->actingAs($editor)->get(route('admin.posts.index'))->assertOk();
    $this->actingAs($editor)->get(route('admin.settings.edit'))->assertForbidden();
    $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
    $this->actingAs($editor)->get(route('admin.redirects.index'))->assertForbidden();
});

test('l\'inscription publique est fermée', function () {
    $this->get('/register')->assertNotFound();
    $this->post('/register', ['name' => 'X', 'email' => 'x@example.com', 'password' => 'password', 'password_confirmation' => 'password'])->assertNotFound();
});

test('l\'administrateur ouvre chaque écran du CMS', function (string $routeName, ?string $model) {
    $admin = User::factory()->admin()->create();
    $parameter = match ($model) {
        'post' => Post::factory()->create(),
        'category' => Category::factory()->create(),
        'tool' => Tool::factory()->create(),
        'challenge' => Challenge::factory()->create(),
        'page' => Page::factory()->create(),
        'user' => $admin,
        default => null,
    };

    $this->actingAs($admin)->get(route($routeName, $parameter))->assertOk();
})->with([
    ['admin.posts.index', null], ['admin.posts.create', null], ['admin.posts.edit', 'post'], ['admin.posts.preview', 'post'],
    ['admin.ideas.index', null], ['admin.media.index', null],
    ['admin.categories.index', null], ['admin.categories.create', null], ['admin.categories.edit', 'category'],
    ['admin.tools.index', null], ['admin.tools.create', null], ['admin.tools.edit', 'tool'],
    ['admin.pages.index', null], ['admin.pages.edit', 'page'],
    ['admin.users.index', null], ['admin.users.create', null], ['admin.users.edit', 'user'],
    ['admin.challenges.index', null], ['admin.challenges.create', null], ['admin.challenges.edit', 'challenge'], ['admin.suggestions.index', null],
    ['admin.redirects.index', null], ['admin.subscribers.index', null], ['admin.messages.index', null], ['admin.settings.edit', null],
]);
