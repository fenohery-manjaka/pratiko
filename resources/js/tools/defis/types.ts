/** Données du jeu, telles que le serveur les envoie (config/challenges.php et fiches). */

export type BlocCode = {
    sorte: 'code';
    langage: string;
    fichier: string | null;
    lignes: string[];
};

/** `html` est nettoyé par le serveur à l'enregistrement de la fiche. */
export type Bloc = { sorte: 'texte'; html: string } | BlocCode;

export type Choix = {
    titre: string;
    blocs: Bloc[];
    juste: boolean;
    retour: string | null;
};

/** Lignes `de` à `a` du bloc de code numéro `bloc` ; tout commence à 1. */
export type Plage = { bloc: number; de: number; a: number };

export type EtapeChoisir = {
    geste: 'choisir';
    blocs: Bloc[];
    choix: Choix[];
    multiple: boolean;
};
export type EtapeLignes = {
    geste: 'lignes';
    blocs: Bloc[];
    attendu: Plage[];
};
export type EtapeOrdonner = {
    geste: 'ordonner';
    blocs: Bloc[];
    elements: string[];
};
export type Etape = EtapeChoisir | EtapeLignes | EtapeOrdonner;

/** Réponse à une étape : positions choisies, lignes « bloc:ligne », ou ordre des éléments. */
export type Reponse = (number | string)[];

export type Option = { cle: string; nom: string };

export type TypeDefi = Option & {
    reflexe: string;
    consigne: string;
    melanger: boolean;
};

export type Entree = {
    slug: string;
    titre: string;
    type: string;
    techno: string;
    version: string | null;
    mecanisme: string;
    niveau: string;
};

export type Defi = Entree & {
    contexte: Bloc[];
    etapes: Etape[];
    explication: Bloc[];
    correction: Bloc[];
    aRetenir: string;
    preuve: Bloc[];
};

export type Regles = {
    types: TypeDefi[];
    reflexes: Option[];
    niveaux: Option[];
    raisons: Option[];
    /** Délais de révision, en jours. */
    revisions: number[];
    /** Nombre de défis d'une série. */
    serie: number;
};

export type Catalogue = Regles & { defis: Entree[] };
