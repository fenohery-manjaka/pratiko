/** Appels JSON des outils publics vers le serveur. */

export type OptionsRequete = {
    methode?: 'GET' | 'POST' | 'PUT';
    corps?: unknown;
    /** Laisse partir la requête même si la page se ferme. */
    keepalive?: boolean;
};

export type ReponseServeur = { statut: number; corps: unknown };

export type Demander = (
    url: string,
    options?: OptionsRequete,
) => Promise<ReponseServeur>;

/**
 * Jeton lu dans le cookie de Laravel à chaque envoi : il reste juste même si la
 * connexion a changé dans un autre onglet.
 */
function jetonCsrf(): string {
    const cookie = document.cookie
        .split('; ')
        .find((ligne) => ligne.startsWith('XSRF-TOKEN='));

    return cookie ? decodeURIComponent(cookie.slice('XSRF-TOKEN='.length)) : '';
}

export const demander: Demander = async (url, options = {}) => {
    const reponse = await fetch(url, {
        method: options.methode ?? 'GET',
        headers: {
            Accept: 'application/json',
            ...(options.methode && options.methode !== 'GET'
                ? {
                      'Content-Type': 'application/json',
                      'X-XSRF-TOKEN': jetonCsrf(),
                  }
                : {}),
        },
        body:
            options.corps === undefined
                ? undefined
                : JSON.stringify(options.corps),
        keepalive: options.keepalive,
    });
    const estJson = reponse.headers
        .get('Content-Type')
        ?.includes('application/json');

    return {
        statut: reponse.status,
        corps: estJson ? await reponse.json() : null,
    };
};

/** Envoi accessoire (compteur, statistique) : un échec ne gêne jamais l'outil. */
export function signaler(url: string, corps?: unknown): void {
    demander(url, { methode: 'POST', corps, keepalive: true }).catch(() => {});
}
