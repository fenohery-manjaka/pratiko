import { describe, expect, it } from 'vite-plus/test';
import { Sauvegarde } from './sauvegarde';

type Score = { points: string[] };

/** Faux serveur : un compte, une révision, comme ToolDataController. */
function serveur() {
    const etat = {
        connecte: true,
        compte: 'alice',
        revision: 0,
        donnees: null as Score | null,
        panne: false,
        ecritures: 0,
    };
    const demander = async (
        _url: string,
        options: { methode?: string; corps?: unknown } = {},
    ) => {
        if (etat.panne) {
            throw new Error('réseau');
        }
        const { connecte, compte, revision, donnees } = etat;
        if (options.methode !== 'PUT') {
            return {
                statut: 200,
                corps: connecte
                    ? { connecte, compte, revision, donnees }
                    : { connecte },
            };
        }
        if (!connecte) {
            return { statut: 401, corps: null };
        }
        const envoi = options.corps as { revision: number; donnees: Score };
        if (envoi.revision !== revision) {
            return { statut: 409, corps: { compte, revision, donnees } };
        }
        etat.ecritures += 1;
        etat.revision += 1;
        etat.donnees = envoi.donnees;

        return { statut: 200, corps: { revision: etat.revision } };
    };

    return { etat, demander };
}

function memoire(): Pick<Storage, 'getItem' | 'setItem' | 'removeItem'> {
    const cases = new Map<string, string>();

    return {
        getItem: (cle) => cases.get(cle) ?? null,
        setItem: (cle, valeur) => void cases.set(cle, valeur),
        removeItem: (cle) => void cases.delete(cle),
    };
}

function outil(s: ReturnType<typeof serveur>, stockage = memoire()) {
    return new Sauvegarde<Score>({
        cle: 'test',
        url: '/x',
        vide: () => ({ points: [] }),
        lire: (brut) => ({ points: (brut as Score | null)?.points ?? [] }),
        fusionner: (a, b) => ({
            points: [...new Set([...a.points, ...b.points])].toSorted(),
        }),
        resumer: (d) => `${d.points.length} points`,
        stockage,
        demander: s.demander,
    });
}

describe('sauvegarde partagée par tous les outils', () => {
    it('sans compte, garde tout dans le navigateur', async () => {
        const s = serveur();
        s.etat.connecte = false;
        const stockage = memoire();
        const a = outil(s, stockage);
        await a.synchroniser();
        await a.enregistrer({ points: ['1'] });

        expect(outil(s, stockage).locale()).toEqual({ points: ['1'] });
        expect(s.etat.ecritures).toBe(0);
    });

    it('à la première connexion, reprend ce qui est déjà fait', async () => {
        const s = serveur();
        s.etat.connecte = false;
        const stockage = memoire();
        const a = outil(s, stockage);
        await a.synchroniser();
        await a.enregistrer({ points: ['local'] });

        Object.assign(s.etat, {
            connecte: true,
            revision: 4,
            donnees: { points: ['compte'] },
        });
        const b = outil(s, stockage);

        expect(await b.synchroniser()).toEqual({
            points: ['compte', 'local'],
        });
        expect(s.etat.donnees).toEqual({ points: ['compte', 'local'] });
    });

    it('un appareil en retard fusionne au lieu d’écraser', async () => {
        const s = serveur();
        const [a, b] = [outil(s), outil(s)];
        await a.synchroniser();
        await b.synchroniser();
        await a.enregistrer({ points: ['a'] });

        expect(await b.enregistrer({ points: ['b'] })).toEqual({
            points: ['a', 'b'],
        });
        expect(s.etat.donnees).toEqual({ points: ['a', 'b'] });
    });

    it('ne mélange jamais les progressions de deux personnes', async () => {
        const s = serveur();
        const stockage = memoire();
        const alice = outil(s, stockage);
        await alice.synchroniser();
        await alice.enregistrer({ points: ['alice'] });

        Object.assign(s.etat, { compte: 'bob', revision: 0, donnees: null });
        expect(await outil(s, stockage).synchroniser()).toEqual({ points: [] });

        // Déconnecté : l'ordinateur ne montre plus la progression du compte.
        s.etat.connecte = false;
        expect(await outil(s, stockage).synchroniser()).toEqual({ points: [] });
    });

    it('une panne de réseau ne perd rien', async () => {
        const s = serveur();
        const stockage = memoire();
        const a = outil(s, stockage);
        await a.synchroniser();
        s.etat.panne = true;
        await a.enregistrer({ points: ['hors ligne'] });
        s.etat.panne = false;

        await outil(s, stockage).synchroniser();
        expect(s.etat.donnees).toEqual({ points: ['hors ligne'] });
    });

    it('déconnecté en pleine partie, garde les réponses jusqu’à la reconnexion', async () => {
        const s = serveur();
        const stockage = memoire();
        const a = outil(s, stockage);
        await a.synchroniser();
        s.etat.connecte = false;
        await a.enregistrer({ points: ['1'] });
        expect(a.aReconnecter).toBe(true);
        await a.enregistrer({ points: ['1', '2'] });

        const b = outil(s, stockage);
        expect(await b.synchroniser()).toEqual({ points: ['1', '2'] });
        expect(b.aReconnecter).toBe(true);

        s.etat.connecte = true;
        await outil(s, stockage).synchroniser();
        expect(s.etat.donnees).toEqual({ points: ['1', '2'] });
    });

    it('un envoi raté puis une déconnexion ne perdent rien', async () => {
        const s = serveur();
        const stockage = memoire();
        const a = outil(s, stockage);
        await a.synchroniser();
        s.etat.panne = true;
        await a.enregistrer({ points: ['hors ligne'] });
        Object.assign(s.etat, { panne: false, connecte: false });

        expect(await outil(s, stockage).synchroniser()).toEqual({
            points: ['hors ligne'],
        });
    });

    it('sans compte, deux onglets ne s’écrasent pas', async () => {
        const s = serveur();
        s.etat.connecte = false;
        const stockage = memoire();
        const [a, b] = [outil(s, stockage), outil(s, stockage)];
        await a.synchroniser();
        await b.synchroniser();
        await a.enregistrer({ points: ['a'] });

        expect(await b.enregistrer({ points: ['b'] })).toEqual({
            points: ['a', 'b'],
        });
        expect(outil(s, stockage).locale()).toEqual({ points: ['a', 'b'] });
    });

    it('une panne à l’ouverture ne rend pas la progression à une autre personne', async () => {
        const s = serveur();
        const stockage = memoire();
        const alice = outil(s, stockage);
        await alice.synchroniser();
        await alice.enregistrer({ points: ['alice'] });

        s.etat.panne = true;
        const encoreAlice = outil(s, stockage);
        await encoreAlice.synchroniser();
        await encoreAlice.enregistrer({ points: ['alice', 'alice 2'] });

        Object.assign(s.etat, {
            panne: false,
            compte: 'bob',
            revision: 0,
            donnees: null,
        });
        expect(await outil(s, stockage).synchroniser()).toEqual({ points: [] });
    });

    it('deux réponses rapides gardent ce qu’un autre appareil a envoyé', async () => {
        const s = serveur();
        const [a, b] = [outil(s), outil(s)];
        await a.synchroniser();
        await b.synchroniser();
        await b.enregistrer({ points: ['b'] });
        await Promise.all([
            a.enregistrer({ points: ['1'] }),
            a.enregistrer({ points: ['1', '2'] }),
        ]);

        expect(s.etat.donnees).toEqual({ points: ['1', '2', 'b'] });
    });
});
