<?php

use App\Models\Post;
use App\Models\Redirect;
use App\Models\User;
use App\Services\RedirectManager;

test('un article publié ne peut pas être supprimé, un brouillon oui', function () {
    $admin = User::factory()->admin()->create();
    $published = Post::factory()->create();
    $draft = Post::factory()->draft()->create();

    $this->actingAs($admin)->delete(route('admin.posts.destroy', $published))->assertRedirect();
    $this->actingAs($admin)->delete(route('admin.posts.destroy', $draft))->assertRedirect(route('admin.posts.index'));

    expect(Post::query()->find($published->id))->not->toBeNull()
        ->and(Post::query()->find($draft->id))->toBeNull();
});

test('changer l\'adresse d\'un auteur redirige l\'ancienne page auteur en 301', function () {
    $admin = User::factory()->admin()->create();
    $author = User::factory()->create(['slug' => 'jean-d']);
    Post::factory()->for($author, 'author')->create();

    $this->actingAs($admin)->put(route('admin.users.update', $author), [
        'name' => $author->name,
        'slug' => 'jean-dupont',
        'email' => $author->email,
        'role' => 'editor',
        'bio' => '',
        'links' => [],
    ])->assertSessionHasNoErrors();

    expect(Redirect::query()->where('from_path', '/auteur/jean-d')->value('to_path'))->toBe('/auteur/jean-dupont');
});

test('une requête HEAD sur une ancienne adresse suit la redirection 301', function () {
    app(RedirectManager::class)->record('/ancienne-adresse', '/contact');

    $this->call('HEAD', '/ancienne-adresse')->assertStatus(301)->assertRedirect('/contact');
});
