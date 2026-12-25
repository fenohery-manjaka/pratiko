<?php

/*
 * Exécute les défis Laravel. PREUVES_PORT : un serveur MySQL jetable.
 * Rien ne touche la base du projet : la seule connexion est celle des preuves.
 */

use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\Concerns\InteractsWithAuthentication;
use Illuminate\Foundation\Testing\Concerns\MakesHttpRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\TextUI\Configuration\Builder;
use Preuves\Article;
use Preuves\Banque;
use Preuves\Commande;
use Preuves\Facture;
use Preuves\Produit;
use Preuves\User;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\RawMessage;

// Une mémoire épuisée arrête PHP net : le message ne se lit qu'à la fin, avant que Laravel l'efface.
register_shutdown_function(function (): void {
    echo str_contains(error_get_last()['message'] ?? '', 'Allowed memory size') ? 'mémoire épuisée' : '';
});

require __DIR__.'/commun.php';

app()->instance('env', 'testing'); // Pas de jeton de formulaire à fournir.
config([
    'database.default' => 'preuves',
    'database.connections' => ['preuves' => [
        ...config('database.connections.mysql'),
        'url' => null, 'host' => '127.0.0.1', 'port' => port('PREUVES_PORT'),
        'database' => 'preuves_defis', 'username' => 'root', 'password' => '',
    ]],
    'queue.default' => 'database',
    'queue.connections.database' => ['driver' => 'database', 'connection' => 'preuves', 'table' => 'jobs', 'queue' => 'default', 'retry_after' => 90],
    'queue.failed.driver' => 'null',
    'session.driver' => 'array', 'cache.default' => 'array', 'mail.default' => 'array', 'logging.default' => 'null',
]);

const NOMS = <<<'PHP'
use Illuminate\Http\Request; use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Cache; use Illuminate\Support\Facades\DB; use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail; use Illuminate\Support\Facades\Route;
use Preuves\Article; use Preuves\Banque; use Preuves\Client; use Preuves\Commande; use Preuves\CommandePayee;
use Preuves\Facture; use Preuves\Produit; use Preuves\Recu; use Preuves\User;
PHP;

eval(<<<'PHP'
namespace Preuves;
use Illuminate\Database\Eloquent\Model;
class Base extends Model { public $timestamps = false; protected $guarded = []; }
class Article extends Base {}
class Client extends Base {}
class Facture extends Base {}
class Produit extends Base {}
class Commande extends Base {
    public function client() { return $this->belongsTo(Client::class); }
    public function produit() { return $this->belongsTo(Produit::class); }
}
class User extends \Illuminate\Foundation\Auth\User {
    public $timestamps = false; protected $guarded = [];
    public function factures() { return $this->hasMany(Facture::class); }
}
class CommandePayee extends \Illuminate\Mail\Mailable {
    public function __construct(public Commande $commande) {}
    public function build() { return $this->html('ok'); }
}
class Recu extends CommandePayee {}
class Banque {
    public static int $debits = 0;
    public function debiter($carte, $total, ?string $cle = null): void { self::$debits++; }
}
PHP);

/** Une classe faite avec le code d'une fiche, dans son propre espace de noms. */
function classe(string $nom, string $corps, string $suite = '', string $noms = ''): string
{
    static $version = 0;
    $espace = 'Preuves\\V'.(++$version);
    eval("namespace {$espace}; ".NOMS." {$noms} class {$nom} {$suite} { {$corps} }");

    return "{$espace}\\{$nom}";
}

/** Exécute quelques lignes d'une fiche avec ses variables. */
function lignes(string $code, array $variables = [], ?object $objet = null): mixed
{
    return (function () use ($code, $variables): mixed {
        extract($variables);

        return eval(NOMS." {$code}");
    })->call($objet ?? new class {});
}

$retraitSansTransaction = <<<'PHP'
public function reserver(int $id): bool
{
    $produit = Produit::lockForUpdate()->findOrFail($id);
    if ($produit->stock < 1) { return false; }
    $produit->decrement('stock');
    return true;
}
PHP;

$concurrents = [
    '08-transaction' => fn (): string => code('08', 'correction'),
    '08-sans-transaction' => fn (): string => $retraitSansTransaction,
    '10-propose' => fn (): string => code('10', 'etape0'),
    '10-lisible' => fn (): string => code('10', 'explication'),
    '26-origine' => fn (): string => code('26', 'contexte'),
    '26-transaction' => fn (): string => code('26', 'etape0.choix0'),
    '26-increment' => fn (): string => code('26', 'etape0.choix1'),
    '26-relecture' => fn (): string => code('26', 'etape0.choix2'),
];

