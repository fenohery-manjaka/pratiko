/** Progression du joueur et choix des défis : calcul pur, sans affichage ni réseau. */
import type { Catalogue, Entree } from './types';

/** Dernière réponse à un défi. */
type Joue = { le: string; reussi: boolean; essais: number };

/** Mécanisme raté, à revoir. `palier` égal au nombre de délais : acquis. */
type Revision = {
    palier: number;
    prochaine: string;
    dernier: string;
    le: string;
};

export type Progression = {
    version: 1;
    defis: Record<string, Joue>;
    revisions: Record<string, Revision>;
};

export type Filtres = {
    type?: string | null;
    reflexe?: string | null;
    techno?: string | null;
    mecanisme?: string | null;
    niveau?: string | null;
};

export type Niveau = {
    cle: string;
    nom: string;
    joues: number;
    reussis: number;
    total: number;
};

const ACQUIS = '';

export const progressionVide = (): Progression => ({
    version: 1,
    defis: {},
    revisions: {},
});

/** Jour local, « 2027-01-31 ». */
export function jourDe(date: Date): string {
    const deux = (n: number) => String(n).padStart(2, '0');

    return `${date.getFullYear()}-${deux(date.getMonth() + 1)}-${deux(date.getDate())}`;
}

function dansJours(date: Date, jours: number): string {
    return jourDe(
        new Date(date.getFullYear(), date.getMonth(), date.getDate() + jours),
    );
}

/** Ajoute une réponse. Un échec programme la révision du mécanisme ; une révision réussie l'espace. */
export function enregistrer(
    progression: Progression,
    defi: Entree,
    reussi: boolean,
    maintenant: Date,
    delais: number[],
): Progression {
    const le = maintenant.toISOString();
    const revision = progression.revisions[defi.mecanisme];
    const suivante = revisionSuivante(revision, reussi, maintenant, delais);

    return {
        ...progression,
        defis: {
            ...progression.defis,
            [defi.slug]: {
                le,
                reussi,
                essais: (progression.defis[defi.slug]?.essais ?? 0) + 1,
            },
        },
        revisions: suivante
            ? {
                  ...progression.revisions,
                  [defi.mecanisme]: { ...suivante, dernier: defi.slug, le },
              }
            : progression.revisions,
    };
}

function revisionSuivante(
    revision: Revision | undefined,
    reussi: boolean,
    maintenant: Date,
    delais: number[],
): Pick<Revision, 'palier' | 'prochaine'> | null {
    if (!reussi) {
        return { palier: 0, prochaine: dansJours(maintenant, delais[0] ?? 1) };
    }

    if (!revision || !estDue(revision, jourDe(maintenant))) {
        return null;
    }

    const palier = revision.palier + 1;

    return {
        palier,
        prochaine:
            palier < delais.length
                ? dansJours(maintenant, delais[palier])
                : ACQUIS,
    };
}

const estDue = (revision: Revision, jour: string) =>
    revision.prochaine !== ACQUIS && revision.prochaine <= jour;

/** Mécanismes à revoir aujourd'hui, le plus en retard d'abord, s'il leur reste un défi publié. */
export function mecanismesARevoir(
    progression: Progression,
    maintenant: Date,
    publies: Entree[],
): string[] {
    const jour = jourDe(maintenant);
    const jouables = new Set(publies.map((d) => d.mecanisme));

    return Object.entries(progression.revisions)
        .filter(
            ([mecanisme, revision]) =>
                jouables.has(mecanisme) && estDue(revision, jour),
        )
        .sort(([, a], [, b]) => (a.prochaine < b.prochaine ? -1 : 1))
        .map(([mecanisme]) => mecanisme);
}

/** Réussite par réflexe, d'après la dernière réponse à chaque défi. */
export function niveaux(
    progression: Progression,
    catalogue: Catalogue,
): Niveau[] {
    const reflexeDe = new Map(catalogue.types.map((t) => [t.cle, t.reflexe]));

    return catalogue.reflexes.map(({ cle, nom }) => {
        const defis = catalogue.defis.filter(
            (d) => reflexeDe.get(d.type) === cle,
        );
        const joues = defis.filter((d) => progression.defis[d.slug]);

        return {
            cle,
            nom,
            joues: joues.length,
            reussis: joues.filter((d) => progression.defis[d.slug].reussi)
                .length,
            total: defis.length,
        };
    });
}

export function filtrer(catalogue: Catalogue, filtres: Filtres): Entree[] {
    const reflexeDe = new Map(catalogue.types.map((t) => [t.cle, t.reflexe]));

    return catalogue.defis.filter(
        (d) =>
            (!filtres.type || d.type === filtres.type) &&
            (!filtres.reflexe || reflexeDe.get(d.type) === filtres.reflexe) &&
            (!filtres.techno || d.techno === filtres.techno) &&
            (!filtres.mecanisme || d.mecanisme === filtres.mecanisme) &&
            (!filtres.niveau || d.niveau === filtres.niveau),
    );
}

/** Le même défi pour tout le monde, du matin au soir. */
export function defiDuJour(defis: Entree[], maintenant: Date): Entree | null {
    if (defis.length === 0) {
        return null;
    }

    const jours = Math.floor(
        Date.UTC(
            maintenant.getFullYear(),
            maintenant.getMonth(),
            maintenant.getDate(),
        ) / 86_400_000,
    );

    return defis[jours % defis.length];
}

