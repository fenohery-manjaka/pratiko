/**
 * Point d'entrée du jeu de défis, chargé seulement sur sa page et dans l'aperçu.
 */
import { createApp } from 'vue';
import Apercu from './Apercu.vue';
import Jeu from './Jeu.vue';

const racine = document.getElementById('outil-defis');

if (racine) {
    const { apercu, saveUrl, loginUrl, usageUrl, suggestions } = racine.dataset;

    const jeu = apercu
        ? createApp(Apercu, JSON.parse(apercu))
        : createApp(Jeu, {
              sauvegardeUrl: saveUrl ?? '',
              connexionUrl: loginUrl ?? '',
              usageUrl: usageUrl ?? '',
              suggestions: JSON.parse(suggestions ?? '[]'),
          });

    jeu.mount(racine);
}