/*
 * Un des 8 processus : il répète l'action aux mêmes instants que les autres.
 */
if (($argv[1] ?? '') === 'concurrent') {
    [, , $cas, $depart] = $argv;
    $objet = new (classe('Essai', $concurrents[$cas]()));
    DB::select('SELECT 1');
    $reussis = 0;

    for ($id = 1; $id <= 100; $id++) {
        time_sleep_until(max((float) $depart + $id * 0.01, microtime(true) + 0.0001));

        if (str_starts_with($cas, '26')) {
            $objet->compter(Article::query()->findOrFail(1));
        } else {
            $reussis += $objet->reserver($id, 1) ? 1 : 0;
        }
    }

    exit((string) $reussis);
}

if (($argv[1] ?? '') === 'exporter') {
    $source = $argv[2] === 'correction' ? code('37', 'correction') : code('37', 'contexte');
    (new (classe('Export', $source)))->exporter($argv[3]);
    exit('fini');
}

/** @return array{0: int, 1: list<string>} Code de sortie cumulé et sorties. */
function lancer(array $commandes): array
{
    $processus = $sorties = [];

    foreach ($commandes as $i => $arguments) {
        $processus[$i] = proc_open([PHP_BINARY, ...$arguments], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $tuyaux);
        $sorties[$i] = $tuyaux;
    }

    $textes = array_map(fn (array $t): string => stream_get_contents($t[1]).stream_get_contents($t[2]), $sorties);

    return [array_sum(array_map(proc_close(...), $processus)), $textes];
}

function ruee(string $cas): int
{
    DB::table('produits')->truncate();
    DB::table('produits')->insert(array_fill(0, 100, ['stock' => 1]));
    DB::table('articles')->truncate();
    DB::table('articles')->insert(['vues' => 0]);
    $depart = (string) (microtime(true) + 3);
    [$code, $sorties] = lancer(array_fill(0, 8, [__FILE__, 'concurrent', $cas, $depart]));

    if ($code !== 0 || array_filter($sorties, is_numeric(...)) !== $sorties) {
        exit('ÉCHEC '.substr($cas, 0, 2).' | '.implode("\n", $sorties)."\n");
    }

    return str_starts_with($cas, '26') ? (int) DB::table('articles')->value('vues') : (int) array_sum($sorties);
}

Schema::dropAllTables();
Schema::create('users', function (Blueprint $t): void {
    $t->id();
    $t->string('name')->default('');
    $t->string('email')->default('');
    $t->boolean('is_admin')->default(false);
});
Schema::create('factures', function (Blueprint $t): void {
    $t->id();
    $t->foreignId('user_id');
    $t->integer('total')->default(0);
});
Schema::create('clients', function (Blueprint $t): void {
    $t->id();
    $t->string('nom');
    $t->string('email')->default('');
});
// Un stock négatif est interdit par la base, comme le dit la fiche 03.
Schema::create('produits', function (Blueprint $t): void {
    $t->id();
    $t->integer('stock');
});
Schema::create('commandes', function (Blueprint $t): void {
    $t->id();
    $t->foreignId('client_id')->default(0);
    $t->foreignId('produit_id')->default(0);
    $t->string('statut')->default('en attente');
    $t->string('email')->default('client@exemple.test');
    $t->string('carte')->default('test');
    $t->integer('total')->default(10);
    $t->dateTime('payee_le')->nullable();
});
Schema::create('articles', function (Blueprint $t): void {
    $t->id();
    $t->integer('vues');
});
Schema::create('tarifs', function (Blueprint $t): void {
    $t->id();
    $t->string('nom');
    $t->integer('prix');
});
// Le site y cherche une redirection avant de répondre 404.
Schema::create('redirects', function (Blueprint $t): void {
    $t->id();
    $t->string('from_path');
    $t->string('to_path');
});
Schema::create('jobs', function (Blueprint $t): void {
    $t->id();
    $t->string('queue')->index();
    $t->longText('payload');
    $t->unsignedSmallInteger('attempts');
    $t->unsignedInteger('reserved_at')->nullable();
    $t->unsignedInteger('available_at');
    $t->unsignedInteger('created_at');
});

DB::table('users')->insert([
    ['id' => 10, 'name' => 'Aina', 'email' => 'aina@exemple.test'],
    ['id' => 20, 'name' => 'Bruno', 'email' => 'bruno@exemple.test'],
]);
DB::table('factures')->insert([['id' => 1, 'user_id' => 10], ['id' => 2, 'user_id' => 20]]);
$user = fn (int $id): User => User::query()->findOrFail($id);

