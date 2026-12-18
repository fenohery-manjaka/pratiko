---
name: planning
description: Produit un plan technique détaillé pour une demande déjà comprise et validée. Utiliser pour « fais le plan », « prépare l'implémentation », « comment on va développer ça ? ». Couvre aussi, dans ses sections : comprendre le projet, explorer le code (« explore cette fonctionnalité », « trouve où c'est géré »), rechercher l'existant (« vérifie si ça existe déjà », « ne duplique pas »), analyser l'impact (« qu'est-ce que ça risque de casser ? ») et challenger un plan (« challenge ce plan », « trouve les failles »). Doit s'arrêter après le plan et ne jamais lancer l'implémentation automatiquement.
---

# Planning technique

## Précondition

La demande doit déjà être suffisamment comprise. Si ce n'est pas le cas, signaler que l'analyse fonctionnelle manque au lieu d'inventer le besoin.

## Orchestration

1. Si le contexte projet n'est pas déjà chargé, lire et appliquer la section « Comprendre le projet » ci-dessous.
2. Pour localiser les mécanismes concernés, lire et appliquer la section « Explorer le codebase » ci-dessous.
3. Pour éviter les duplications, lire et appliquer la section « Rechercher l'existant » ci-dessous.
4. Pour les changements non triviaux, lire et appliquer la section « Analyse d'impact » ci-dessous.
5. Construire un plan ordonné et testable.
6. Avant de rendre le résultat, lire et appliquer la section « Challenger un plan » ci-dessous.

## Format du plan

Commencer par **les comportements attendus** : 5 au plus, « quand… alors… »,
en langage produit, cas d'erreur compris. C'est ce que l'utilisateur valide.
Chacun indique sa preuve prévue : test Pest, test Vitest (calcul d'un
outil), ou test navigateur (rendu visuel, service externe réel).

Puis, pour chaque étape :
- objectif,
- fichiers/zones concernées,
- mécanisme prévu,
- dépendances,
- risques,
- comportements couverts.

## Présentation : d'abord le problème depuis zéro (validé le 26/10)

Prime sur tout ce qui suit. Rubriques, dans l'ordre (AGENTS.md §1) :
1. le problème (qui, où, ce qui se passe, la conséquence) ;
2. ce que je propose (avant → après) ;
3. je touche ;
4. bonnes pratiques (skill `bonnes-pratiques`, une ligne par point de la grille) ;
5. base de données ;
6. je ne touche pas ;
7. tu sauras que c'est fait ;
8. ce que j'attends de toi : « oui », ou ce qu'il faut changer.

Aucun bouton, aucun jargon. Forfait : `grep -o '"organizationType": *"[a-z_]*"' ~/.claude.json`.
- `claude_max` : carte HTML locale (modèle
  `C:/laragon/www/symbiomail/documentation/permis/2026-10-26-bandeau-cookies.html` (dans le dépôt symbiomail ; en reprendre la forme, pas le contenu)), ou diaporama
  ci-dessous pour 3 lots ou plus.
- Sinon : les mêmes rubriques en texte court dans le chat.

## Gros chantier : le diaporama (validé le 23/10)

Jamais dans un document à lire, jamais dans le texte d'`AskUserQuestion`.
**Jamais en ligne** : aucun Artifact claude.ai ni autre publication web
(consigne de Fenohery du 23/10/2026, tout reste en local). Deux formats,
selon la taille :

**Gros chantier (3 lots ou plus) : un diaporama HTML local**, fichier autonome
(styles, scripts et images intégrés) dans `documentation/plans/<date>-<sujet>.html`,
navigation flèches et clavier, modèle « fil conducteur » décrit ci-dessous.
Sous Claude, le montrer avec `SendUserFile` (affichage `render`).
- Charte : fond bleu nuit `#06142E` (couverture, architecture, validation) ou
  clair `#F5F7FB` (lots) ; or `#F2C230` pour les pastilles et l'accent ;
  titres IBM Plex Sans, texte Nunito.
- Suite des slides :
  1. couverture (titre + pastilles : nombre de lots, décisions ouvertes,
     « aucun code écrit ») ;
  2. ce que tu verras à l'écran ;
  3. ce qui est déjà décidé ;
  4. architecture « qui fournit quoi » (serveur → orchestrateur → à l'écran) ;
  5. par lot : une slide principale (pastille « Lot N » + titre ; à gauche,
     les cartes classe/fichier avec une ligne chacune ; à droite, un exemple
     de données ou un schéma, puis les tests vus en échec), plus des slides
     de détail si besoin ;
  6. « Comment on avance » : flux de validation, « À trancher », « Risques
     suivis ».
- Le message de fin montre le fichier et demande un « oui » écrit, ou ce
  qu'il faut changer. Aucun bouton (AGENTS.md §1).

Ces deux formats valent pour le forfait `claude_max` ; sinon, les rubriques en
texte court dans le chat (section précédente).

**Petit plan (1 ou 2 lots) : même diaporama HTML local, 3 à 5 slides**, dans
`documentation/plans/`, montré avec `SendUserFile` (`render`). **Jamais
`show_widget`** : Fenohery déteste les visuels intégrés au chat (26/10).
`exemple-plan-slides.html` de ce dossier donne le contenu type ; c'est un
fragment qui dépend des couleurs de l'hôte : dans un fichier autonome, reprendre
la charte du diaporama ci-dessus.

- **Slide 0, vue d'ensemble** : les lots en schéma, plus des pastilles :
  tables touchées (« 0 table » ou leurs noms + dump), tests écrits d'abord,
  nombre de fichiers, build Vue.
- **Une slide par lot** :
  - le titre = ce que l'utilisateur verra, en une phrase ;
  - un schéma qui se lit seul (avant → après, flux, paquet bloqué) ;
  - la liste des fichiers façon diff : `+` créé, `~` modifié, `−` retiré,
    `=` gardé, avec `fichier:ligne` et 3 à 5 mots.
- **Dernière slide, les décisions** : chaque choix avec la recommandation.
- Navigation : flèches, points, clavier. Peu de texte : le schéma parle.
- Puis le message de fin demande un « oui » écrit, ou ce qu'il faut changer :
  pas de bouton (AGENTS.md §1, deux contacts par chantier).

Sans `SendUserFile` (Codex) : même fichier HTML, cité en une ligne. Les étapes détaillées peuvent être archivées dans
`documentation/plan_<slug>.md` pour l'implémentation, sans jamais y renvoyer
l'utilisateur.

## Frontière obligatoire

Après le plan : STOP. Ne modifier aucun fichier et ne lancer aucune implémentation.

Le « oui » écrit au plan vaut feu vert de coder dans le vrai écran, sauf si le
plan annonce un prototype. « Attends » ou une correction : STOP (AGENTS.md §1).

## Étapes détaillées

Texte d'origine des skills regroupés ici le 04/11/2026 (un rôle = une section).

### Comprendre le projet

#### Source de vérité

Lire `AGENTS.md` avant de supposer les conventions du projet.

Si plusieurs `AGENTS.md` existent, respecter celui dont la portée couvre le fichier ou la zone concernée.

#### À extraire

- architecture et découpage du projet,
- conventions de code,
- règles métier durables,
- commandes de build/test,
- pièges connus,
- restrictions de modification,
- procédures Git ou livraison spécifiques.

#### Règle

Les règles trouvées dans `AGENTS.md` priment sur les habitudes génériques et sur les suppositions de l'agent.

#### Sortie

Résumer uniquement le contexte pertinent pour la tâche courante.

### Explorer le codebase

1. Identifier les points d'entrée liés au comportement demandé.
2. Rechercher les symboles, routes, composants, services, événements, jobs, modèles et configurations concernés.
3. Suivre le flux réel de données et d'appels.
4. Identifier les tests existants et les mécanismes similaires.
5. Produire une carte concise : fichiers clés, responsabilités, relations, inconnues.

Ne pas modifier le code pendant l'exploration.

### Rechercher l'existant

1. Rechercher les termes métier et techniques liés au besoin.
2. Examiner les implémentations similaires.
3. Identifier les points d'extension existants.
4. Comparer réutilisation, extension et nouvelle implémentation.
5. Signaler clairement si une duplication serait créée.

Préférer l'extension d'un mécanisme cohérent à l'ajout d'un cas spécial en dur.

### Analyse d'impact

#### Vérifications

- appels directs et usages indirects,
- contrats d'API et signatures,
- persistance et schéma de données,
- jobs, événements, cache et files,
- UI et états utilisateurs,
- règles métier proches,
- tests existants,
- compatibilité descendante,
- données déjà en production.

#### Sortie

Classer les impacts en :
- certain,
- probable,
- possible,
- non concerné.

Associer à chaque risque une preuve ou un fichier concerné.

### Challenger un plan

Vérifier :
- conformité au besoin,
- compréhension du code existant,
- réutilisation de l'existant,
- impact sur les comportements adjacents,
- ordre des étapes,
- stratégie de migration si nécessaire,
- testabilité,
- rollback ou garde-fous,
- complexité ajoutée.

Classer les constats : bloquant, important, amélioration.

Ne pas réécrire entièrement le plan si seules quelques corrections ciblées suffisent.
