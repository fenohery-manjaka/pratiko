/** Composant de chaque geste. Un nouveau geste s'ajoute ici et dans correction.ts. */
import type { Component } from 'vue';
import EtapeChoisir from './EtapeChoisir.vue';
import EtapeLignes from './EtapeLignes.vue';
import EtapeOrdonner from './EtapeOrdonner.vue';
import type { Etape } from './types';

export const COMPOSANTS: Record<Etape['geste'], Component> = {
    choisir: EtapeChoisir,
    lignes: EtapeLignes,
    ordonner: EtapeOrdonner,
};
