/** Étape suivante proposée après un résultat : suggestions masquées et clics. */
import { signaler } from './requete';

export type Suggestion = {
    id: number;
    phrase: string;
    url: string;
    clicUrl: string;
    /** Retient dans le compte qu'elle est masquée. */
    masquerUrl: string;
    mecanisme: string | null;
};

const CLE = 'pratiko:suggestions-masquees';

/** Une suggestion, ou le nom d'une autre proposition (« compte »). */
type Proposition = number | string;

function masquees(): Proposition[] {
    try {
        const brut: unknown = JSON.parse(localStorage.getItem(CLE) ?? '[]');

        return Array.isArray(brut)
            ? brut.filter((id) => ['number', 'string'].includes(typeof id))
            : [];
    } catch {
        return [];
    }
}

export function estMasquee(id: Proposition): boolean {
    return masquees().includes(id);
}

export function masquer(id: Proposition): void {
    try {
        localStorage.setItem(
            CLE,
            JSON.stringify([...new Set([...masquees(), id])]),
        );
    } catch {
        // Stockage interdit : la suggestion disparaît au moins de cette page.
    }
}

export function compterClic(suggestion: Pick<Suggestion, 'clicUrl'>): void {
    signaler(suggestion.clicUrl);
}

/** La plus utile d'abord : celle d'un mécanisme raté, sinon la suggestion générale. */
export function choisirSuggestion(
    suggestions: Suggestion[],
    mecanismesRates: string[],
    dejaMasquee: (id: number) => boolean = estMasquee,
): Suggestion | null {
    const visibles = suggestions.filter((s) => !dejaMasquee(s.id));

    return (
        visibles.find(
            (s) =>
                s.mecanisme !== null && mecanismesRates.includes(s.mecanisme),
        ) ??
        visibles.find((s) => s.mecanisme === null) ??
        null
    );
}
