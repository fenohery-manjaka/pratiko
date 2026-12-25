import { demander as demanderAuServeur, type Demander } from './requete';

type Stockage = Pick<Storage, 'getItem' | 'setItem' | 'removeItem'>;

export type OptionsSauvegarde<T> = {
    /** Nom de la copie gardée dans le navigateur. */
    cle: string;
    /** Adresse de la sauvegarde du compte pour cet outil. */
    url: string;
    vide: () => T;
    /** Relit des données de provenance incertaine, sans jamais échouer. */
    lire: (brut: unknown) => T;
    fusionner: (a: T, b: T) => T;
    /** Phrase affichée dans « Mon espace ». */
    resumer: (donnees: T) => string;
    stockage?: Stockage;
    demander?: Demander;
};

/** `aEnvoyer` : le compte n'a pas encore tout reçu, cette copie est la seule. */
type Copie = {
    proprietaire: string | null;
    aEnvoyer: boolean;
    donnees: unknown;
};
type EtatCompte = { compte: string; revision: number; donnees: unknown };

/** Un autre appareil peut écrire entre nos essais ; au-delà, on réessaiera plus tard. */
const ESSAIS_MAX = 4;

/** Même texte pour deux contenus égaux, quel que soit l'ordre des clés. */
function empreinte(valeur: unknown): string {
    return JSON.stringify(valeur, (_cle, v: unknown) =>
        v !== null && typeof v === 'object' && !Array.isArray(v)
            ? Object.fromEntries(
                  Object.entries(v).sort(([a], [b]) => (a < b ? -1 : 1)),
              )
            : v,
    );
}

/**
 * Garde les données d'un outil dans le navigateur et, si le visiteur est
 * connecté, dans son compte. La même classe sert à tous les outils : chacun
 * dit seulement comment lire, fusionner et résumer ses données.
 */
export class Sauvegarde<T> {
    connecte = false;

    /** La progression appartient à un compte, mais la connexion a expiré. */
    aReconnecter = false;

    /** À qui est la copie du navigateur, même avant la réponse du serveur. */
    private compte: string | null;

    private revision = 0;

    private file: Promise<T | null> = Promise.resolve(null);

    private readonly stockage: Stockage | null;

    private readonly demander: Demander;

    constructor(private readonly options: OptionsSauvegarde<T>) {
        this.demander = options.demander ?? demanderAuServeur;
        this.stockage = options.stockage ?? stockageDuNavigateur();
        this.compte = this.copie().proprietaire;
    }

    /** Copie gardée dans ce navigateur. */
    locale(): T {
        return this.options.lire(this.copie().donnees);
    }

    /** Rapproche le navigateur et le compte, à l'ouverture de l'outil. */
    async synchroniser(): Promise<T> {
        try {
            const { statut, corps } = await this.demander(this.options.url);
            const etat = corps as
                | ({ connecte: boolean } & Partial<EtatCompte>)
                | null;

            if (statut !== 200 || etat === null) {
                return this.locale();
            }

            const { proprietaire, aEnvoyer } = this.copie();

            if (!etat.connecte) {
                this.connecte = false;
                this.aReconnecter = proprietaire !== null;

                // Le compte a tout reçu : l'ordinateur n'a plus à montrer cette copie.
                if (proprietaire !== null && !aEnvoyer) {
                    this.oublier();
                }

                return this.locale();
            }

            this.connecte = true;
            this.aReconnecter = false;
            this.compte = etat.compte ?? null;
            this.revision = etat.revision ?? 0;

            const duCompte = this.options.lire(etat.donnees);
            const estAMoi =
                proprietaire === null || proprietaire === this.compte;
            const total = estAMoi
                ? this.options.fusionner(this.locale(), duCompte)
                : duCompte;

            const aJour = empreinte(total) === empreinte(duCompte);

            this.ecrireCopie(total, !aJour);

            return aJour ? total : await this.envoyer(total);
        } catch {
            return this.locale();
        }
    }

