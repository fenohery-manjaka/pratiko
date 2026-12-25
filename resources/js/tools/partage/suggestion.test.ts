import { describe, expect, it } from 'vite-plus/test';
import { choisirSuggestion, type Suggestion } from './suggestion';

const suggestion = (id: number, mecanisme: string | null): Suggestion => ({
    id,
    phrase: '',
    url: '',
    clicUrl: '',
    masquerUrl: '',
    mecanisme,
});
const toutes = [suggestion(1, null), suggestion(2, 'Cache')];

describe('choisirSuggestion', () => {
    it('préfère le mécanisme raté, sinon la suggestion générale', () => {
        expect(choisirSuggestion(toutes, ['Cache'], () => false)?.id).toBe(2);
        expect(choisirSuggestion(toutes, ['Droits'], () => false)?.id).toBe(1);
    });

    it('ne repropose jamais une suggestion masquée', () => {
        expect(choisirSuggestion(toutes, [], (id) => id === 1)).toBeNull();
    });
});
