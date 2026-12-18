/**
 * Géométrie du profil de l'escalier, en centimètres, axe y vers le haut.
 * Partagée par le dessin à l'écran (SVG) et le PDF.
 */
import type { ResultatEscalier } from './calcul';

export interface Point {
    x: number;
    y: number;
}

export interface Profil {
    /** Contour des marches, du pied de la première contremarche au palier. */
    marches: Point[];
    hauteur: number;
    reculement: number;
    /** Dessous du plancher haut ; null si l'épaisseur n'est pas connue. */
    plafond: number | null;
    /** Abscisse du bord de la trémie ; null si la trémie n'est pas donnée. */
    bordTremie: number | null;
    /** Repère d'échappée : du nez de marche au plafond. */
    echappee: { x: number; yBas: number; yHaut: number } | null;
    /** Cadre englobant, marges comprises. */
    cadre: { xMin: number; xMax: number; yMin: number; yMax: number };
}

const DEBORD_PALIER = 60;
const EPAISSEUR_PLANCHER_DESSIN = 20;

export function construireProfil(
    r: ResultatEscalier,
    hauteur: number,
    tremie: number | null,
    epaisseurPlancher: number | null,
): Profil {
    const marches: Point[] = [{ x: 0, y: 0 }];

    for (let i = 1; i <= r.nombreHauteurs; i++) {
        const x = (i - 1) * r.giron;
        marches.push({ x, y: i * r.hauteurMarche });

        if (i < r.nombreHauteurs) {
            marches.push({ x: i * r.giron, y: i * r.hauteurMarche });
        }
    }

    marches.push({ x: r.reculement + DEBORD_PALIER, y: hauteur });

    const epaisseur = epaisseurPlancher ?? EPAISSEUR_PLANCHER_DESSIN;
    const plafond = hauteur - epaisseur;
    const bordTremie =
        tremie !== null && tremie < r.reculement
            ? r.reculement - tremie
            : tremie !== null
              ? 0
              : null;

    let echappee: Profil['echappee'] = null;

    if (r.echappee !== null && bordTremie !== null) {
        const yBas = r.hauteurMarche + (bordTremie * r.hauteurMarche) / r.giron;
        echappee = { x: bordTremie, yBas, yHaut: plafond };
    }

    const marge = Math.max(hauteur, r.reculement) * 0.12;

    return {
        marches,
        hauteur,
        reculement: r.reculement,
        plafond: tremie !== null ? plafond : null,
        bordTremie,
        echappee,
        cadre: {
            xMin: -marge - 30,
            xMax: r.reculement + DEBORD_PALIER + marge * 0.4,
            yMin: -marge,
            yMax: hauteur + marge * 0.6,
        },
    };
}
