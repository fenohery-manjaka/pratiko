<?php

use App\Models\Challenge;
use App\Models\ChallengeReport;
use Illuminate\Support\Facades\Schema;

test('le catalogue liste les défis publiés, sans leurs réponses', function () {
    $published = Challenge::factory()->published()->create();
    Challenge::factory()->create();

    $response = $this->getJson(route('challenges.index'))->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');

    expect($response->json('defis'))->toHaveCount(1)
        ->and($response->json('defis.0.slug'))->toBe($published->slug)
        ->and($response->json('defis.0'))->not->toHaveKey('etapes')
        ->and($response->json('types'))->toHaveCount(count(config('challenges.types')));
});

test('un défi publié se charge, un brouillon renvoie une 404', function () {
    $this->getJson(route('challenges.show', Challenge::factory()->published()->create()))
        ->assertOk()->assertJsonStructure(['slug', 'titre', 'contexte', 'etapes', 'explication', 'aRetenir']);

    $draft = Challenge::factory()->create();
    $this->getJson(route('challenges.show', $draft))->assertNotFound();
    $this->postJson(route('challenges.answer', $draft), ['reussi' => true])->assertNotFound();
    $this->postJson(route('challenges.report', $draft), ['raison' => 'faux'])->assertNotFound();
});

test('chaque réponse est comptée par jour, sans donnée personnelle', function () {
    $challenge = Challenge::factory()->published()->create();

    $this->postJson(route('challenges.answer', $challenge), ['reussi' => true])->assertNoContent();
    $this->postJson(route('challenges.answer', $challenge), ['reussi' => false])->assertNoContent();
    $this->postJson(route('challenges.answer', $challenge), ['reussi' => false])->assertNoContent();
    $this->postJson(route('challenges.answer', $challenge), ['reussi' => 'peut-être'])->assertUnprocessable();

    $this->assertDatabaseCount('challenge_results', 1);
    $this->assertDatabaseHas('challenge_results', ['challenge_id' => $challenge->id, 'day' => today()->toDateString(), 'passed' => 1, 'failed' => 2]);
    expect(Schema::getColumnListing('challenge_results'))->toEqualCanonicalizing(['id', 'challenge_id', 'day', 'passed', 'failed']);
});

test('un signalement garde la raison et le message, avec des limites', function () {
    $challenge = Challenge::factory()->published()->create();

    $this->postJson(route('challenges.report', $challenge), ['raison' => 'faux', 'message' => 'La ligne 4 est correcte.'])->assertNoContent();
    $this->postJson(route('challenges.report', $challenge), ['raison' => 'inventée'])->assertUnprocessable();
    $this->postJson(route('challenges.report', $challenge), ['raison' => 'autre', 'message' => str_repeat('a', 501)])->assertUnprocessable();

    expect(ChallengeReport::query()->sole())->reason->toBe('faux')->message->toBe('La ligne 4 est correcte.');
});

test('les signalements sont limités par visiteur', function () {
    $challenge = Challenge::factory()->published()->create();

    for ($i = 0; $i < 10; $i++) {
        $this->postJson(route('challenges.report', $challenge), ['raison' => 'faux'])->assertNoContent();
    }

    $this->postJson(route('challenges.report', $challenge), ['raison' => 'faux'])->assertTooManyRequests();
});
