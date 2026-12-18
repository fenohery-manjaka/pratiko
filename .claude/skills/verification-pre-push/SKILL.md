---
name: verification-pre-push
description: Protocole automatique de vérification après toute modification de code dans pratiko, avant d'annoncer qu'elle est terminée ou prête, et pour « c'est prêt ? », « commit », « push ». Lance Pint, PHPStan, Pest, le contrôle du front et le build sur le lot, délègue le contrôle mécanique et la revue indépendante aux sous-agents quand le runtime le permet, et produit le verdict. Couvre aussi les tests par risque (« quels tests faut-il faire ? », « teste ce changement ») et la vérification avant livraison (« vérifie avant de rendre », « dernier contrôle »). Ne migre pas une vraie base et ne commit ni ne push jamais sans demande.
---

# Protocole post-code pratiko

## Rôle

Ce protocole orchestre le contrôle final d'une modification de pratiko. Il
complète les skills spécialisés ; il ne les remplace pas.

Il s'applique après une modification de code ou de configuration, avant
d'annoncer que le travail est terminé. Une tâche sans modification de code ne
déclenche pas les contrôles applicatifs.

## Règle zéro

Ne pas annoncer « terminé », « corrigé » ou « prêt » tant que le périmètre,
les vérifications pertinentes et les éléments non vérifiés n'ont pas été
établis.

Une vérification qui échoue sur une ligne écrite dans le lot se corrige dans
ce lot. Un échec sur du code hors lot se signale avec son fichier et son
impact, sans correction d'office.

## Étape 1 — Délimiter le changement

1. Lire `AGENTS.md` et les règles qui couvrent les fichiers concernés.
2. Examiner `git status --short`, `git diff --stat` et `git diff --check`
   (tant que le dépôt n'est pas sous Git : la liste des fichiers créés ou
   modifiés par la session).
3. Inclure les fichiers non suivis créés par la session ; ne pas les
   confondre avec ceux déjà présents.
4. Un dépôt sale n'est pas une raison pour restaurer, supprimer ou écraser
   des changements.

Ne jamais lancer ici `git reset`, `git checkout`, `git restore`, une
suppression, un commit ou un push.

## Étape 2 — Contrôles mécaniques

Depuis la racine du dépôt :

| Contrôle | Commande | Quand |
| --- | --- | --- |
| Style PHP | `vendor/bin/pint --dirty --format agent` | un fichier PHP touché |
| Analyse statique | `vendor/bin/phpstan analyse` | un fichier PHP touché |
| Tests PHP ciblés | `php artisan test --compact <fichier ou --filter=…>` | toujours si du PHP change |
| Front (lint + format) | `npm run check` | un fichier JS, TS ou Vue touché |
| Types Vue | `npm run types:check` | un fichier TS ou Vue touché |
| Tests du calcul d'un outil | `npx vitest run <fichier>` | un module de calcul touché (dès que Vitest est installé) |
| Build | `npm run build` | un fichier du front ou une page Blade qui charge un bundle |

En fin de mission, sur le diff complet : `composer ci:check` (le même
contrôle que la CI GitHub).

Signaler sans bloquer, mais dans le compte rendu : tout nouveau `{!! !!}`,
`v-html`, `env()` hors de `config/`, `$request->all()`.

## Étape 3 — Preuves complémentaires (tests par risque)

| Zone modifiée | Contrôle complémentaire |
| --- | --- |
| Page publique Blade | Ouvrir la page : un seul `<h1>`, `<title>`, description, canonical, JSON-LD valide ; aucun bundle admin chargé ; rendu à 360 px. |
| Outil (composant Vue + calcul) | Cas vérifiés à la main du cahier des charges ; lien de partage (`?h=…`) qui recharge les mêmes valeurs ; aucun appel réseau sauf le compteur. |
| Admin (Inertia) | Parcours créer → modifier → publier ; refus pour un rôle sans droit (test Pest de la Policy). |
| Slug, publication, sitemap | Redirection 301 créée, sitemap et cache de page à jour. |
| Migration | `php artisan migrate` sur la base locale SQLite seulement, puis `migrate:rollback` qui marche. Jamais sur une vraie base sans demande. |
| Skill ou documentation | Frontmatter, références de fichiers, diff Markdown. Pas de contrôle Laravel/Vite. |

## Étape 4 — Déléguer les contrôles

