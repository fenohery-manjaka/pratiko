<?php

/*
 * Exécute les défis SQL. PREUVES_PORT : un serveur MySQL ou MariaDB jetable.
 */

require __DIR__.'/commun.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function connexion(): mysqli
{
    $db = new mysqli('127.0.0.1', 'root', '', 'preuves_defis', port('PREUVES_PORT'));
    $db->set_charset('utf8mb4');

    return $db;
}

$db = connexion();
$serveur = $db->query('SELECT VERSION()')->fetch_row()[0];
echo "Serveur : {$serveur}\n";

/** Refait des tables neuves, avec leurs lignes. */
function tables(string ...$sql): void
{
    global $db;
    $db->query('SET FOREIGN_KEY_CHECKS = 0');

    foreach ($db->query('SHOW TABLES')->fetch_all() as [$table]) {
        $db->query("DROP TABLE `{$table}`");
    }

    foreach ($sql as $requete) {
        $db->query($requete);
    }
}

/** @return list<list<mixed>> Lignes, nombres convertis. */
function lire(string $sql): array
{
    global $db;

    return array_map(
        fn (array $ligne): array => array_map(fn ($v) => is_numeric($v) ? (fmod((float) $v, 1) === 0.0 ? (int) $v : (float) $v) : $v, $ligne),
        $db->query(rtrim(trim($sql), ';'))->fetch_all(),
    );
}

function erreur(callable $action): int
{
    try {
        $action();

        return 0;
    } catch (mysqli_sql_exception $e) {
        return $e->getCode();
    }
}

// 02 : la moyenne des avis.
tables('CREATE TABLE avis (note INT NULL)', 'INSERT INTO avis VALUES (5), (1), (NULL)');
verifier('02', 'code proposé (avis, moyenne)', lire(code('02', 'etape0')), [[3, 3]]);
verifier('02', 'correction (notes, moyenne)', lire(code('02', 'correction')), [[2, 3]]);

// 06 : la base lit autrement.
tables(
    'CREATE TABLE commandes (client_id INT, total INT, statut VARCHAR(20))',
    "INSERT INTO commandes VALUES (1, 80, 'payée'), (1, 90, 'annulée'), (2, 60, 'payée'), (2, 70, 'payée'), (3, 300, 'payée')",
);
verifier('06', 'une commande annulée n’entre pas dans la somme', lire(code('06', 'etape0')), [[3, 300], [2, 130]]);
verifier('06', 'WHERE SUM(total) est refusé', erreur(fn () => lire('SELECT client_id FROM commandes WHERE SUM(total) > 100 GROUP BY client_id')), 1111);

// 12 : le dernier jour du mois.
tables(
    'CREATE TABLE commandes (total INT, payee_le DATETIME)',
    "INSERT INTO commandes VALUES (100, '2026-01-05 09:00'), (100, '2026-01-31 10:00'), (100, '2026-02-01 00:00')",
);
verifier('12', 'code proposé', lire(code('12', 'etape0')), [[100]]);
verifier('12', 'correction', lire(code('12', 'correction')), [[200]]);

// 15 : le chiffre gonflé.
tables(
    'CREATE TABLE clients (id INT PRIMARY KEY, nom VARCHAR(50))',
    'CREATE TABLE commandes (id INT PRIMARY KEY, client_id INT, total INT)',
    'CREATE TABLE lignes (commande_id INT, quantite INT)',
    "INSERT INTO clients VALUES (1, 'Aina')",
    'INSERT INTO commandes VALUES (1, 1, 100)',
    'INSERT INTO lignes VALUES (1, 1), (1, 1), (1, 1)',
);
verifier('15', 'code proposé (dépense, articles)', lire(code('15', 'etape0')), [['Aina', 300, 3]]);
verifier('15', 'correction', lire(code('15', 'correction')), [['Aina', 100, 3]]);

// 17 : les clients introuvables.
tables(
    'CREATE TABLE clients (id INT PRIMARY KEY, nom VARCHAR(50))',
    'CREATE TABLE commandes (client_id INT NULL)',
    "INSERT INTO clients VALUES (1, 'Aina'), (2, 'Bruno'), (3, 'Chloé')",
    'INSERT INTO commandes VALUES (1)',
);
verifier('17', 'requête de la page, sans commande invitée', array_column(lire(code('17', 'etape0')), 1), ['Bruno', 'Chloé']);
$db->query('INSERT INTO commandes VALUES (NULL)');
verifier('17', 'requête de la page, avec une commande invitée', lire(code('17', 'etape0')), []);
verifier('17', 'bonne correction', array_column(lire(code('17', 'etape1.choix0')), 1), ['Bruno', 'Chloé']);
verifier('17', 'mauvaise correction', lire(code('17', 'etape1.choix1')), []);

