---
name: mode-econome
description: Workflow temporaire économe (forfait Claude Pro) - le modèle principal orchestre et garde le design, des sous-agents Claude moins coûteux exécutent (Haiku pour chercher et lancer, Sonnet pour coder) ; le modèle principal contrôle et fait la revue finale. Actif uniquement quand l'utilisateur tape /mode-econome, puis pour toute la session. Ne jamais l'activer de soi-même.
---

# Mode économe (le modèle principal orchestre, Haiku et Sonnet exécutent)

Actif pour toute la session une fois appelé. Hors de ce skill, le workflow
normal d'AGENTS.md s'applique sans changement. Codex n'est plus utilisé
(abonnement arrêté, 30/11/2026).

## Ce qui ne change pas (étapes obligatoires, dans l'ordre)

1. **Se comprendre** : quelques lignes de compréhension du brief, l'utilisateur corrige.
2. **Plan** : rubriques d'AGENTS.md §1, **toujours en texte court dans le chat**
   (jamais de carte ni de diaporama HTML), validé par un « oui » écrit.
3. **Implémentation** par lots, tests écrits avant le code et vus en échec.
4. **Tests** : Pest (PHP) / Vitest (calcul d'un outil) + test navigateur de
   la page touchée.
5. **Revue finale** indépendante + `securite-code` + `bonnes-pratiques`.
6. **verification-pre-push** (Pint, PHPStan, Pest, `npm run check`, build).

## Qui fait quoi

Le travail est confié par l'outil `Agent`, en passant le sous-agent du projet
et le modèle (`model`) indiqués.

| Travail | Qui | Sous-agent | Modèle |
|---|---|---|---|
| Compréhension, plan, décisions, arbitrages | Principal | — | — |
| Design (maquette, choix visuels, CSS nouveau, charte) | Principal | — | — |
| Exploration, recherche d'usages, résumé d'un écran ou d'un fichier long | Haiku | `explorateur` | `haiku` |
| Lancer les commandes (Pest, Vitest, PHPStan, Pint, `npm run check`, build) et rapporter la sortie brute | Haiku | `verificateur` | `haiku` |
| Mécanique sans logique : migration simple d'après un modèle, factory, seeder, renommage, texte d'article collé dans un seeder | Haiku | `implementeur-lot` | `haiku` |
| Code de logique (PHP, services, jobs, routes, Vue, calcul d'un outil), écriture des tests | Sonnet | `implementeur-lot` | `sonnet` |
| Intégration d'un design déjà décidé (classes Tailwind données) | Sonnet | `implementeur-lot` | `sonnet` |
| Tests navigateur, lecture du diff, revue finale, `securite-code`, verdict | Principal, toujours | — | — |

Choix du modèle : **Haiku** dès que la tâche se décrit sans jugement (chercher,
lancer, recopier un modèle donné) ; **Sonnet** dès qu'il faut écrire de la
logique ou un test. Haiku qui échoue ou rend un résultat bancal : relancer le
même brief avec Sonnet, pas avec le modèle principal. Le sous-agent `reviewer`
(Opus) n'est pas utilisé : la revue finale reste au modèle principal.

Par défaut, tout ce qui est mécanique part aux sous-agents ; le modèle principal
ne fait lui-même que penser, décider, relire et vérifier. Lots indépendants
(fichiers distincts) : sous-agents lancés en parallèle dans le même message.

## Sous-agent = simple exécutant

Le sous-agent exécute le brief à la lettre et rien d'autre :
- aucune décision de périmètre, d'architecture, de design ni de texte visible ;
- aucun ajout, refactor ou « amélioration » hors brief ;
- un doute ou un choix imprévu : il s'arrête et le signale dans son retour,
  sans trancher ;
- il ne juge pas son travail (« c'est bon », « prêt ») : il rend des faits
  (fichiers, commandes, sorties).
Ces quatre lignes sont recopiées dans chaque brief.

## Brief (obligatoire, autonome)

Le sous-agent ne voit pas la conversation. Chaque brief contient :
- le but en une phrase, en langage produit ;
- les fichiers à lire / modifier (chemins exacts, lignes si connues) ;
- le comportement attendu et le test qui doit passer (nom + commande) ;
- les règles à respecter : « lis AGENTS.md » + rappels clés du lot
  (texte utile en Blade et jamais généré par Vue, calcul d'outil dans un
  module pur, bundle admin jamais sur une page publique, pas de
  `$request->all()`, pas de nouvelle variable `.env` sans le dire) ;
- ce qu'il ne doit pas toucher ; ne jamais committer ni lancer de git mutant ;
- le bloc « simple exécutant » ci-dessus ;
- le format de retour : fichiers modifiés, commandes lancées et résultat, doutes.

Plus le modèle est petit, plus le brief est précis : pour Haiku, donner le
modèle à recopier (une migration, une factory ou un test voisin).

## Règle de confiance

Le sous-agent est l'**exécutant**, jamais le contrôleur. Le modèle principal
relit chaque diff produit avant de le garder, fait la revue finale et la
sécurité lui-même, et ne présente jamais l'avis d'un sous-agent comme une preuve.

## Tâche de design : partage du travail

- **Haiku avant** (`explorateur`) : lire l'écran réel et la charte, et rendre un
  résumé court (structure, classes Tailwind, composants existants, états existants).
- **Principal** : décide le visuel et écrit le cœur (structure HTML + CSS des
  éléments nouveaux, y compris l'aspect des états vide, erreur et chargement),
  avec une liste précise de ce qui reste.
- **Sonnet après** (`implementeur-lot`) : le reste mécanique sans aucun choix
  visuel (données, bascule entre états déjà dessinés,
  branchement, tests). Aucune couleur, aucun espacement, aucun texte
  visible inventé. Build lancé ensuite par Haiku (`verificateur`).
- **Principal** : relit le diff, vérifie dans le navigateur à 360 px et au bureau,
  corrige lui-même tout détail visuel.

## Économie côté modèle principal

- Lire le diff (`git diff`) et les extraits utiles, pas les fichiers entiers.
- Lire le retour du sous-agent, pas relire derrière lui les fichiers entiers.
- Rapport d'intervention : 10 lignes au plus (modifié / vérifié / non vérifié / risques / mini-recette).
- Rapport hebdo et fiche fonctionnalités : seulement en fin de mission, par ajout de bloc.
- Chat : 3 lignes au plus, comme d'habitude.

## Si un sous-agent échoue deux fois

Haiku → relancer avec Sonnet. Sonnet qui échoue deux fois : le dire en une ligne
et faire le lot soi-même, de façon ciblée.

## Activation, compact et arrêt

- **À l'appel** : créer le témoin `.claude/mode-econome.on` (exclu de Git) :
  `touch .claude/mode-econome.on`. Un hook `SessionStart` (compact / resume)
  de `.claude/settings.local.json` relit ce témoin et rappelle le mode après
  un compact, même si le résumé l'a oublié.
- Le témoin ne vaut que si `/mode-econome` a été tapé dans la session en cours.
- **`/mode-econome off`** : supprimer le témoin (`rm .claude/mode-econome.on`)
  et revenir au workflow normal d'AGENTS.md.
