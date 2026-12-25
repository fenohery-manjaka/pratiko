// Exécute les défis JavaScript et Vue avec le code sorti des fiches par le moteur.
import { execFileSync } from 'node:child_process';
import { existsSync, mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { pathToFileURL } from 'node:url';
import { computed, nextTick, reactive, ref, toRefs, watch } from 'vue';

const fiches = JSON.parse(
    execFileSync('php', [join(import.meta.dirname, 'commun.php')], {
        encoding: 'utf8',
        maxBuffer: 10_000_000,
    }),
);
const pause = (ms) => new Promise((fin) => setTimeout(fin, ms));
const Asynchrone = (async () => {}).constructor;
let echecs = 0;

function code(numero, endroit, rang = 0) {
    const texte = fiches[numero]?.[endroit]?.[rang];

    if (texte === undefined) {
        throw new Error(`Code introuvable : ${numero}, ${endroit}`);
    }

    return texte;
}

function version(diff, signe) {
    return diff
        .split('\n')
        .filter((ligne) => !ligne.startsWith(signe === '+' ? '-' : '+'))
        .map((ligne) => ligne.slice(1))
        .join('\n');
}

function verifier(numero, nom, obtenu, attendu) {
    const ok = JSON.stringify(obtenu) === JSON.stringify(attendu);
    echecs += ok ? 0 : 1;
    console.log(
        `${ok ? 'OK' : 'ÉCHEC'} ${numero} | ${nom} : ${JSON.stringify(obtenu)}${ok ? '' : ` au lieu de ${JSON.stringify(attendu)}`}`,
    );
}

/** Exécute un code avec les noms donnés ; `fin` est ajouté à la suite. */
function executer(source, noms = {}, fin = '') {
    return new Asynchrone(...Object.keys(noms), `${source}\n${fin}`)(
        ...Object.values(noms),
    );
}

/** Ce que le code écrit dans la console. */
async function console_(source, noms = {}) {
    const lignes = [];
    await executer(source, {
        ...noms,
        console: { log: (v) => lignes.push(structuredClone(v)) },
    });
    await pause(20);

    return lignes;
}

// Une erreur que personne n'attend : c'est justement ce que montre le défi 13.
let rejetsPerdus = 0;
process.on('unhandledRejection', () => {
    rejetsPerdus += 1;
});

// 01
verifier('01', 'code proposé', await console_(code('01', 'etape0')), [[100, 25, 9]]);
verifier(
    '01',
    'correction',
    await executer(`const prix = [100, 25, 9]; ${code('01', 'correction')}`, {}, 'return prix;'),
    [9, 25, 100],
);

// 04
const vue = { reactive, computed, toRefs };
verifier('04', 'code proposé', await console_(code('04', 'etape0'), vue), [10]);
verifier(
    '04',
    'correction',
    await executer(code('04', 'correction'), vue, 'panier.quantite = 3; return total.value;'),
    30,
);

// 05
verifier('05', 'ordre des lettres', await console_(code('05', 'etape0')), ['A', 'D', 'C', 'B']);

// 11
const lenteurs = { 1: 60, 2: 10, 3: 30 };
const fichesDe = (source, panne) =>
    executer(
        source,
        {
            chargerFiche: async (id) => {
                await pause(lenteurs[id]);

                if (id === panne) {
                    throw new Error('panne');
                }

                return id;
            },
        },
        'return chargerFiches([1, 2, 3]).catch(() => "rejeté");',
    );
verifier('11', 'code proposé', await fichesDe(code('11', 'etape0')), [1, 2, 3]);
verifier('11', 'une fiche en erreur', await fichesDe(code('11', 'etape0'), 2), 'rejeté');
verifier('11', 'version avec push', await fichesDe(code('11', 'explication')), [2, 3, 1]);

// 13
async function relances(source, enPanne) {
    let partis = 0;
    const envoyerEmail = async (email) => {
        await pause(10);

        if (email === enPanne) {
            throw new Error('panne');
        }

        partis += 1;
    };
    const message = await executer(
        source,
        { envoyerEmail },
        `return envoyerRelances([{ email: 'a' }, { email: 'b' }, { email: 'c' }]).catch(() => 'erreur');`,
    );
    const auMessage = partis;
    await pause(60);

    return [message, auMessage];
}
verifier('13', 'code proposé (message, déjà partis)', await relances(code('13', 'etape0')), ['3 relances envoyées', 0]);
verifier('13', 'code proposé, un envoi échoue', await relances(code('13', 'etape0'), 'b'), ['3 relances envoyées', 0]);
verifier('13', 'erreurs que personne ne voit', rejetsPerdus, 1);
verifier('13', 'correction', await relances(code('13', 'correction')), ['3 relances envoyées', 3]);
verifier('13', 'correction, un envoi échoue', (await relances(code('13', 'correction'), 'b'))[0], 'erreur');

// 16
const deuxClients = `
const premier = nouveauPanier();
ajouter(premier, { nom: 'Lampe', prix: 30 });
return nouveauPanier();`;
const caisse = code('16', 'etape0');
verifier('16', 'panier neuf du deuxième client', await executer(caisse, {}, deuxClients), { articles: ['Lampe'], total: 0 });
verifier(
    '16',
    'correction',
    await executer(`${caisse}\nnouveauPanier = ${code('16', 'correction')};`, {}, deuxClients),
    { articles: [], total: 0 },
);

// 18
async function rechercher(source, delais) {
    const fetch = async (url) => {
        const nom = new URL(url, 'http://exemple.test').searchParams.get('nom');
        await pause(delais[nom]);

        return { json: async () => [nom] };
    };
    const { recherche, resultats } = await executer(
        source,
        { ref, watch, fetch },
        'return { recherche, resultats };',
    );
    recherche.value = 'du';
    await nextTick();
    recherche.value = 'dupont';
    await nextTick();
    await pause(120);

    return resultats.value;
}
const enRetard = { du: 80, dupont: 10 };
verifier('18', 'code proposé, dans l’ordre', await rechercher(code('18', 'etape0'), { du: 10, dupont: 80 }), ['dupont']);
verifier('18', 'code proposé, « du » en retard', await rechercher(code('18', 'etape0'), enRetard), ['du']);
verifier('18', 'correction, « du » en retard', await rechercher(code('18', 'correction'), enRetard), ['dupont']);

// 22 : dans un vrai navigateur (Edge ou Chrome sans fenêtre).
const navigateur = [
    'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',
    'C:/Program Files/Google/Chrome/Application/chrome.exe',
    '/usr/bin/google-chrome',
    '/usr/bin/chromium',
].find(existsSync);

function dansLeNavigateur(source) {
    const dossier = mkdtempSync(join(tmpdir(), 'preuve-'));
    const page = join(dossier, 'page.html');
    writeFileSync(
        page,
        `<!doctype html><meta charset="utf-8"><ul id="avis"></ul><output id="bilan"></output><script>
const executes = [];
${source}
afficherAvis(document.getElementById('avis'), [{
  nom: 'Zoé',
  texte: '<img src="x:" onerror="executes.push(1)">',
  site: 'javascript:executes.push(2)',
}]);
setTimeout(() => {
  document.querySelector('#avis a')?.click();
  setTimeout(() => {
    document.getElementById('bilan').textContent = 'BILAN' + JSON.stringify([executes, document.querySelectorAll('#avis a').length]) + 'FIN';
  }, 200);
}, 300);
</script>`,
    );

    try {
        const dom = execFileSync(
            navigateur,
            ['--headless=new', '--disable-gpu', `--user-data-dir=${join(dossier, 'profil')}`, '--virtual-time-budget=3000', '--dump-dom', pathToFileURL(page).href],
            { encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'], timeout: 40_000 },
        );

        return JSON.parse(dom.match(/BILAN(.*?)FIN<\/output>/)[1]);
    } finally {
        try {
            rmSync(dossier, { recursive: true, force: true, maxRetries: 5, retryDelay: 200 });
        } catch {
            // Le navigateur tient encore un fichier : le système videra son dossier temporaire.
        }
    }
}

if (navigateur) {
    const diff = code('22', 'etape0');
    verifier('22', 'après la modification (codes exécutés, liens)', dansLeNavigateur(version(diff, '+')), [[1, 2], 1]);
    verifier('22', 'avant la modification', dansLeNavigateur(version(diff, '-')), [[], 0]);
    verifier('22', 'correction', dansLeNavigateur(code('22', 'correction')), [[], 0]);
} else {
    verifier('22', 'navigateur Edge ou Chrome', 'introuvable', 'présent');
}

// 24
const joueurs = `
const joueurs = [['Ali', 5], ['Bao', 9], ['Cléo', 7], ['Dina', 1]].map(([nom, points]) => ({ nom, points }));
const gagnants = podium(joueurs).map((j) => j.nom);
return [gagnants, joueurs.map((j) => j.nom)];`;
const inscrits = ['Ali', 'Bao', 'Cléo', 'Dina'];
const podium = code('24', 'etape0');
verifier('24', 'après la modification (podium, liste)', await executer(version(podium, '+'), {}, joueurs), [['Cléo', 'Ali'], ['Bao', 'Cléo', 'Ali', 'Dina']]);
verifier('24', 'avant la modification', await executer(version(podium, '-'), {}, joueurs), [['Bao', 'Cléo', 'Ali'], inscrits]);
verifier('24', 'correction', await executer(code('24', 'correction'), {}, joueurs), [['Bao', 'Cléo', 'Ali'], inscrits]);

// 28
async function chargements(source) {
    let nombre = 0;
    const avertir = console.warn;
    console.warn = () => {};
    const filtres = await executer(
        source,
        { reactive, watch, charger: () => (nombre += 1) },
        'return { filtres };',
    ).then((r) => r.filtres);
    filtres.ville = 'Lyon';
    await nextTick();
    filtres.page = 2;
    await nextTick();
    console.warn = avertir;

    return nombre;
}
verifier('28', 'code d’origine', await chargements(code('28', 'contexte')), 0);
verifier(
    '28',
    'dans l’ordre des choix',
    [
        await chargements(code('28', 'etape0.choix0')),
        await chargements(code('28', 'etape0.choix1')),
        await chargements(code('28', 'etape0.choix2')),
    ],
    [2, 1, 0],
);

// 31
async function bilan(choix) {
    let reponses = 0;
    const envoyerStock = async (boutique) => {
        await pause(boutique * 10);
        reponses += 1;

        if (boutique === 1) {
            throw new Error('panne');
        }
    };
    const source = code('31', 'etape0').replace('/* ici */', code('31', `etape0.choix${choix}`));
    const echoues = await executer(source, { envoyerStock }, 'return envoyerATous([1, 2, 3]).catch(() => "erreur");');

    return echoues === 'erreur' ? echoues : [echoues, reponses];
}
verifier('31', 'dans l’ordre des choix', [await bilan(0), await bilan(1), await bilan(2), await bilan(3)], [[1, 3], 'erreur', 'erreur', 'erreur']);

// 34 et 36 : un test « attrape » le bug s'il échoue sur le code proposé.
const expect = (obtenu) => ({
    toBe(attendu) {
        if (obtenu !== attendu) {
            throw new Error(`${obtenu} au lieu de ${attendu}`);
        }
    },
});
const passe = (source, test, noms) =>
    executer(source, { expect, ...noms }, test).then(
        () => true,
        () => false,
    );

async function testsQuiPassent(numero, source, noms = {}) {
    const resultats = [];

    for (const i of [0, 1, 2, 3]) {
        resultats.push(await passe(source, code(numero, `etape0.choix${i}`), noms));
    }

    return resultats;
}
verifier('34', 'code proposé, tests qui passent', await testsQuiPassent('34', code('34', 'contexte')), [true, true, false, true]);
verifier('34', 'correction, tests qui passent', await testsQuiPassent('34', code('34', 'correction')), [true, true, true, true]);

const paiement = (source) => `
let envois = 0;
const bouton = { texte: 'Payer' };
const envoyerPaiement = async () => { envois += 1; await pause(10); };
${source}`;
verifier('36', 'code proposé, tests qui passent', await testsQuiPassent('36', paiement(code('36', 'contexte')), { pause }), [true, true, false, true]);
verifier('36', 'code proposé, envois pour deux clics', await executer(paiement(code('36', 'contexte')), { pause }, 'await Promise.all([payer(), payer()]); return envois;'), 2);
verifier('36', 'correction, tests qui passent', await testsQuiPassent('36', paiement(code('36', 'correction')), { pause }), [true, true, true, true]);

// 39 : un processus par fuseau.
const affiche = (source, fuseau) =>
    execFileSync(process.execPath, ['-e', `${source}; process.stdout.write(afficherEcheance('2026-03-01'))`], {
        encoding: 'utf8',
        env: { ...process.env, TZ: fuseau },
    });
const partout = (source) => ['Europe/Paris', 'America/Martinique'].map((f) => affiche(source, f));
verifier('39', 'code proposé (Paris, Martinique)', partout(code('39', 'contexte')), ['01/03/2026', '28/02/2026']);
verifier('39', 'correction', partout(code('39', 'correction')), ['01/03/2026', '01/03/2026']);

console.log('FIN');
process.exitCode = echecs === 0 ? 0 : 1;
