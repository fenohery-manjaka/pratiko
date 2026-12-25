/** Anime les suggestions écrites par le serveur (<x-site.suggestion>) : une seule visible. */
import { compterClic, estMasquee, masquer } from './suggestion';

const encadres = [
    ...document.querySelectorAll<HTMLElement>('[data-suggestion]'),
];

function montrerLaPremiere(): void {
    const visible = encadres.find(
        (e) => !estMasquee(Number(e.dataset.suggestion)),
    );

    for (const encadre of encadres) {
        // Dans « Mon espace », c'est le compte qui retient ce qui est masqué.
        const geree = encadre.querySelector('[data-suggestion-hide]') !== null;
        encadre.hidden = geree && encadre !== visible;
    }
}

for (const encadre of encadres) {
    encadre
        .querySelector('[data-suggestion-link]')
        ?.addEventListener('click', () =>
            compterClic({ clicUrl: encadre.dataset.clickUrl ?? '' }),
        );
    encadre
        .querySelector('[data-suggestion-hide]')
        ?.addEventListener('click', () => {
            masquer(Number(encadre.dataset.suggestion));
            montrerLaPremiere();
        });
}

montrerLaPremiere();
