/** Correction de chaque geste, sans affichage. Aucun type de défi n'apparaît ici. */
import type {
    Etape,
    EtapeChoisir,
    EtapeLignes,
    EtapeOrdonner,
    Reponse,
} from './types';

export type Correction = { juste: boolean; message: string | null };

const pluriel = (n: number, mot: string) => `${n} ${mot}${n > 1 ? 's' : ''}`;

function corrigerChoix(etape: EtapeChoisir, reponse: Reponse): Correction {
    const choisis = new Set(reponse);

    return {
        juste: etape.choix.every((choix, i) => choix.juste === choisis.has(i)),
        message: null,
    };
}

export function estAttendue(
    etape: EtapeLignes,
    bloc: number,
    ligne: number,
): boolean {
    return etape.attendu.some(
        (p) => p.bloc === bloc && ligne >= p.de && ligne <= p.a,
    );
}

/** Une seule ligne suffit par problème ; toucher une ligne saine est une fausse alerte. */
function corrigerLignes(etape: EtapeLignes, reponse: Reponse): Correction {
    const touches = reponse.map((cle) => String(cle).split(':').map(Number));
    const trouves = etape.attendu.filter((p) =>
        touches.some(
            ([bloc, ligne]) => bloc === p.bloc && ligne >= p.de && ligne <= p.a,
        ),
    ).length;
    const fausses = touches.filter(
        ([bloc, ligne]) => !estAttendue(etape, bloc, ligne),
    ).length;
    const bilan = `${trouves} problème${trouves > 1 ? 's' : ''} trouvé${trouves > 1 ? 's' : ''} sur ${etape.attendu.length}`;

    return {
        juste: trouves === etape.attendu.length && fausses === 0,
        message:
            fausses === 0
                ? `${bilan}.`
                : `${bilan}, ${pluriel(fausses, 'fausse')} ${fausses > 1 ? 'alertes' : 'alerte'}.`,
    };
}

function corrigerOrdre(etape: EtapeOrdonner, reponse: Reponse): Correction {
    return {
        juste:
            reponse.length === etape.elements.length &&
            reponse.every((element, i) => element === i),
        message: null,
    };
}

/** `positions` : ordre d'affichage des choix. */
export type Depart = { positions: number[]; reponse: Reponse };

type Geste<E extends Etape> = {
    corriger: (etape: E, reponse: Reponse) => Correction;
    preparer: (etape: E, enMelangeant: boolean, hasard: Hasard) => Depart;
};

type Hasard = () => number;

const suite = (n: number) => Array.from({ length: n }, (_, i) => i);

/** Une entrée par geste : c'est tout ce que le moteur connaît. */
const GESTES: { [G in Etape['geste']]: Geste<Extract<Etape, { geste: G }>> } = {
    choisir: {
        corriger: corrigerChoix,
        preparer: (etape, enMelangeant, hasard) => ({
            positions: enMelangeant
                ? tirer(etape.choix.length, hasard)
                : suite(etape.choix.length),
            reponse: [],
        }),
    },
    lignes: {
        corriger: corrigerLignes,
        preparer: () => ({ positions: [], reponse: [] }),
    },
    ordonner: {
        corriger: corrigerOrdre,
        preparer: (etape, _enMelangeant, hasard) => ({
            positions: [],
            reponse: melanger(etape.elements.length, hasard),
        }),
    },
};

const gesteDe = (etape: Etape) => GESTES[etape.geste] as Geste<Etape>;

export function corriger(etape: Etape, reponse: Reponse): Correction {
    return gesteDe(etape).corriger(etape, reponse);
}

/** Réponse de départ et ordre d'affichage. */
export function preparer(
    etape: Etape,
    enMelangeant: boolean,
    hasard: Hasard,
): Depart {
    return gesteDe(etape).preparer(etape, enMelangeant, hasard);
}

/** Vrai si la réponse contient de quoi être corrigée. */
export function prete(reponse: Reponse): boolean {
    return reponse.length > 0;
}

/** Positions 0 à n - 1 dans un ordre au hasard. */
export function tirer(n: number, hasard: Hasard): number[] {
    const positions = suite(n);

    for (let i = n - 1; i > 0; i -= 1) {
        const j = Math.floor(hasard() * (i + 1));
        [positions[i], positions[j]] = [positions[j], positions[i]];
    }

    return positions;
}

/** Comme `tirer`, mais jamais dans l'ordre de départ : ce serait la réponse. */
export function melanger(n: number, hasard: Hasard): number[] {
    const positions = tirer(n, hasard);

    return n > 1 && positions.every((p, i) => p === i)
        ? [...positions.slice(1), positions[0]]
        : positions;
}
