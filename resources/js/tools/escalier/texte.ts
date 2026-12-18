/**
 * Résumé texte d'un calcul, utilisé par « Copier les résultats » et le PDF.
 */
import { formater, type ResultatEscalier } from './calcul';

export function lignesResultats(
    r: ResultatEscalier,
    hauteur: number,
): string[] {
    const lignes = [
        `Hauteur à monter : ${formater(hauteur)} cm`,
        `Nombre de marches : ${r.nombreHauteurs} hauteurs, ${r.nombreGirons} girons`,
        `Hauteur de marche : ${formater(r.hauteurMarche)} cm`,
        `Giron : ${formater(r.giron)} cm`,
        `Blondel (2h + g) : ${formater(r.blondel)} cm ${r.blondelOk ? '(dans le repère 60-64)' : '(hors repère 60-64)'}`,
        `Reculement total : ${formater(r.reculement)} cm`,
        `Pente : ${formater(r.angle)}°`,
        `Longueur du limon : ${formater(r.limon)} cm (hors coupes et assemblages)`,
        `Largeur : ${formater(r.largeur)} cm`,
    ];

    if (r.echappee !== null) {
        lignes.push(
            `Échappée : ${formater(r.echappee)} cm ${r.echappeeOk ? '(suffisante)' : '(insuffisante, 190 cm au moins)'}`,
        );
    }

    return lignes;
}
