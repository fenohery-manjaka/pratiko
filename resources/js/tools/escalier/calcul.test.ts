import { describe, expect, it } from 'vite-plus/test';
import { calculerEscalier } from './calcul';

/*
 * Cas vérifiés à la main (cm). Règles :
 * - nombre de hauteurs n = arrondi(H / hauteur souhaitée), hauteur exacte h = H / n ;
 * - giron g = 63 − 2h (Blondel) ou reculement / (n − 1) ;
 * - reculement = g × (n − 1), angle = atan(h / g) ;
 * - limon = √(reculement² + H²) ;
 * - échappée sous le bord de trémie = (H − plancher) − (h + (reculement − trémie) × h / g).
 */
describe('calculerEscalier', () => {
    it('cas 1 : 280 cm avec les valeurs par défaut', () => {
        const r = calculerEscalier({ hauteur: 280 })!;

        expect(r.nombreHauteurs).toBe(16);
        expect(r.nombreGirons).toBe(15);
        expect(r.hauteurMarche).toBeCloseTo(17.5, 3);
        expect(r.giron).toBeCloseTo(28, 3);
        expect(r.blondel).toBeCloseTo(63, 3);
        expect(r.blondelOk).toBe(true);
        expect(r.reculement).toBeCloseTo(420, 3);
        expect(r.angle).toBeCloseTo(32.005, 2);
        expect(r.niveauAngle).toBe('confort');
        expect(r.limon).toBeCloseTo(504.78, 1);
        expect(r.modeGiron).toBe('blondel');
    });

    it('cas 2 : reculement imposé trop court, Blondel hors repère et reculement proposé', () => {
        const r = calculerEscalier({ hauteur: 280, reculement: 350 })!;

        expect(r.modeGiron).toBe('reculement');
        expect(r.giron).toBeCloseTo(23.333, 2);
        expect(r.blondel).toBeCloseTo(58.333, 2);
        expect(r.blondelOk).toBe(false);
        expect(r.angle).toBeCloseTo(36.87, 2);
        expect(r.alertes.map((a) => a.code)).toContain('blondel');
        expect(
            r.alertes.find((a) => a.code === 'blondel')?.proposition,
        ).toContain('420');
    });

    it('cas 3 : 255 cm tombe juste sur 15 marches de 17 cm', () => {
        const r = calculerEscalier({ hauteur: 255 })!;

        expect(r.nombreHauteurs).toBe(15);
        expect(r.hauteurMarche).toBeCloseTo(17, 3);
        expect(r.giron).toBeCloseTo(29, 3);
        expect(r.reculement).toBeCloseTo(406, 3);
        expect(r.angle).toBeCloseTo(30.38, 2);
    });

    it('cas 4 : 300 cm avec une hauteur souhaitée de 18 cm', () => {
        const r = calculerEscalier({
            hauteur: 300,
            hauteurMarcheSouhaitee: 18,
        })!;

        expect(r.nombreHauteurs).toBe(17);
        expect(r.hauteurMarche).toBeCloseTo(17.647, 2);
        expect(r.giron).toBeCloseTo(27.706, 2);
        expect(r.blondel).toBeCloseTo(63, 3);
        expect(r.reculement).toBeCloseTo(443.29, 1);
    });

    it('cas 5 : petite hauteur de 50 cm, 3 marches', () => {
        const r = calculerEscalier({ hauteur: 50 })!;

        expect(r.nombreHauteurs).toBe(3);
        expect(r.nombreGirons).toBe(2);
        expect(r.hauteurMarche).toBeCloseTo(16.667, 2);
        expect(r.giron).toBeCloseTo(29.667, 2);
        expect(r.reculement).toBeCloseTo(59.333, 2);
    });

    it('cas 6 : hauteur souhaitée de 20 cm hors repère, 16 marches proposées', () => {
        const r = calculerEscalier({
            hauteur: 280,
            hauteurMarcheSouhaitee: 20,
        })!;

        expect(r.nombreHauteurs).toBe(14);
        expect(r.hauteurMarche).toBeCloseTo(20, 3);
        const alerte = r.alertes.find((a) => a.code === 'hauteur');
        expect(alerte?.niveau).toBe('danger');
        expect(alerte?.proposition).toContain('16 marches');
        expect(alerte?.proposition).toContain('17,5');
    });

    it('cas 7 : trémie trop courte, échappée de 136,25 cm et trémie de 336 cm proposée', () => {
        const r = calculerEscalier({
            hauteur: 280,
            tremie: 250,
            epaisseurPlancher: 20,
        })!;

        expect(r.echappee).toBeCloseTo(136.25, 2);
        expect(r.echappeeOk).toBe(false);
        expect(
            r.alertes.find((a) => a.code === 'echappee')?.proposition,
        ).toContain('336');
    });

    it('cas 8 : trémie suffisante, échappée de 198,75 cm', () => {
        const r = calculerEscalier({
            hauteur: 280,
            tremie: 350,
            epaisseurPlancher: 20,
        })!;

        expect(r.echappee).toBeCloseTo(198.75, 2);
        expect(r.echappeeOk).toBe(true);
        expect(r.alertes.map((a) => a.code)).not.toContain('echappee');
    });

    it("cas 9 : trémie plus longue que l'escalier, rien au-dessus des marches", () => {
        const r = calculerEscalier({
            hauteur: 280,
            tremie: 450,
            epaisseurPlancher: 20,
        })!;

        expect(r.echappee).toBeNull();
        expect(r.echappeeOk).toBe(true);
    });

    it('cas 10 : sans hauteur valide, aucun résultat', () => {
        expect(calculerEscalier({ hauteur: 0 })).toBeNull();
        expect(calculerEscalier({ hauteur: -5 })).toBeNull();
        expect(calculerEscalier({ hauteur: Number.NaN })).toBeNull();
    });

    it('cas 11 : reculement de 250 cm, escalier très raide (46,4°)', () => {
        const r = calculerEscalier({ hauteur: 280, reculement: 250 })!;

        expect(r.giron).toBeCloseTo(16.667, 2);
        expect(r.angle).toBeCloseTo(46.4, 1);
        expect(r.niveauAngle).toBe('tres-raide');
        expect(r.alertes.find((a) => a.code === 'angle')?.niveau).toBe(
            'danger',
        );
    });

    it('cas 12 : largeur étroite signalée', () => {
        const r = calculerEscalier({ hauteur: 280, largeur: 60 })!;

        expect(r.alertes.find((a) => a.code === 'largeur')?.niveau).toBe(
            'attention',
        );
    });
});
