# Problèmes détectés hors mission

Classement : P0 (bloquant, à traiter tout de suite) à P3 (à garder en tête).

## 2026-12-18 · P1 · Dépendances PHP avec failles connues

- **Où** : `composer.lock` (kit Laravel de départ).
- **Constat** : `composer audit` signale 33 avis de sécurité sur 8 paquets :
  `guzzlehttp/guzzle`, `symfony/error-handler`, `symfony/http-foundation`,
  `symfony/http-kernel`, `symfony/mailer`, `symfony/mime`, `symfony/routing`,
  `symfony/serializer` (dont plusieurs « high »).
- **Impact** : à corriger avant la mise en ligne ; sans risque en local.
- **Correction proposée** : `composer update "symfony/*" guzzlehttp/guzzle --with-all-dependencies`,
  puis `composer audit` et la suite de tests.

## 2026-12-19 · P3 · Une page locale a répondu une fois avec la configuration d'un autre projet

- **Où** : environnement local Laragon (Apache + PHP sous Windows), pas le code.
- **Constat** : pendant les tests navigateur de la refonte, `/outils/escalier?h=280`
  a répondu une seule fois « 400 Bad Request » avec une page d'erreur titrée
  « SymbioMail » (le nom d'un autre projet servi par le même Laragon). Rechargée
  aussitôt : 200, trois fois de suite avec curl et une fois dans le navigateur.
- **Impact** : aucun en production (un seul site par serveur). En local, une
  requête peut lire les variables d'environnement d'un autre site du même
  Apache (`.env` chargé par `putenv` dans un PHP multi-thread).
- **Correction proposée** : si ça se reproduit, `php artisan config:cache` dans
  chaque projet Laragon (la configuration ne lit alors plus l'environnement),
  ou servir pratiko avec `php artisan serve`.
- **Revu le 2026-12-22** : une réponse 400 isolée sur `pratiko.test` (un brouillon qui
  devait répondre 404), puis 15 essais corrects sur 15. Page d'erreur non capturée :
  cause probable, pas prouvée.
- **Reproduit le 2026-12-22** (vérification du nouveau style) : 14 pages chargées en même
  temps à 360 px ont donné plusieurs réponses 400 et une réponse 500 ; une par une, 2 pages
  sur 14. Le journal montre `no such table: settings (Connection: sqlite)` : la requête
  n'a pas lu le `.env` de pratiko (MySQL). Priorité relevée à **P2** en local, toujours
  sans effet en production. Piste : `Env::disablePutenv()` dans `bootstrap/app.php`, avec un test.

## 2026-12-22 · P3 · Description Google avec des codes à la place des apostrophes

- **Où** : `app/Http/Controllers/Site/BlogController.php:53` et `PageController.php:24`.
- **Constat** : sans description SEO, la description est tirée du texte par `strip_tags`
  sans décoder : « l'argent » devient `l&amp;#039;argent` dans la balise.
- **Correction proposée** : utiliser `App\Support\HtmlText::excerpt()`, déjà en place sur
  l'accueil et les guides.

## 2026-12-22 · P2 · La page de l'outil escalier cite mal Blondel

- **Où** : `database/seeders/ToolSeeder.php:48` et le texte de l'outil en base ;
  même date à préciser dans `resources/js/tools/escalier/calcul.ts:7`.
- **Constat** : la page dit que Blondel a observé un pas d'environ 63 cm. Son
  texte dit « deux pieds », soit 24 pouces, donc environ 65 cm (pied du roi de
  32,48 cm) : François Blondel, *Cours d'architecture*, livre III, chapitre XIV,
  p. 692-693, <https://archive.org/details/coursdarchitectu00blon>. Les 60 à
  64 cm sont un repère actuel, pas le chiffre de Blondel.
- **Impact** : erreur historique sur une page publique ; le calcul de l'outil
  n'est pas touché.
- **Correction proposée** : « François Blondel comptait un pas de 24 pouces,
  environ 65 cm. Aujourd'hui, on vise plutôt 60 à 64 cm. », avec le lien.

## 2026-12-25 · P3 · Double envoi du formulaire d'inscription aux e-mails

- **Où** : `app/Services/NewsletterSubscriptions.php`, `subscribe()`.
- **Constat** : `firstOrNew` puis `save`. Deux envois simultanés d'une adresse neuve
  se heurtent à l'unicité, et le second affiche une erreur 500.
- **Correction proposée** : `firstOrCreate`, comme dans `MemberLogin::sendLink()`.

## 2026-12-25 · P3 · Délai des inscriptions non confirmées absent de la Confidentialité

- **Où** : `database/seeders/PageSeeder.php`, section « La liste d'e-mails ».
- **Constat** : une inscription jamais confirmée est effacée au bout de 30 jours
  (`Subscriber::UNCONFIRMED_RETENTION_DAYS`), mais la page ne le dit pas.
- **Correction proposée** : ajouter la phrase dans la page.
