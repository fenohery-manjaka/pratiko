import { describe, expect, it } from 'vite-plus/test';
import {
    composerSerie,
    defiDuJour,
    enregistrer,
    fusionner,
    lireProgression,
    mecanismesARevoir,
    niveaux,
    progressionVide,
    resumer,
    type Progression,
} from './progression';
import type { Catalogue, Entree } from './types';

const defi = (
    slug: string,
    type = 'reperer-1',
    mecanisme = 'Droits',
): Entree => ({
    slug,
    titre: slug,
    type,
    techno: 'PHP',
    version: null,
    mecanisme,
    niveau: 'debutant',
});
const type = (cle: string, reflexe: string) => ({
    cle,
    nom: cle,
    reflexe,
    consigne: '',
    melanger: false,
});
const catalogue = (defis: Entree[]): Catalogue => ({
    types: [
        type('reperer-1', 'reperer'),
        type('reperer-2', 'reperer'),
        type('corriger-1', 'corriger'),
    ],
    reflexes: [
        { cle: 'reperer', nom: 'Repérer' },
        { cle: 'corriger', nom: 'Corriger' },
    ],
    niveaux: [],
    raisons: [],
    revisions: [1, 3, 7, 21],
    serie: 3,
    defis,
});
const jour = (n: number) => new Date(2027, 0, n, 12);
const delais = [1, 3, 7, 21];
const hasard = () => 0.5;
const publies = [defi('a'), defi('b'), defi('c', 'reperer-1', 'Cache')];
const aRevoir = (p: Progression, date: Date) =>
    mecanismesARevoir(p, date, publies);

describe('révisions', () => {
    it('un mécanisme raté revient après 1, 3, 7 puis 21 jours, et finit acquis', () => {
        let p = enregistrer(
            progressionVide(),
            defi('a'),
            false,
            jour(1),
            delais,
        );
        expect(aRevoir(p, jour(1))).toEqual([]);

        for (const n of [2, 5, 12, 33]) {
            expect(aRevoir(p, jour(n - 1))).toEqual([]);
            expect(aRevoir(p, jour(n))).toEqual(['Droits']);
            p = enregistrer(p, defi('b'), true, jour(n), delais);
        }

        expect(aRevoir(p, jour(400))).toEqual([]);
    });

    it('le rater encore le ramène au lendemain', () => {
        let p = enregistrer(
            progressionVide(),
            defi('a'),
            false,
            jour(1),
            delais,
        );
        p = enregistrer(p, defi('a'), true, jour(2), delais);
        p = enregistrer(p, defi('a'), false, jour(5), delais);
        expect(aRevoir(p, jour(6))).toEqual(['Droits']);
    });

    it('réussir en avance ne saute pas un délai', () => {
        let p = enregistrer(
            progressionVide(),
            defi('a'),
            false,
            jour(1),
            delais,
        );
        p = enregistrer(p, defi('b'), true, jour(1), delais);
        expect(aRevoir(p, jour(2))).toEqual(['Droits']);
    });
});

describe('mécanisme sans défi publié', () => {
    it('n’est plus annoncé « à revoir »', () => {
        const p = enregistrer(
            progressionVide(),
            defi('z', 'reperer-1', 'Retiré'),
            false,
            jour(1),
            delais,
        );
        expect(aRevoir(p, jour(2))).toEqual([]);
        expect(resumer(p, jour(2), publies)).toBe('1 défi joué');
        expect(resumer(p, jour(2), [defi('y', 'reperer-1', 'Retiré')])).toBe(
            '1 défi joué, 1 mécanisme à revoir',
        );
    });
});

