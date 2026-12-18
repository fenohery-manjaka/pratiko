<?php

use App\Models\Page;

test('la page d\'accueil sort un HTML complet avec ses balises SEO', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $html = $response->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<html lang="fr">')
        ->and($html)->toContain('<link rel="canonical" href="'.url('/').'">')
        ->and($html)->toContain('<meta name="description"')
        ->and($html)->toContain('<meta property="og:title"')
        ->and($html)->toContain('"@type":"Organization"')
        ->and($html)->toContain('"@type":"WebSite"')
        ->and($html)->not->toContain('resources/js/app.ts');
});

test('chaque page fixe affiche son contenu avec un seul titre h1', function (string $routeName, string $slug) {
    Page::factory()->create([
        'slug' => $slug,
        'title' => 'Titre de la page fixe',
        'body_html' => '<p>Contenu de la page fixe.</p>',
    ]);

    $response = $this->get(route($routeName));

    $response->assertOk()
        ->assertSee('Titre de la page fixe')
        ->assertSee('<p>Contenu de la page fixe.</p>', false)
        ->assertSee('"@type":"BreadcrumbList"', false);

    expect(substr_count($response->getContent(), '<h1'))->toBe(1);
})->with([
    'à propos' => ['pages.about', 'a-propos'],
    'mentions légales' => ['pages.legal', 'mentions-legales'],
    'confidentialité' => ['pages.privacy', 'confidentialite'],
]);

test('une page fixe absente de la base répond 404', function () {
    $this->get(route('pages.about'))->assertNotFound();
});

test('une adresse inconnue affiche la page 404 non indexée avec des liens utiles', function () {
    $response = $this->get('/cette-page-n-existe-pas');

    $response->assertNotFound()
        ->assertSee('<meta name="robots" content="noindex', false)
        ->assertSee(route('home'), false);
});

test('le sitemap liste les pages publiques', function () {
    Page::factory()->create(['slug' => 'a-propos']);

    $response = $this->get(route('sitemap'));

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<loc>'.route('home').'</loc>', false)
        ->assertSee('<loc>'.route('pages.about').'</loc>', false)
        ->assertSee('<loc>'.route('contact.create').'</loc>', false)
        ->assertDontSee('/admin', false);
});

test('robots.txt bloque l\'admin et indique le sitemap', function () {
    $response = $this->get('/robots.txt');

    $response->assertOk()
        ->assertSee('Disallow: /admin', false)
        ->assertSee('Sitemap: '.route('sitemap'), false);
});