/**
 * Compose une série : d'abord les mécanismes à revoir (la moitié au plus, avec
 * un autre défi si possible), puis des défis jamais vus, de types variés, en
 * commençant par le réflexe le plus faible.
 */
export function composerSerie(
    catalogue: Catalogue,
    progression: Progression,
    maintenant: Date,
    filtres: Filtres,
    hasard: () => number,
): Entree[] {
    const possibles = filtrer(catalogue, filtres);
    const taille = Math.min(catalogue.serie, possibles.length);
    const serie: Entree[] = [];

    for (const mecanisme of mecanismesARevoir(
        progression,
        maintenant,
        possibles,
    )) {
        if (serie.length >= Math.ceil(taille / 2)) {
            break;
        }

        const { dernier } = progression.revisions[mecanisme];
        const candidats = possibles.filter((d) => d.mecanisme === mecanisme);
        const autres = candidats.filter((d) => d.slug !== dernier);
        const choisi = moinsRecent(
            autres.length > 0 ? autres : candidats,
            progression,
        );

        if (choisi) {
            serie.push(choisi);
        }
    }

    const reussite = new Map(
        niveaux(progression, catalogue).map((n) => [
            n.cle,
            n.joues === 0 ? 0.5 : n.reussis / n.joues,
        ]),
    );
    const reflexeDe = new Map(catalogue.types.map((t) => [t.cle, t.reflexe]));
    const tirage = new Map(possibles.map((d) => [d.slug, hasard()]));

    while (serie.length < taille) {
        const dejaType = (type: string) =>
            serie.filter((d) => d.type === type).length;
        const rang = (d: Entree): number[] => [
            urgence(progression.defis[d.slug]),
            dejaType(d.type),
            reussite.get(reflexeDe.get(d.type) ?? '') ?? 0.5,
            tirage.get(d.slug) ?? 0,
        ];
        const reste = possibles.filter((d) => !serie.includes(d));
        serie.push(
            reste.reduce((a, b) => (comparer(rang(b), rang(a)) < 0 ? b : a)),
        );
    }

    return serie;
}

/** Jamais vu, puis raté, puis réussi. */
function urgence(joue: Joue | undefined): number {
    if (!joue) {
        return 0;
    }

    return joue.reussi ? 2 : 1;
}

function comparer(a: number[], b: number[]): number {
    const i = a.findIndex((valeur, position) => valeur !== b[position]);

    return i === -1 ? 0 : a[i] - b[i];
}

function moinsRecent(
    defis: Entree[],
    progression: Progression,
): Entree | undefined {
    const le = (d: Entree) => progression.defis[d.slug]?.le ?? '';

    return [...defis].sort((a, b) => (le(a) < le(b) ? -1 : 1))[0];
}

/** Réunit deux copies : pour chaque défi et chaque mécanisme, la plus récente gagne. */
export function fusionner(a: Progression, b: Progression): Progression {
    return {
        version: 1,
        defis: plusRecents(a.defis, b.defis),
        revisions: plusRecents(a.revisions, b.revisions),
    };
}

function plusRecents<V extends { le: string }>(
    a: Record<string, V>,
    b: Record<string, V>,
): Record<string, V> {
    const total = { ...a };

    for (const [cle, valeur] of Object.entries(b)) {
        const actuel = total[cle];
        const egalite = actuel?.le === valeur.le;
        const gagne =
            !actuel ||
            actuel.le < valeur.le ||
            (egalite && JSON.stringify(actuel) < JSON.stringify(valeur));

        if (gagne) {
            total[cle] = valeur;
        }
    }

    return total;
}

const estObjet = (v: unknown): v is Record<string, unknown> =>
    v !== null && typeof v === 'object' && !Array.isArray(v);

/** Relit une sauvegarde de provenance incertaine : ce qui est abîmé est ignoré. */
export function lireProgression(brut: unknown): Progression {
    const progression = progressionVide();

    if (!estObjet(brut)) {
        return progression;
    }

    for (const [slug, v] of Object.entries(
        estObjet(brut.defis) ? brut.defis : {},
    )) {
        if (
            estObjet(v) &&
            typeof v.le === 'string' &&
            typeof v.reussi === 'boolean' &&
            typeof v.essais === 'number'
        ) {
            progression.defis[slug] = {
                le: v.le,
                reussi: v.reussi,
                essais: v.essais,
            };
        }
    }

    for (const [mecanisme, v] of Object.entries(
        estObjet(brut.revisions) ? brut.revisions : {},
    )) {
        if (
            estObjet(v) &&
            typeof v.palier === 'number' &&
            typeof v.dernier === 'string' &&
            typeof v.le === 'string'
        ) {
            progression.revisions[mecanisme] = {
                palier: v.palier,
                // Le serveur rend une date vide sous la forme null : le mécanisme est acquis.
                prochaine:
                    typeof v.prochaine === 'string' ? v.prochaine : ACQUIS,
                dernier: v.dernier,
                le: v.le,
            };
        }
    }

    return progression;
}

/** Phrase affichée dans « Mon espace ». */
export function resumer(
    progression: Progression,
    maintenant: Date,
    publies: Entree[],
): string {
    const joues = Object.keys(progression.defis).length;
    const aRevoir = mecanismesARevoir(progression, maintenant, publies).length;
    const debut = `${joues} défi${joues > 1 ? 's' : ''} joué${joues > 1 ? 's' : ''}`;

    return aRevoir === 0
        ? debut
        : `${debut}, ${aRevoir} mécanisme${aRevoir > 1 ? 's' : ''} à revoir`;
}
