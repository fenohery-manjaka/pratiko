<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tool;
use App\Models\User;
use App\Services\PostPageRenderer;
use App\Services\SiteSettings;

test('le blog liste les articles publiés par 12, sans les brouillons, avec un canonical par page', function () {
    Post::factory()->count(13)->create();
    Post::factory()->draft()->create(['title' => 'Article en brouillon']);
    Post::factory()->scheduled()->create(['title' => 'Article programmé']);

    $first = $this->get(route('blog.index'));
    $first->assertOk()->assertDontSee('Article en brouillon')->assertDontSee('Article programmé');
    expect(substr_count($first->getContent(), 'data-post-card'))->toBe(12);

    $this->get(route('blog.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.route('blog.index', ['page' => 2]).'">', false);
});

test('un article sort son contenu, ses données Article, l\'encadré outil et 3 articles proches', function () {
    $tool = Tool::factory()->create(['name' => 'Calcul d\'escalier droit']);
    $category = Category::factory()->create(['name' => 'Escaliers']);
    $paragraphs = str_repeat('<p>Un paragraphe du guide.</p>', 9);
    $post = Post::factory()->for($category)->create(['tool_id' => $tool->id, 'body_html' => $paragraphs, 'title' => 'Hauteur de marche idéale']);
    Post::factory()->for($category)->count(4)->create();
    Post::factory()->create(['title' => 'Article d\'une autre catégorie']);

    $response = $this->get($post->path());

    $response->assertOk()
        ->assertSee('Hauteur de marche idéale')
        ->assertSee('"@type":"Article"', false)
        ->assertSee('"@type":"BreadcrumbList"', false)
        ->assertSee(route('tools.show', $tool), false)
        ->assertDontSee('Article d\'une autre catégorie');

    $html = $response->getContent();
    expect(substr_count($html, '<h1'))->toBe(1)
        ->and(substr_count($html, 'data-tool-callout'))->toBe(2)
        ->and(substr_count($html, 'data-related-post'))->toBe(3);
});

test('un article en brouillon renvoie 404, sa prévisualisation reste réservée et hors index', function () {
    $post = Post::factory()->draft()->create();

    $this->get($post->path())->assertNotFound();
    $this->get(route('admin.posts.preview', $post))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.posts.preview', $post))
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex', false);
});

test('la catégorie et l\'auteur listent leurs articles publiés', function () {
    $author = User::factory()->create(['name' => 'Fenohery', 'slug' => 'fenohery']);
    $category = Category::factory()->create(['name' => 'Escaliers', 'intro_html' => '<p>Tout sur les escaliers.</p>']);
    Post::factory()->for($category)->for($author, 'author')->create(['title' => 'Article escalier']);

    $this->get(route('blog.category', $category))
        ->assertOk()
        ->assertSee('<p>Tout sur les escaliers.</p>', false)
        ->assertSee('Article escalier')
        ->assertSee('"@type":"CollectionPage"', false);

    $this->get(route('authors.show', $author))
        ->assertOk()
        ->assertSee('Fenohery')
        ->assertSee('Article escalier');
});

test('le flux RSS, le sitemap et la page d\'outil reprennent les articles publiés', function () {
    $tool = Tool::factory()->create();
    $post = Post::factory()->create(['title' => 'Article publié', 'tool_id' => $tool->id]);
    $draft = Post::factory()->draft()->create(['title' => 'Article caché', 'tool_id' => $tool->id]);

    $this->get(route('blog.feed'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
        ->assertSee('Article publié')
        ->assertDontSee('Article caché');

    $this->get(route('sitemap'))
        ->assertSee($post->url(), false)
        ->assertSee($post->category->url(), false)
        ->assertDontSee($draft->url(), false);

    $this->get(route('tools.show', $tool))
        ->assertSee('Article publié')
        ->assertDontSee('Article caché');
});

test('un article sans résumé a quand même une description tirée de son texte', function () {
    $post = Post::factory()->create(['excerpt' => null, 'seo_description' => null, 'body_html' => '<p>La giron idéal mesure environ 28 cm.</p>']);

    $this->get($post->path())->assertSee('<meta name="description" content="La giron idéal mesure environ 28 cm.">', false);
});

test('l\'aperçu d\'un brouillon ne charge ni publicité ni mesure d\'audience', function () {
    app(SiteSettings::class)->save([
        'adsense_client' => 'ca-pub-1234567890123456',
        'adsense_slots' => ['post_intro' => '111111'],
        'umami_script_url' => 'https://stats.example.com/script.js',
        'umami_website_id' => 'abc',
    ]);
    $post = Post::factory()->draft()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.posts.preview', $post))
        ->assertOk()
        ->assertDontSee('adsbygoogle', false)
        ->assertDontSee('data-website-id', false);
});

test('la coupure de l\'article ne tombe jamais au milieu d\'une liste imbriquée', function () {
    $html = '<p>Un</p><ul><li>a<ul><li>b</li></ul></li><li>c</li></ul><p>Deux</p><p>Trois</p><p>Quatre</p><p>Cinq</p>';

    [$first, $second] = PostPageRenderer::splitAfterFirstThird($html);

    expect($first.$second)->toBe($html)
        ->and(substr_count($first, '<ul>'))->toBe(substr_count($first, '</ul>'));
});