Sous Claude Code, les sous-agents de `.claude/agents/` exécutent ces contrôles
dans un contexte séparé et moins coûteux. Leur transmettre la liste des
fichiers du lot, jamais les justifications de l'implémenteur.

1. `verificateur` (modèle économique) : étape 2, retraits par rapport à la
   version précédente, fichiers inattendus. Dès qu'un fichier applicatif est
   touché.
2. `reviewer` (modèle fort, contexte indépendant) : bugs, cas limites,
   sécurité. Pour toute modification significative ; lui donner la demande,
   le plan validé et les fichiers.
3. Sécurité : `securite-code` sur les fichiers du lot, **à chaque
   vérification** dès qu'un fichier applicatif est touché (dans le `reviewer`
   s'il est lancé, sinon dans le contexte courant).
4. Bonnes pratiques : `bonnes-pratiques` sur le diff du lot, **à chaque
   vérification**. Un 🔴 est bloquant.

Sans sous-agents disponibles, appliquer « Review du diff Git » et « Vérifier
les régressions » (`review`) puis « Vérification avant livraison » dans le
contexte courant.

Cadence : une fois en fin de mission sur le diff complet. Après un lot
intermédiaire, seulement s'il touche la sécurité, les droits, la publication
ou le consentement publicitaire.

## Étape 5 — Vérifier le parcours dans le navigateur

Pour une modification visible (page, outil, formulaire, admin), l'agent teste
lui-même le parcours, sans attendre de demande, sur l'adresse locale
(`http://pratiko.test` sous Laragon, sinon `APP_URL`) :

- cas nominal, champ vide, valeur hors bornes, erreur du serveur ;
- largeurs 360 px et bureau ;
- cache vidé (`php artisan optimize:clear`) après une modification de Blade
  ou de configuration ;
- ce qui n'a pas pu être testé, noté explicitement (envoi d'e-mail réel,
  bannière de consentement depuis l'Europe, AdSense).

## Étape 6 — Produire le verdict

Compte rendu court :

- **modifié** : fichiers et changement ;
- **comportements** : chaque comportement validé → sa preuve (test vu rouge
  puis vert, ou test navigateur). Un comportement sans preuve donne au mieux
  `READY_WITH_RISKS` ;
- **vérifié** : commandes réellement lancées avec `PASS` / `FAIL` / `NOT RUN`,
  et tests navigateur faits ;
- **non vérifié** et **risques**, avec `fichier:ligne` lorsque possible ;
- verdict : `READY`, `READY_WITH_RISKS` ou `NOT_READY`.

`NOT_READY` interdit d'annoncer la fin du travail. Dans le chat : 3 lignes au
plus (feu 🟢🟠🔴, ce qui marche, ce qui n'est pas prouvé).

Problème hors mission repéré : `docs/problemes-detectes.md`, classé P0 à P3.

## Git

Commit ou push uniquement sur demande. Message : une phrase en anglais,
`type(scope): …`, sans aucune co-signature d'agent. Fichiers ajoutés un par
un, tests du lot compris, jamais `.env`, `public/hot` ni fichiers temporaires.
`public/build/` n'est pas commité (il est construit au déploiement).

## Étapes détaillées

### Tests par risque

1. Identifier les comportements réellement susceptibles d'être affectés.
2. Rechercher les tests existants les plus proches.
3. Choisir le niveau pertinent : syntaxe, unit, feature, build, test navigateur.
4. Exécuter les vérifications disponibles.
5. Distinguer explicitement : testé et réussi, testé et échoué, non testable
   dans l'environnement courant.

Un comportement nouveau ou corrigé n'est prouvé que par un test vu en échec
avant le code puis au vert après. Un test écrit après coup et jamais vu rouge
se signale « non prouvé en échec ».

Éviter les suites entières sans rapport avec le changement quand une
validation ciblée apporte une meilleure preuve.

### Vérification avant livraison

1. Délimiter les fichiers réellement modifiés.
2. Vérifier l'absence de changements accidentels.
3. Vérifier que les tests annoncés ont réellement été exécutés.
4. Vérifier les erreurs de build et de lint pertinentes.
5. Vérifier les régressions connues.
6. Relire le diff final.
7. Lister explicitement ce qui n'a pas pu être vérifié.

Retourner `READY`, `READY_WITH_RISKS` ou `NOT_READY`.
