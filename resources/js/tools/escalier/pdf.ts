/**
 * Export PDF d'une page : résultats, dessin, date et adresse du site.
 * Chargé seulement au clic (import dynamique), jsPDF compris.
 */
import { jsPDF } from 'jspdf';
import type { ResultatEscalier } from './calcul';
import { construireProfil } from './profil';
import { lignesResultats } from './texte';

export interface OptionsPdf {
    resultat: ResultatEscalier;
    hauteur: number;
    tremie: number | null;
    epaisseurPlancher: number | null;
    alertes: string[];
    nomSite: string;
    adresse: string;
}

export function telechargerPdf(options: OptionsPdf): void {
    const doc = new jsPDF({ unit: 'mm', format: 'a4' });
    const { resultat: r } = options;

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(18);
    doc.text("Calcul d'escalier droit", 20, 22);

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(10);
    doc.setTextColor(90, 90, 90);
    doc.text(
        `${options.nomSite} · ${new Date().toLocaleDateString('fr-FR')} · ${options.adresse}`,
        20,
        29,
        { maxWidth: 170 },
    );
    doc.setTextColor(0, 0, 0);

    doc.setFontSize(11);
    let y = 40;

    for (const ligne of lignesResultats(r, options.hauteur)) {
        doc.text(ligne, 20, y);
        y += 6.5;
    }

    if (options.alertes.length > 0) {
        y += 3;
        doc.setFont('helvetica', 'bold');
        doc.text("Points d'attention", 20, y);
        doc.setFont('helvetica', 'normal');
        y += 6;

        for (const alerte of options.alertes) {
            const morceaux = doc.splitTextToSize(
                `• ${alerte}`,
                170,
            ) as string[];
            doc.text(morceaux, 20, y);
            y += morceaux.length * 5.5;
        }
    }

    dessinerProfil(doc, options, 20, y + 8, 170, 270 - (y + 8));

    doc.setFontSize(8);
    doc.setTextColor(110, 110, 110);
    doc.text(
        "Résultats indicatifs : ils ne remplacent pas l'étude d'un professionnel ni les règles applicables à ton projet.",
        20,
        285,
    );

    doc.save('calcul-escalier.pdf');
}

function dessinerProfil(
    doc: jsPDF,
    options: OptionsPdf,
    x0: number,
    y0: number,
    largeur: number,
    hauteurZone: number,
): void {
    if (hauteurZone < 40) {
        return;
    }

    const profil = construireProfil(
        options.resultat,
        options.hauteur,
        options.tremie,
        options.epaisseurPlancher,
    );
    const { cadre } = profil;
    const echelle = Math.min(
        largeur / (cadre.xMax - cadre.xMin),
        hauteurZone / (cadre.yMax - cadre.yMin),
    );
    const px = (x: number): number => x0 + (x - cadre.xMin) * echelle;
    const py = (y: number): number => y0 + (cadre.yMax - y) * echelle;

    doc.setDrawColor(120, 120, 120);
    doc.line(px(cadre.xMin), py(0), px(cadre.xMax), py(0));

    if (profil.plafond !== null && profil.bordTremie !== null) {
        doc.setFillColor(220, 220, 220);
        doc.rect(
            px(cadre.xMin),
            py(options.hauteur),
            px(profil.bordTremie) - px(cadre.xMin),
            (options.hauteur - profil.plafond) * echelle,
            'F',
        );
    }

    doc.setDrawColor(180, 83, 9);
    doc.setLineWidth(0.6);

    for (let i = 1; i < profil.marches.length; i++) {
        const a = profil.marches[i - 1];
        const b = profil.marches[i];
        doc.line(px(a.x), py(a.y), px(b.x), py(b.y));
    }

    doc.setLineWidth(0.2);
    doc.setDrawColor(0, 0, 0);
    doc.setFontSize(8);
    doc.text(
        `${options.hauteur} cm`,
        px(cadre.xMin) + 1,
        py(options.hauteur / 2),
    );
    doc.text(
        `${Math.round(options.resultat.reculement)} cm`,
        px(options.resultat.reculement / 2),
        py(0) + 4,
    );
}
