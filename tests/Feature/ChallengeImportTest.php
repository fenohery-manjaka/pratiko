<?php

use App\Models\Challenge;
use App\Services\ChallengeEditor;
use App\Services\ChallengeImporter;
use App\Support\Challenges\InvalidChallengeSheet;

function ficheTroisGestes(array $remplacements = []): string
{
    return strtr(str_replace("\r\n", "\n", (string) file_get_contents(base_path('tests/Fixtures/defis/01-trois-gestes.md'))), $remplacements);
}

test('une fiche importée arrive en brouillon, avec tous ses gestes', function () {
    $this->artisan('pratiko:import-challenges', ['path' => 'tests/Fixtures/defis'])->assertSuccessful();

    $challenge = Challenge::query()->sole();
    [$choisir, $lignes, $ordonner] = $challenge->payload['etapes'];

    expect($challenge)
        ->slug->toBe('trois-gestes')
        ->title->toBe('Les trois gestes')
        ->type->toBe('valider-ou-refuser')
        ->technology->toBe('Laravel')
        ->level->toBe('debutant')
        ->is_published->toBeFalse()
        ->and(array_column($choisir['choix'], 'juste'))->toBe([false, true])
        ->and($choisir['blocs'][1]['fichier'])->toBe('app/Http/Controllers/FactureController.php')
        ->and($choisir['blocs'][1]['lignes'])->toHaveCount(5)
        ->and($lignes['attendu'])->toBe([['bloc' => 1, 'de' => 4, 'a' => 4], ['bloc' => 1, 'de' => 1, 'a' => 2]])
        // Sans code à elle, l'étape « lignes » reprend le code de l'étape d'avant.
        ->and($lignes['blocs'][1]['lignes'])->toBe($choisir['blocs'][1]['lignes'])
        ->and($ordonner['elements'])->toHaveCount(3);
});

test('le HTML écrit dans une fiche est neutralisé', function () {
    $challenge = app(ChallengeEditor::class)->create(ficheTroisGestes());

    expect($challenge->payload['contexte'][0]['html'])->toContain('<code>user_id</code>')->not->toContain('<script');
});

test('un nouveau type de défi se déclare sans toucher au moteur', function () {
    config(['challenges.types.type-fictif' => ['label' => 'Type fictif', 'reflex' => 'comprendre', 'hint' => 'Fais ceci.', 'shuffle' => false]]);

    $challenge = app(ChallengeEditor::class)->create(ficheTroisGestes(['type: valider-ou-refuser' => 'type: type-fictif', 'techno: Laravel' => 'techno: Cobol']));
    $challenge->publish();

    $this->getJson(route('challenges.index'))
        ->assertOk()
        ->assertJsonPath('defis.0.type', 'type-fictif')
        ->assertJsonPath('defis.0.techno', 'Cobol')
        ->assertJsonFragment(['cle' => 'type-fictif', 'nom' => 'Type fictif', 'reflexe' => 'comprendre', 'consigne' => 'Fais ceci.']);
});

test('une fiche mal écrite est refusée avec la raison', function (array $remplacements, string $raison) {
    expect(fn () => app(ChallengeEditor::class)->create(ficheTroisGestes($remplacements)))
        ->toThrow(InvalidChallengeSheet::class, $raison);

    expect(Challenge::query()->count())->toBe(0);
})->with([
    'type inconnu' => [['type: valider-ou-refuser' => 'type: magie'], 'magie'],
    'geste inconnu' => [['## Étape : ordonner' => '## Étape : danser'], 'danser'],
    'aucun bon choix' => [['### [x] Je refuse' => '### [ ] Je refuse'], 'bon choix'],
    'ligne hors du code' => [['Attendu : 1:4, 1:1-2' => 'Attendu : 1:99'], '99'],
    'lignes à l\'envers' => [['Attendu : 1:4, 1:1-2' => 'Attendu : 1:4-2'], '4-2'],
    'section manquante' => [['## À retenir' => '## Autre chose'], 'À retenir'],
    'titre manquant' => [['titre: Les trois gestes' => ''], 'titre'],
]);

test('une section inconnue est refusée au lieu d\'être oubliée', function () {
    $fiche = file_get_contents(base_path('documentation/defis/09-facture-du-voisin.md'));

    app(ChallengeEditor::class)->create(str_replace('## Preuve', '## Preuves', $fiche));
})->throws(InvalidChallengeSheet::class, 'Preuves');

test('relancer l\'import met à jour une fiche intacte mais garde une fiche modifiée à la main', function () {
    $importer = app(ChallengeImporter::class);
    $importer->import(['01-trois-gestes.md' => ficheTroisGestes()]);

    $report = $importer->import(['01-trois-gestes.md' => ficheTroisGestes(['Les trois gestes' => 'Titre du fichier'])]);
    expect($report->updated)->toBe(['trois-gestes'])
        ->and(Challenge::query()->sole()->title)->toBe('Titre du fichier');

    app(ChallengeEditor::class)->update(Challenge::query()->sole(), ficheTroisGestes(['Les trois gestes' => 'Titre à la main']));

    $report = $importer->import(['01-trois-gestes.md' => ficheTroisGestes(['Les trois gestes' => 'Encore autre chose'])]);
    expect($report->kept)->toBe(['trois-gestes'])
        ->and(Challenge::query()->sole()->title)->toBe('Titre à la main');
});

test('une fiche fausse n\'empêche pas d\'importer les autres', function () {
    $report = app(ChallengeImporter::class)->import([
        '01-cassee.md' => 'rien de bon',
        '02-bonne.md' => ficheTroisGestes(),
    ]);

    expect($report->created)->toBe(['bonne'])->and($report->errors)->toHaveKey('01-cassee.md');
});

test('les fiches livrées avec le projet s\'importent toutes, quatre au moins par type', function () {
    $this->artisan('pratiko:import-challenges')->assertSuccessful();

    $parType = Challenge::query()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');

    expect($parType->keys()->sort()->values()->all())->toBe(collect(config('challenges.types'))->keys()->sort()->values()->all())
        ->and($parType->min())->toBeGreaterThanOrEqual(4)
        ->and(Challenge::query()->where('is_published', true)->exists())->toBeFalse();
});