// 23 : les clients fidèles.
tables(
    'CREATE TABLE commandes (client_id INT, total INT, payee_le DATETIME)',
    "INSERT INTO commandes VALUES (1, 1500, '2026-06-10 12:00'), (2, 1000, '2026-03-02 12:00'), (3, 1200, '2026-12-31 18:00')",
);
$diff = code('23', 'etape0');
verifier('23', 'avant la modification', array_column(lire(version($diff, '-')), 0), [1, 3, 2]);
verifier('23', 'après la modification', array_column(lire(version($diff, '+')), 0), [1]);
verifier('23', 'première erreur seule', array_column(lire(str_replace('> 1000', '>= 1000', version($diff, '+'))), 0), [1, 2]);
verifier('23', 'correction', array_column(lire(code('23', 'correction')), 0), [1, 3, 2]);

// 25 : l'index ignoré. 20 000 commandes sur trois ans.
tables(
    'CREATE TABLE commandes (id INT AUTO_INCREMENT PRIMARY KEY, total INT, payee_le DATETIME, INDEX (payee_le))',
    'CREATE TABLE chiffres (n INT)',
    'INSERT INTO chiffres VALUES (0),(1),(2),(3),(4),(5),(6),(7),(8),(9)',
    "INSERT INTO commandes (total, payee_le) SELECT 10, '2024-01-01' + INTERVAL (a.n + 10*b.n + 100*c.n + 1000*d.n + 10000*e.n) * 78 MINUTE
        FROM chiffres a, chiffres b, chiffres c, chiffres d, chiffres e WHERE e.n < 2",
    'ANALYZE TABLE commandes',
);
$lecture = function (string $sql) use ($db): string {
    return $db->query('EXPLAIN '.rtrim($sql, ';'))->fetch_assoc()['type'];
};
verifier('25', 'requête d’origine', $lecture(code('25', 'contexte')), 'ALL');
verifier('25', 'bonne réponse', $lecture(code('25', 'etape0.choix0')), 'range');
verifier('25', 'DATE_FORMAT', $lecture(code('25', 'etape0.choix1')), 'ALL');
verifier('25', 'LIKE', $lecture(code('25', 'etape0.choix2')), 'ALL');
$nombre = count(lire(code('25', 'contexte')));
verifier('25', 'mêmes lignes partout', array_map(fn (int $i): bool => count(lire(code('25', "etape0.choix{$i}"))) === $nombre && $nombre > 0, [0, 1, 2]), [true, true, true]);

// 27 : trois fois dix centimes.
$db->query("SET SESSION sql_mode = 'STRICT_TRANS_TABLES'");
$juste = function (string $type): int {
    tables("CREATE TABLE lignes (prix {$type} NOT NULL)", 'INSERT INTO lignes VALUES (0.10), (0.10), (0.10)');

    return lire(code('27', 'contexte'))[0][0];
};
verifier('27', 'FLOAT', $juste('FLOAT'), 0);
verifier('27', 'dans l’ordre des choix', array_map(fn (int $i): int => $juste(code('27', "etape0.choix{$i}")), [0, 1, 2, 3]), [1, 0, 0, 0]);
$juste('FLOAT');
$db->query(rtrim(code('27', 'correction'), ';'));
verifier('27', 'après le ALTER TABLE', lire(code('27', 'contexte')), [[1]]);

// 30 : le dernier message.
tables(
    'CREATE TABLE messages (client_id INT, texte VARCHAR(20), envoye_le DATETIME)',
    "INSERT INTO messages VALUES (1, 'a1', '2026-01-01'), (2, 'b1', '2026-01-02'), (1, 'a2', '2026-01-03'), (2, 'b2', '2026-01-04')",
);
$textes = function (int $choix): array {
    $lignes = array_column(lire(str_replace('/* ici */', code('30', "etape0.choix{$choix}"), code('30', 'etape0'))), 1);
    sort($lignes);

    return $lignes;
};
verifier('30', 'dans l’ordre des choix', array_map($textes, [0, 1, 2, 3]), [['a2', 'b2'], ['b2'], ['a1', 'b1'], ['a1', 'a2', 'b1', 'b2']]);

