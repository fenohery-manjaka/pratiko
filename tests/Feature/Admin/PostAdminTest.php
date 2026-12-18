<?php

use App\Enums\PostStatus;
use App\Models\Category;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\User;

function postPayload(Category $category, array $overrides = []): array
{
    return array_merge([
        'type' => 'article',
        'title' => 'Quelle hauteur de marche choisir',
        'slug' => 'hauteur-de-marche',
        'excerpt' => 'La bonne hauteur de marche en deux minutes.',
        'body_html' => '<p>Texte.</p>',
        'category_id' => $category->id,
        'tool_id' => null,
        'cover_media_id' => null,
        'status' => 'draft',
        'seo_title' => null,
        'seo_description' => null,
        'canonical_url' => null,
        'noindex' => false,
    ], $overrides);
}

test('l\'HTML d\'un article est nettoyé à l\'enregistrement', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    $this->actingAs($admin)->post(route('admin.posts.store'), postPayload($category, [
        'body_html' => '<p onclick="alert(1)">Bonjour <a href="javascript:alert(1)">lien</a></p><script>alert(1)</script><h2>Partie</h2>',
    ]))->assertRedirect();

    $post = Post::query()->sole();

    expect($post->body_html)->not->toContain('<script')
        ->and($post->body_html)->not->toContain('onclick')
        ->and($post->body_html)->not->toContain('javascript:')
        ->and($post->body_html)->toContain('<h2>Partie</h2>')
        ->and($post->author_id)->toBe($admin->id);
});

test('un rédacteur ne peut pas publier : son article reste en brouillon', function () {
    $editor = User::factory()->create();
    $category = Category::factory()->create();

    $this->actingAs($editor)->post(route('admin.posts.store'), postPayload($category, ['status' => 'published']))->assertRedirect();

    expect(Post::query()->sole()->status)->toBe(PostStatus::Draft);
});

test('un rédacteur ne modifie pas l\'article d\'un autre', function () {
    $editor = User::factory()->create();
    $post = Post::factory()->draft()->create();

    $this->actingAs($editor)->get(route('admin.posts.edit', $post))->assertForbidden();
    $this->actingAs($editor)->put(route('admin.posts.update', $post), postPayload($post->category))->assertForbidden();
});

test('changer l\'adresse d\'un article publié crée une redirection 301', function () {
    $admin = User::factory()->admin()->create();
    $post = Post::factory()->create(['slug' => 'ancienne-adresse']);
    $oldPath = $post->path();

    $this->actingAs($admin)->put(route('admin.posts.update', $post), postPayload($post->category, [
        'slug' => 'nouvelle-adresse',
        'status' => 'published',
    ]))->assertRedirect();

    $post->refresh();

    expect(Redirect::query()->where('from_path', $oldPath)->value('to_path'))->toBe($post->path());

    auth()->logout();
    $this->get($oldPath)->assertRedirect($post->path())->assertStatus(301);
    expect(Redirect::query()->where('from_path', $oldPath)->value('hits'))->toBe(1);
});

test('publier un article vide le cache des pages', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    $this->get(route('home'))->assertHeader('X-Page-Cache', 'miss');
    $this->get(route('home'))->assertHeader('X-Page-Cache', 'hit');

    $this->actingAs($admin)->post(route('admin.posts.store'), postPayload($category, ['status' => 'published']));
    auth()->logout();
    $this->flushSession();

    $this->get(route('home'))->assertHeader('X-Page-Cache', 'miss')->assertSee('Quelle hauteur de marche choisir');
});