    /** Enregistre et rend les données à jour, enrichies d'un autre appareil s'il y a lieu. */
    async enregistrer(donnees: T): Promise<T> {
        const total = this.rassembler(donnees);

        this.ecrireCopie(total, true);

        if (!this.connecte) {
            return total;
        }

        // Un envoi à la fois, qui repart de ce que le précédent a rapporté.
        const envoi = this.file.then((precedent) =>
            this.envoyer(
                precedent === null
                    ? total
                    : this.options.fusionner(precedent, total),
            ),
        );
        this.file = envoi;

        return envoi;
    }

    /** Ajoute ce qu'un autre onglet a gardé entre-temps, si c'est la même personne. */
    private rassembler(donnees: T): T {
        const { proprietaire } = this.copie();

        if (
            proprietaire !== null &&
            this.compte !== null &&
            proprietaire !== this.compte
        ) {
            return donnees;
        }

        this.compte ??= proprietaire;

        return this.options.fusionner(this.locale(), donnees);
    }

    private async envoyer(donnees: T): Promise<T> {
        let courant = donnees;
        let recu = false;

        try {
            for (let essai = 0; essai < ESSAIS_MAX; essai += 1) {
                const { statut, corps } = await this.demander(
                    this.options.url,
                    {
                        methode: 'PUT',
                        corps: {
                            revision: this.revision,
                            donnees: courant,
                            resume: this.options.resumer(courant),
                        },
                    },
                );

                if (statut === 200) {
                    this.revision = (corps as { revision: number }).revision;
                    recu = true;
                    break;
                }

                if (statut !== 409) {
                    if (statut === 401) {
                        this.connecte = false;
                        this.aReconnecter = true;
                    }

                    break;
                }

                const etat = corps as EtatCompte;

                if (etat.compte !== this.compte) {
                    // Quelqu'un d'autre s'est connecté dans un autre onglet.
                    this.connecte = false;
                    break;
                }

                this.revision = etat.revision;
                courant = this.options.fusionner(
                    courant,
                    this.options.lire(etat.donnees),
                );
            }
        } catch {
            // Réseau coupé : la copie du navigateur partira à la prochaine ouverture.
        }

        const total = this.rassembler(courant);

        this.ecrireCopie(
            total,
            !recu || empreinte(total) !== empreinte(courant),
        );

        return total;
    }

    private copie(): Copie {
        try {
            const brut: unknown = JSON.parse(
                this.stockage?.getItem(this.options.cle) ?? 'null',
            );

            if (
                brut !== null &&
                typeof brut === 'object' &&
                'donnees' in brut
            ) {
                const proprietaire =
                    'proprietaire' in brut &&
                    typeof brut.proprietaire === 'string'
                        ? brut.proprietaire
                        : null;

                return {
                    proprietaire,
                    aEnvoyer: !('aEnvoyer' in brut) || brut.aEnvoyer !== false,
                    donnees: brut.donnees,
                };
            }
        } catch {
            // Copie illisible : on repart de zéro.
        }

        return {
            proprietaire: null,
            aEnvoyer: false,
            donnees: this.options.vide(),
        };
    }

    private ecrireCopie(donnees: T, aEnvoyer: boolean): void {
        try {
            this.stockage?.setItem(
                this.options.cle,
                JSON.stringify({
                    proprietaire: this.compte,
                    aEnvoyer,
                    donnees,
                }),
            );
        } catch {
            // Stockage plein ou interdit : l'outil marche, sans mémoire.
        }
    }

    private oublier(): void {
        this.compte = null;

        try {
            this.stockage?.removeItem(this.options.cle);
        } catch {
            // Rien à oublier si le stockage est interdit.
        }
    }
}

function stockageDuNavigateur(): Stockage | null {
    try {
        return window.localStorage;
    } catch {
        return null;
    }
}
