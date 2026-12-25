import { describe, expect, it } from 'vite-plus/test';
import { corriger, melanger, preparer, prete, tirer } from './correction';
import type { EtapeChoisir, EtapeLignes, EtapeOrdonner } from './types';

const choix = (...justes: boolean[]): EtapeChoisir => ({
    geste: 'choisir',
    blocs: [],
    multiple: justes.filter(Boolean).length > 1,
    choix: justes.map((juste) => ({
        titre: '',
        blocs: [],
        juste,
        retour: null,
    })),
});
const lignes: EtapeLignes = {
    geste: 'lignes',
    blocs: [],
    attendu: [
        { bloc: 1, de: 4, a: 6 },
        { bloc: 2, de: 2, a: 2 },
    ],
};
const ordre: EtapeOrdonner = {
    geste: 'ordonner',
    blocs: [],
    elements: ['a', 'b', 'c'],
};

describe('choisir', () => {
    it('demande exactement les bons choix', () => {
        expect(corriger(choix(false, true), [1]).juste).toBe(true);
        expect(corriger(choix(false, true), [0]).juste).toBe(false);
        expect(corriger(choix(true, true, false), [1, 0]).juste).toBe(true);
        expect(corriger(choix(true, true, false), [0]).juste).toBe(false);
        expect(corriger(choix(true, true, false), [0, 1, 2]).juste).toBe(false);
    });
});

describe('lignes', () => {
    it('accepte n’importe quelle ligne de chaque problème', () => {
        expect(corriger(lignes, ['1:5', '2:2']).juste).toBe(true);
        expect(corriger(lignes, ['1:4', '1:6', '2:2']).juste).toBe(true);
    });

    it('refuse un problème oublié ou une fausse alerte, et le dit', () => {
        expect(corriger(lignes, ['1:5'])).toEqual({
            juste: false,
            message: '1 problème trouvé sur 2.',
        });
        expect(corriger(lignes, ['1:5', '2:2', '2:9'])).toEqual({
            juste: false,
            message: '2 problèmes trouvés sur 2, 1 fausse alerte.',
        });
    });
});

describe('ordonner', () => {
    it('demande l’ordre exact', () => {
        expect(corriger(ordre, [0, 1, 2]).juste).toBe(true);
        expect(corriger(ordre, [1, 0, 2]).juste).toBe(false);
    });

    it('ne présente jamais la liste déjà dans l’ordre', () => {
        // Un hasard toujours haut ne déplacerait rien.
        expect(melanger(4, () => 0.999)).not.toEqual([0, 1, 2, 3]);
        expect(melanger(4, () => 0.3).toSorted((a, b) => a - b)).toEqual([
            0, 1, 2, 3,
        ]);
    });
});

describe('départ d’une étape', () => {
    it('garde l’ordre des choix sauf si le type demande de mélanger', () => {
        expect(preparer(choix(true, false, false), false, () => 0)).toEqual({
            positions: [0, 1, 2],
            reponse: [],
        });
        expect(
            preparer(choix(true, false, false), true, () => 0).positions,
        ).toEqual([1, 2, 0]);
    });

    it('avec deux choix mélangés, l’ordre d’origine reste possible', () => {
        // Sinon la bonne réponse serait toujours au même endroit.
        expect(tirer(2, () => 0.9)).toEqual([0, 1]);
        expect(tirer(2, () => 0)).toEqual([1, 0]);
    });

    it('la réponse est prête quand elle peut être corrigée', () => {
        expect(prete([])).toBe(false);
        expect(prete([0])).toBe(true);
        expect(prete(preparer(ordre, false, () => 0.3).reponse)).toBe(true);
    });
});
