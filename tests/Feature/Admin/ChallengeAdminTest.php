<?php

use App\Models\Challenge;
use App\Models\ChallengeReport;
use App\Models\User;
use Illuminate\Http\UploadedFile;

function ficheAdmin(): string
{
    return (string) file_get_contents(base_path('tests/Fixtures/defis/01-trois-gestes.md'));
}

beforeEach(fn () => $this->actingAs(User::factory()->admin()->create()));

test('l\'administrateur crée un défi depuis sa fiche, puis le corrige', function () {
    $this->post(route('admin.challenges.store'), ['source' => ficheAdmin()])->assertSessionHasNoErrors();
    $challenge = Challenge::query()->sole();

    $this->put(route('admin.challenges.update', $challenge), ['source' => str_replace('Les trois gestes', 'Nouveau titre', ficheAdmin())])->assertSessionHasNoErrors();

    expect($challenge->fresh())->title->toBe('Nouveau titre')->slug->toBe('les-trois-gestes');
});

test('une fiche fausse revient avec la raison, sans rien enregistrer', function () {
    $this->post(route('admin.challenges.store'), ['source' => str_replace('geste', 'x', str_replace('## Étape : lignes', '## Étape : danser', ficheAdmin()))])
        ->assertSessionHasErrors('source');

    expect(Challenge::query()->count())->toBe(0);
});

test('l\'administrateur importe plusieurs fichiers .md', function () {
    $this->post(route('admin.challenges.import'), ['sheets' => [
        UploadedFile::fake()->createWithContent('01-un.md', ficheAdmin()),
        UploadedFile::fake()->createWithContent('02-deux.md', ficheAdmin()),
    ]])->assertSessionHasNoErrors();

    expect(Challenge::query()->pluck('slug')->all())->toEqualCanonicalizing(['un', 'deux'])
        ->and(Challenge::query()->where('is_published', true)->count())->toBe(0);

    $this->post(route('admin.challenges.import'), ['sheets' => [UploadedFile::fake()->create('image.png', 10, 'image/png')]])->assertSessionHasErrors('sheets.0');
});

test('l\'administrateur publie et dépublie plusieurs défis d\'un coup', function () {
    $ids = Challenge::factory()->count(3)->create()->pluck('id');

    $this->post(route('admin.challenges.publish'), ['ids' => $ids->take(2)->all(), 'publish' => true]);
    expect(Challenge::query()->published()->count())->toBe(2);

    $this->post(route('admin.challenges.publish'), ['ids' => [$ids->first()], 'publish' => false]);
    expect(Challenge::query()->published()->count())->toBe(1);
});

test('la liste montre le taux de réussite et les signalements à traiter', function () {
    $challenge = Challenge::factory()->published()->create();
    $challenge->results()->forceCreate(['challenge_id' => $challenge->id, 'day' => today(), 'passed' => 1, 'failed' => 3]);
    $report = $challenge->reports()->create(['reason' => 'faux', 'message' => 'Ligne 4']);

    $this->get(route('admin.challenges.index'))->assertInertia(fn ($page) => $page
        ->component('admin/challenges/Index')
        ->where('challenges.data.0.successRate', 25)
        ->where('challenges.data.0.played', 4)
        ->where('challenges.data.0.openReports', 1));

    $this->patch(route('admin.challenges.reports.update', $report))->assertRedirect();
    expect(ChallengeReport::query()->sole()->handled_at)->not->toBeNull();
});

test('l\'aperçu fait jouer un brouillon, hors index', function () {
    $this->get(route('admin.challenges.preview', Challenge::factory()->create()))
        ->assertOk()->assertSee('id="outil-defis"', false)->assertSee('data-apercu', false)->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

test('un défi publié ne se supprime pas d\'un clic, un brouillon oui', function () {
    [$published, $draft] = [Challenge::factory()->published()->create(), Challenge::factory()->create()];

    $this->delete(route('admin.challenges.destroy', $published));
    $this->delete(route('admin.challenges.destroy', $draft));

    expect(Challenge::query()->pluck('id')->all())->toBe([$published->id]);
});

test('le rédacteur n\'a pas accès aux défis', function () {
    $challenge = Challenge::factory()->create();
    $this->actingAs(User::factory()->create());

    $this->get(route('admin.challenges.index'))->assertForbidden();
    $this->get(route('admin.challenges.preview', $challenge))->assertForbidden();
    $this->post(route('admin.challenges.store'), ['source' => ficheAdmin()])->assertForbidden();
    $this->post(route('admin.challenges.import'))->assertForbidden();
});
