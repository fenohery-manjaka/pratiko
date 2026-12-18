<?php

use App\Models\Tool;
use App\Models\ToolFaq;

test('la liste des outils affiche les outils publiés et pas les brouillons', function () {
    Tool::factory()->create(['name' => 'Calculateur publié']);
    Tool::factory()->draft()->create(['name' => 'Calculateur brouillon']);

    $response = $this->get(route('tools.index'));

    $response->assertOk()
        ->assertSee('Calculateur publié')
        ->assertDontSee('Calculateur brouillon');

    expect(substr_count($response->getContent(), '<h1'))->toBe(1);
});

test('la page d\'un outil sort son texte, sa FAQ et ses données structurées dans le HTML', function () {
    $tool = Tool::factory()->create([
        'name' => 'Calcul d\'escalier droit',
        'slug' => 'escalier',
        'component_key' => 'escalier',
        'intro_html' => '<p>Introduction écrite côté serveur.</p>',
        'howto_html' => '<p>Mode d\'emploi écrit côté serveur.</p>',
    ]);
    ToolFaq::factory()->for($tool)->create(['question' => 'Quelle hauteur de marche ?', 'answer_html' => '<p>Entre 16 et 18 cm.</p>']);

    $response = $this->get(route('tools.show', $tool));

    $response->assertOk()
        ->assertSee('<p>Introduction écrite côté serveur.</p>', false)
        ->assertSee('<p>Mode d\'emploi écrit côté serveur.</p>', false)
        ->assertSee('Quelle hauteur de marche ?')
        ->assertSee('"@type":"WebApplication"', false)
        ->assertSee('"@type":"FAQPage"', false)
        ->assertSee('"@type":"BreadcrumbList"', false)
        ->assertSee('id="outil-escalier"', false)
        ->assertSee('data-usage-url="'.route('tools.usage', $tool).'"', false);

    expect(substr_count($response->getContent(), '<h1'))->toBe(1);
});

test('un outil en brouillon ou programmé plus tard renvoie une 404', function (string $state) {
    $tool = Tool::factory()->{$state}()->create();

    $this->get(route('tools.show', $tool))->assertNotFound();
})->with(['draft', 'scheduled']);

test('le sitemap et l\'accueil listent les outils publiés seulement', function () {
    $published = Tool::factory()->create(['name' => 'Outil visible']);
    $draft = Tool::factory()->draft()->create(['name' => 'Outil caché']);

    $this->get(route('sitemap'))
        ->assertSee(route('tools.index'), false)
        ->assertSee(route('tools.show', $published), false)
        ->assertDontSee(route('tools.show', $draft), false);

    $this->get(route('home'))
        ->assertSee('Outil visible')
        ->assertDontSee('Outil caché');
});
