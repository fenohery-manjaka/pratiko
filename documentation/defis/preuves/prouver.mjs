// Lance toutes les preuves en même temps et vérifie qu'aucune fiche n'est oubliée.
//
//   PREUVES_MYSQL=33999 PREUVES_MARIADB=33998 node documentation/defis/preuves/prouver.mjs
//
// Les deux ports sont ceux de serveurs jetables, chacun avec une base « preuves_defis » vide.
import { spawn } from 'node:child_process';
import { readdirSync } from 'node:fs';
import { join } from 'node:path';

const ici = import.meta.dirname;
const { PREUVES_MYSQL = '', PREUVES_MARIADB = '' } = process.env;

const lancer = (commande, fichier, port = '') =>
    new Promise((fin) => {
        const processus = spawn(commande, [join(ici, fichier)], {
            env: { ...process.env, PREUVES_PORT: port },
        });
        let texte = '';
        processus.stdout.on('data', (morceau) => (texte += morceau));
        processus.stderr.on('data', (morceau) => (texte += morceau));
        processus.on('close', (code) => fin({ fichier: `${fichier} ${port}`, code, texte }));
    });

// Laravel et SQL se partagent le serveur MySQL : l'un après l'autre. Le reste en parallèle.
const familles = (
    await Promise.all([
        lancer(process.execPath, 'javascript.mjs').then((r) => [r]),
        lancer('php', 'sql.php', PREUVES_MARIADB).then((r) => [r]),
        lancer('php', 'laravel.php', PREUVES_MYSQL).then(async (r) => [
            r,
            await lancer('php', 'sql.php', PREUVES_MYSQL),
        ]),
    ])
).flat();

const prouvees = new Set();
let echec = false;

for (const { fichier, code, texte } of familles) {
    console.log(`\n=== ${fichier} (code ${code})\n${texte.trim()}`);
    // Sans « FIN », la famille s'est arrêtée en route.
    echec ||= code !== 0 || !/^FIN$/m.test(texte) || /^ÉCHEC/m.test(texte);

    for (const [, numero] of texte.matchAll(/^OK (\d\d) \|/gm)) {
        prouvees.add(numero);
    }
}

const fiches = readdirSync(join(ici, '..'))
    .filter((nom) => /^\d\d-.*\.md$/.test(nom))
    .map((nom) => nom.slice(0, 2));
const oubliees = fiches.filter((numero) => !prouvees.has(numero));
console.log(`\n${fiches.length - oubliees.length} fiches prouvées sur ${fiches.length}${oubliees.length ? `, sans preuve : ${oubliees.join(', ')}` : ''}`);
process.exitCode = echec || oubliees.length > 0 ? 1 : 0;