$vues = sys_get_temp_dir().'/preuves-defis-vues';
@mkdir($vues.'/factures', recursive: true);
file_put_contents($vues.'/factures/show.blade.php', 'Facture {{ $facture->id }}');
file_put_contents($vues.'/tableau.blade.php', '{{ $factures }}');
view()->addLocation($vues);
config(['view.paths' => [$vues]]); // Sans les pages d'erreur du site, qui ont besoin de ses routes.

/** Remplace toutes les routes du site par celles de la fiche. */
function routes(string $routes, string $controleur): void
{
    $collection = new RouteCollection;
    Route::setRoutes($collection);
    Route::get('/connexion', fn () => '')->name('login');
    Route::middleware('web')->group(fn () => eval(
        'use Illuminate\Support\Facades\Route; use '.$controleur.' as '.class_basename($controleur).'; '.$routes
    ));
    $collection->refreshNameLookups();
    app('url')->setRoutes($collection);
}

function repondre(string $methode, string $chemin, array $champs = [], bool $json = false): int
{
    $requete = Request::create($chemin, $methode, $champs, server: $json ? ['HTTP_ACCEPT' => 'application/json'] : []);

    return app(HttpKernel::class)->handle($requete)->getStatusCode();
}

function connecter(?User $user): void
{
    $user === null ? Auth::guard()->forgetUser() : Auth::guard()->setUser($user);
}

// 03 : l'e-mail parti trop tôt.
DB::statement('ALTER TABLE produits MODIFY stock INT UNSIGNED NOT NULL');
$payer = function (string $code, int $stock): array {
    $produit = Produit::query()->create(['stock' => $stock]);
    $commande = Commande::query()->create(['produit_id' => $produit->id, 'statut' => 'en attente'])->fresh();
    $messages = Mail::mailer('array')->getSymfonyTransport();
    $messages->flush();

    try {
        lignes($code, ['commande' => $commande]);
    } catch (QueryException) {
        // C'est l'erreur de stock annoncée par la fiche.
    }

    return [$commande->fresh()->statut, $messages->messages()->count()];
};
verifier('03', 'code proposé, stock à 0 (statut, e-mails)', $payer(code('03', 'etape0'), 0), ['en attente', 1]);
verifier('03', 'correction, stock à 0', $payer(code('03', 'correction'), 0), ['en attente', 0]);
verifier('03', 'correction, avec du stock', $payer(code('03', 'correction'), 5), ['payée', 1]);
DB::statement('ALTER TABLE produits MODIFY stock INT NOT NULL');

// 07 : le trajet d'une requête.
$requete = classe('FactureRequest', code('07', 'correction'), 'extends \Illuminate\Foundation\Http\FormRequest');
routes(code('07', 'etape0'), classe('FactureController', code('07', 'etape0', 1), '', "use {$requete};"));
connecter(null);
verifier('07', 'sans connexion, facture inconnue', repondre('PUT', '/factures/999'), 302);
connecter($user(10));
verifier('07', 'connecté, facture inconnue', repondre('PUT', '/factures/999', [], true), 404);
verifier('07', 'facture d’un autre, champ faux', repondre('PUT', '/factures/2', ['total' => 'x'], true), 403);
verifier('07', 'sa facture, champ faux', repondre('PUT', '/factures/1', ['total' => 'x'], true), 422);
verifier('07', 'sa facture, champ juste', [repondre('PUT', '/factures/1', ['total' => 50], true), Facture::query()->find(1)->total], [302, 50]);

// 09 : la facture du voisin. 33 : le test qui voit la fuite.
Gate::policy(Facture::class, classe('FacturePolicy', code('09', 'correction')));
$factures = [
    'proposé' => classe('FactureController', code('09', 'etape0', 1)),
    'corrigé' => classe('FactureController', code('09', 'correction', 1)),
];
(new Builder)->build([]);
$testeur = new class(app())
{
    use InteractsWithAuthentication, MakesHttpRequests;

    public function __construct(protected $app) {}
};
$passent = function () use ($testeur, $user): array {
    return array_map(function (int $i) use ($testeur, $user): bool {
        connecter(null);

        try {
            lignes(code('33', "etape0.choix{$i}"), [
                'aina' => $user(10), 'bruno' => $user(20),
                'factureAina' => Facture::query()->find(1), 'factureBruno' => Facture::query()->find(2),
            ], $testeur);

            return true;
        } catch (AssertionFailedError) {
            return false;
        }
    }, [0, 1, 2, 3]);
};

