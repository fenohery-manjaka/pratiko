/**
 * Point d'entrée du calculateur d'escalier, chargé seulement sur sa page.
 */
import { createApp } from 'vue';
import Escalier from './Escalier.vue';

const racine = document.getElementById('outil-escalier');

if (racine) {
    createApp(Escalier, {
        usageUrl: racine.dataset.usageUrl ?? '',
        csrfToken: racine.dataset.csrfToken ?? '',
        nomSite: racine.dataset.siteName ?? '',
    }).mount(racine);
}
