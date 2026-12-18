<?php

use App\Models\User;
use App\Services\PageCache;
use Illuminate\Foundation\Vite;
use Illuminate\Support\HtmlString;

test('une page publique est servie depuis le cache au deuxième passage', function () {
    $this->get(route('home'))->assertOk()->assertHeader('X-Page-Cache', 'miss');

    $this->get(route('home'))->assertOk()->assertHeader('X-Page-Cache', 'hit');
});

test('un visiteur connecté ne reçoit jamais la page en cache', function () {
    $this->get(route('home'))->assertHeader('X-Page-Cache', 'miss');

    $this->actingAs(User::factory()->create())
        ->get(route('home'))
        ->assertOk()
        ->assertHeaderMissing('X-Page-Cache');
});

test('chaque visiteur reçoit son propre jeton de formulaire même depuis le cache', function () {
    $first = $this->get(route('contact.create'));
    $firstToken = session()->token();
    $this->flushSession();

    $second = $this->get(route('contact.create'));
    $secondToken = session()->token();

    $second->assertHeader('X-Page-Cache', 'hit');
    expect($firstToken)->not->toBe($secondToken)
        ->and($first->getContent())->toContain($firstToken)
        ->and($second->getContent())->toContain($secondToken)
        ->and($second->getContent())->not->toContain($firstToken);
});

test('vider le cache rend la page fraîche', function () {
    $this->get(route('home'));
    $this->get(route('home'))->assertHeader('X-Page-Cache', 'hit');

    app(PageCache::class)->flush();

    $this->get(route('home'))->assertHeader('X-Page-Cache', 'miss');
});

test('une adresse avec des paramètres inconnus n\'est pas mise en cache', function () {
    $this->get(route('home').'?utm_source=test')->assertOk()->assertHeaderMissing('X-Page-Cache');
});

test('un nouveau build des assets rend les pages en cache périmées', function () {
    $fakeVite = fn (string $hash) => new class($hash) extends Vite
    {
        public function __construct(private string $hash) {}

        public function manifestHash($buildDirectory = null): ?string
        {
            return $this->hash;
        }

        public function __invoke($entrypoints, $buildDirectory = null): HtmlString
        {
            return new HtmlString('');
        }
    };

    $this->app->instance(Vite::class, $fakeVite('build-1'));
    $this->get(route('home'))->assertHeader('X-Page-Cache', 'miss');
    $this->get(route('home'))->assertHeader('X-Page-Cache', 'hit');

    $this->app->instance(Vite::class, $fakeVite('build-2'));
    $this->get(route('home'))->assertHeader('X-Page-Cache', 'miss');
});

test('une page demandée avec un faux domaine n\'est jamais servie aux autres visiteurs', function () {
    $this->get('http://faux-domaine.test/')->assertOk();

    $this->get(config('app.url').'/')->assertOk()->assertDontSee('faux-domaine.test', false);
});

test('un numéro de page fantaisiste ne crée pas une nouvelle entrée de cache', function () {
    $this->get('/blog?page=1')->assertOk()->assertHeader('X-Page-Cache', 'miss');

    $this->get('/blog?page=1abc')->assertHeader('X-Page-Cache', 'hit');
});