routes(code('09', 'etape0'), $factures['proposé']);
connecter(null);
verifier('09', 'visiteur non connecté', repondre('GET', '/factures/1'), 302);
connecter($user(10));
verifier('09', 'code proposé (sa facture, celle d’un autre)', [repondre('GET', '/factures/1'), repondre('GET', '/factures/2')], [200, 200]);
verifier('33', 'même contrôleur que la fiche 09', code('33', 'contexte'), code('09', 'etape0', 1));
verifier('33', 'code proposé, tests qui passent', $passent(), [true, true, false, true]);
routes(code('09', 'etape0'), $factures['corrigé']);
connecter($user(10));
verifier('09', 'correction (sa facture, celle d’un autre)', [repondre('GET', '/factures/1'), repondre('GET', '/factures/2')], [200, 403]);
verifier('33', 'avec le contrôle d’accès, tests qui passent', $passent(), [true, true, true, true]);

// 14 : la liste qui rame.
DB::table('clients')->insert(array_map(fn (int $i): array => ['nom' => "Client {$i}"], range(1, 50)));
DB::table('commandes')->truncate();
DB::table('commandes')->insert(array_map(fn (int $i): array => ['client_id' => $i], range(1, 50)));
$compter = function (string $code): array {
    DB::flushQueryLog();
    DB::enableQueryLog();
    $resultat = (new (classe('Liste', $code)))->dernieres();
    DB::disableQueryLog();

    return [count(DB::getQueryLog()), $resultat];
};
[$avant, $liste] = $compter(code('14', 'etape0'));
[$apres, $memeListe] = $compter(code('14', 'correction'));
verifier('14', 'requêtes, code proposé puis correction', [$avant, $apres], [51, 2]);
verifier('14', 'même résultat, 50 commandes', $liste === $memeListe && count($liste) === 50, true);

// 19 : les chiffres d'un autre.
$tableau = function (string $code) use ($user): array {
    DB::table('factures')->where('id', '>', 2)->delete();
    DB::table('factures')->insert([...array_fill(0, 11, ['user_id' => 20]), ...array_fill(0, 2, ['user_id' => 10])]);
    Cache::flush();
    $page = new (classe('Tableau', $code));

    return array_map(function (int $id) use ($page, $user): int {
        connecter($user($id));

        return $page->index()->getData()['factures'];
    }, [20, 10]);
};
verifier('19', 'code proposé (client de 12 factures, cliente de 3)', $tableau(code('19', 'etape0')), [12, 12]);
verifier('19', 'correction', $tableau(code('19', 'correction')), [12, 3]);
verifier('19', 'les deux étapes montrent le même code', code('19', 'etape1'), code('19', 'etape0'));

// 20 : débité trois fois.
Mail::extend('panne', fn (): TransportInterface => new class implements TransportInterface
{
    public function send(RawMessage $message, ?Envelope $envelope = null): ?SentMessage
    {
        throw new RuntimeException('serveur d’e-mails en panne');
    }

    public function __toString(): string
    {
        return 'panne';
    }
});
config(['mail.mailers.panne' => ['transport' => 'panne']]);
$debits = function (string $code): array {
    config(['mail.default' => 'panne']);
    Banque::$debits = 0;
    DB::table('jobs')->truncate();
    $commande = Commande::query()->create();
    $travail = classe('PayerCommande', 'use \Illuminate\Foundation\Queue\Queueable; public function __construct(public Commande $commande) {} '.$code, 'implements \Illuminate\Contracts\Queue\ShouldQueue');
    dispatch(new $travail($commande->fresh()));
    Artisan::call('queue:work', ['connection' => 'database', '--stop-when-empty' => true, '--sleep' => 0, '--tries' => 3]);
    config(['mail.default' => 'array']);

    return [Banque::$debits, $commande->fresh()->payee_le !== null];
};
verifier('20', 'code proposé (débits, payée)', $debits(code('20', 'etape0')), [3, true]);
verifier('20', 'correction', $debits(code('20', 'correction')), [1, true]);

// 21 : le profil trop ouvert.
Gate::policy(User::class, classe('ProfilPolicy', 'public function update(User $auth, User $user): bool { return $auth->is($user); }'));
$profil = function (string $code) use ($user): array {
    DB::table('users')->where('id', 20)->update(['name' => 'Bruno']);
    DB::table('users')->update(['is_admin' => false]);
    routes("Route::put('/profils/{user}', [ProfilController::class, 'update'])->middleware('auth');", classe('ProfilController', $code));
    connecter($user(10));
    $reponse = repondre('PUT', '/profils/20', ['name' => 'Pirate'], true);
    repondre('PUT', '/profils/10', ['name' => 'Aina', 'is_admin' => 1], true);

    return [$reponse, $user(20)->name, (bool) $user(10)->is_admin];
};
$diff = code('21', 'etape0');
verifier('21', 'après la modification (réponse, nom du client 20, administrateur)', $profil(version($diff, '+')), [302, 'Pirate', true]);
verifier('21', 'avant la modification', $profil(version($diff, '-')), [403, 'Bruno', false]);
verifier('21', 'correction', $profil(code('21', 'correction')), [403, 'Bruno', false]);