// 32 : deux retraits en même temps.
$retraits = function (string $morceau): array {
    tables('CREATE TABLE comptes (id INT PRIMARY KEY, solde INT) ENGINE=InnoDB', 'INSERT INTO comptes VALUES (1, 100)');
    $script = preg_replace('/^--.*$/m', '', str_replace('/* ici */', $morceau, code('32', 'etape0')));
    [$ouvrir, $lire, $retirer, $valider] = array_map(trim(...), explode(';', $script));
    [$a, $b] = [connexion(), connexion()];
    $attend = function (mysqli $c): bool {
        $lus = $erreurs = $refus = [$c];

        return mysqli_poll($lus, $erreurs, $refus, 0, 600_000) === 0;
    };

    $a->query($ouvrir);
    $a->query($lire)->fetch_all();
    $b->query($ouvrir);
    $b->query($lire, MYSQLI_ASYNC);

    if ($attend($b)) {
        $a->query($retirer);
        $a->query($valider);
        $solde = (int) $b->reap_async_query()->fetch_row()[0];
        $b->query('ROLLBACK');

        return ['le deuxième attend puis lit' => $solde, 'reste' => lire('SELECT solde FROM comptes')[0][0]];
    }

    $b->reap_async_query()->fetch_all();
    $a->query($retirer, MYSQLI_ASYNC);

    if ($attend($a)) {
        $codes = [erreur(fn () => $b->query($retirer)), erreur(fn () => $a->reap_async_query())];

        return ['erreur' => max($codes)];
    }

    $a->reap_async_query();
    $a->query($valider);
    $b->query($retirer);
    $b->query($valider);

    return ['reste' => lire('SELECT solde FROM comptes')[0][0]];
};
verifier('32', 'FOR UPDATE', $retraits(code('32', 'etape0.choix0')), ['le deuxième attend puis lit' => 20, 'reste' => 20]);
verifier('32', 'rien', $retraits(''), ['reste' => -60]);
verifier('32', 'LOCK IN SHARE MODE', $retraits(code('32', 'etape0.choix2')), ['erreur' => 1213]);
verifier('32', 'LIMIT 1', $retraits(code('32', 'etape0.choix3')), ['reste' => -60]);

// 35 : le bon jeu d'essai, dans l'ordre des choix.
$jeux = [
    ["(1, 'Aina')", "(1, 1, 'payée'), (2, 1, 'payée')"],
    ["(1, 'Aina'), (2, 'Bruno')", "(1, 1, 'payée'), (2, 2, 'payée')"],
    ["(1, 'Aina')", "(1, 1, 'payée'), (2, 1, 'annulée')"],
    ["(1, 'Aina')", null],
];
$revele = function (array $jeu): bool {
    [$clients, $commandes] = $jeu;
    tables(
        'CREATE TABLE clients (id INT PRIMARY KEY, nom VARCHAR(50))',
        'CREATE TABLE commandes (id INT PRIMARY KEY, client_id INT, statut VARCHAR(20))',
        "INSERT INTO clients VALUES {$clients}",
        ...($commandes === null ? [] : ["INSERT INTO commandes VALUES {$commandes}"]),
    );

    return lire(code('35', 'contexte')) !== lire(code('35', 'correction'));
};
verifier('35', 'jeux de données qui montrent l’erreur', array_map($revele, $jeux), [false, false, false, true]);
verifier('35', 'client sans commande, correction', lire(code('35', 'correction')), [['Aina', 0]]);

// 38 : les doublons effacés.
$restants = function (string $sql) use ($db): array {
    tables(
        'CREATE TABLE clients (id INT PRIMARY KEY, email VARCHAR(50))',
        "INSERT INTO clients VALUES (1, 'aina@exemple.test'), (2, 'bruno@exemple.test'), (3, 'aina@exemple.test'), (4, 'aina@exemple.test')",
    );
    $db->query(rtrim($sql, ';'));

    return array_column(lire('SELECT id FROM clients ORDER BY id'), 0);
};
verifier('38', 'requête proposée, fiches restantes', $restants(code('38', 'contexte')), [2]);
verifier('38', 'correction, fiches restantes', $restants(code('38', 'correction')), [1, 2]);

echo "FIN\n";
exit(($GLOBALS['echecs'] ?? 0) === 0 ? 0 : 1);