describe('série', () => {
    it('ramène un mécanisme à revoir avec un autre défi', () => {
        const c = catalogue([
            defi('a'),
            defi('b'),
            defi('c', 'corriger-1', 'Cache'),
        ]);
        const p = enregistrer(
            progressionVide(),
            defi('a'),
            false,
            jour(1),
            delais,
        );
        expect(composerSerie(c, p, jour(2), {}, hasard)[0]?.slug).toBe('b');
    });

    it('reprend le même défi s’il n’y en a pas d’autre', () => {
        const c = catalogue([defi('a')]);
        const p = enregistrer(
            progressionVide(),
            defi('a'),
            false,
            jour(1),
            delais,
        );
        expect(
            composerSerie(c, p, jour(2), {}, hasard).map((d) => d.slug),
        ).toEqual(['a']);
    });

    it('mélange les types et ne répète aucun défi', () => {
        const c = catalogue([
            defi('a'),
            defi('b'),
            defi('c', 'reperer-2'),
            defi('d', 'corriger-1'),
        ]);
        const serie = composerSerie(
            c,
            progressionVide(),
            jour(1),
            {},
            Math.random,
        );
        expect(new Set(serie.map((d) => d.type)).size).toBe(3);
        expect(new Set(serie.map((d) => d.slug)).size).toBe(3);
    });

    it('commence par le réflexe le plus faible', () => {
        const c = catalogue([
            defi('a', 'reperer-1', 'A'),
            defi('b', 'corriger-1', 'B'),
            defi('c', 'reperer-2', 'C'),
            defi('d', 'corriger-1', 'D'),
        ]);
        let p = enregistrer(
            progressionVide(),
            c.defis[0],
            true,
            jour(1),
            delais,
        );
        p = enregistrer(p, c.defis[1], false, jour(1), delais);
        expect(composerSerie(c, p, jour(1), {}, hasard)[0]?.slug).toBe('d');
    });

    it('respecte les filtres, même avec un type inconnu du moteur', () => {
        const c = catalogue([
            defi('a'),
            { ...defi('b', 'type-fictif'), techno: 'Cobol' },
        ]);
        expect(
            composerSerie(
                c,
                progressionVide(),
                jour(1),
                { techno: 'Cobol' },
                hasard,
            ).map((d) => d.slug),
        ).toEqual(['b']);
        expect(
            composerSerie(
                c,
                progressionVide(),
                jour(1),
                { reflexe: 'reperer' },
                hasard,
            ).map((d) => d.slug),
        ).toEqual(['a']);
        expect(
            composerSerie(
                c,
                progressionVide(),
                jour(1),
                { techno: 'Ada' },
                hasard,
            ),
        ).toEqual([]);
    });
});

describe('défi du jour', () => {
    it('est le même toute la journée et change le lendemain', () => {
        const defis = [defi('a'), defi('b'), defi('c')];
        expect(defiDuJour(defis, new Date(2027, 0, 1, 1))).toBe(
            defiDuJour(defis, new Date(2027, 0, 1, 23)),
        );
        expect(defiDuJour(defis, jour(1))).not.toBe(defiDuJour(defis, jour(2)));
        expect(defiDuJour([], jour(1))).toBeNull();
    });
});

describe('progression', () => {
    it('compte la dernière réponse de chaque défi, par réflexe', () => {
        const c = catalogue([defi('a'), defi('b'), defi('c', 'corriger-1')]);
        let p = enregistrer(
            progressionVide(),
            c.defis[0],
            false,
            jour(1),
            delais,
        );
        p = enregistrer(p, c.defis[0], true, jour(2), delais);
        expect(niveaux(p, c)).toEqual([
            { cle: 'reperer', nom: 'Repérer', joues: 1, reussis: 1, total: 2 },
            {
                cle: 'corriger',
                nom: 'Corriger',
                joues: 0,
                reussis: 0,
                total: 1,
            },
        ]);
    });

    it('fusionne deux appareils en gardant le plus récent, dans les deux sens', () => {
        const depart = enregistrer(
            progressionVide(),
            defi('a'),
            false,
            jour(1),
            delais,
        );
        const mobile = enregistrer(depart, defi('a'), true, jour(2), delais);
        const bureau = enregistrer(
            depart,
            defi('b', 'reperer-1', 'Cache'),
            false,
            jour(1),
            delais,
        );
        const total = fusionner(mobile, bureau);

        expect(total).toEqual(fusionner(bureau, mobile));
        expect(Object.keys(total.defis).toSorted()).toEqual(['a', 'b']);
        expect(total.defis.a.reussi).toBe(true);
        expect(aRevoir(total, jour(2))).toEqual(['Cache']);
    });

    it('repart de zéro devant une sauvegarde abîmée', () => {
        for (const abime of [
            null,
            'x',
            [],
            { defis: 3 },
            { defis: { a: 'oui' }, revisions: null },
        ]) {
            expect(lireProgression(abime)).toEqual(progressionVide());
        }
    });
});