// 29 : l'adresse déjà prise.
$accepte = function (string $morceau, string $email) use ($user): bool {
    $request = Request::create('/profil', 'PUT', ['email' => $email, 'id' => 20]);
    $request->setUserResolver(fn () => $user(10));

    try {
        lignes(str_replace('/* ici */', $morceau, code('29', 'etape0')), ['request' => $request]);

        return true;
    } catch (ValidationException) {
        return false;
    }
};
$adresses = fn (int $choix): array => array_map(
    fn (string $email): bool => $accepte(code('29', "etape0.choix{$choix}"), $email),
    ['aina@exemple.test', 'bruno@exemple.test', 'neuve@exemple.test'],
);
verifier('29', 'bonne réponse (la sienne, celle d’un autre, une neuve)', $adresses(0), [true, false, true]);
verifier('29', 'unique:users', $adresses(1), [false, false, true]);
verifier('29', 'id du formulaire', $adresses(2), [false, true, true]);
verifier('29', 'exists:users', $adresses(3), [true, true, false]);

// 40 : l'ancien tarif.
$prixAffiche = function (string $modele): array {
    DB::table('tarifs')->truncate();
    Cache::flush();
    $tarif = classe('Tarif', "protected \$table = 'tarifs'; {$modele}", 'extends \Preuves\Base');
    $page = new (classe('Page', code('40', 'contexte'), '', "use {$tarif};"));
    $ligne = $tarif::query()->create(['nom' => 'Pro', 'prix' => 10]);
    $avant = $page->tarifs()['Pro'];
    $ligne->update(['prix' => 15]);

    return [$avant, $page->tarifs()['Pro']];
};
verifier('40', 'code proposé (prix avant, après le changement)', $prixAffiche(''), [10, 10]);
verifier('40', 'correction', $prixAffiche(code('40', 'correction')), [10, 15]);

// 37 : l'export trop lourd.
DB::table('clients')->truncate();
DB::statement("INSERT INTO clients (nom, email) SELECT CONCAT('Client ', n), CONCAT('client', n, '@exemple.test') FROM (
    WITH RECURSIVE dix AS (SELECT 0 AS c UNION ALL SELECT c + 1 FROM dix WHERE c < 9)
    SELECT a.c + 10 * b.c + 100 * d.c + 1000 * e.c + 10000 * f.c AS n FROM dix a, dix b, dix d, dix e, dix f) AS nombres");
$fichiers = ['propose' => tempnam(sys_get_temp_dir(), 'csv'), 'correction' => tempnam(sys_get_temp_dir(), 'csv')];
$exporter = function (string $version) use ($fichiers): array {
    [, [$sortie]] = lancer([['-d', 'memory_limit=128M', __FILE__, 'exporter', $version, $fichiers[$version]]]);

    return [$sortie, count(file($fichiers[$version]))];
};
verifier('37', 'code proposé, 100 000 clients et 128 Mo', $exporter('propose'), ['mémoire épuisée', 0]);
verifier('37', 'correction', $exporter('correction'), ['fini', 100000]);
array_map(unlink(...), $fichiers);

// 08, 10 et 26 : 8 processus à la fois.
verifier('08', 'verrou dans une transaction, réservations pour 100 articles', ruee('08-transaction'), 100);
$n = ruee('08-sans-transaction');
verifier('08', "même verrou sans transaction, survente ({$n} réservations)", $n > 100, true);
verifier('10', 'code proposé, réservations pour 100 articles', ruee('10-propose'), 100);
$n = ruee('10-lisible');
verifier('10', "version « plus lisible », survente ({$n} réservations)", $n > 100, true);
verifier('26', 'increment, vues comptées sur 800', ruee('26-increment'), 800);

foreach (['origine', 'transaction', 'relecture'] as $cas) {
    $n = ruee("26-{$cas}");
    verifier('26', "{$cas}, vues perdues ({$n} comptées sur 800)", $n < 800, true);
}

echo "FIN\n";
exit(($GLOBALS['echecs'] ?? 0) === 0 ? 0 : 1);
