---
name: review
description: Audite une implémentation ou correction déjà réalisée avant validation ou livraison. Utiliser pour « review ce travail », « vérifie l'implémentation », « est-ce correct ? ». Couvre aussi, dans ses sections, la review du diff (« review le diff », « relis mes changements »), les régressions (« vérifie les régressions »), la vérification du travail d'une IA (« vérifie ce qu'a fait l'IA ») et la préparation d'une validation indépendante. S'appuie sur planning et verification-pre-push. Ne lance pas automatiquement une nouvelle phase d'implémentation.
---

# Review

1. Si nécessaire, lire et appliquer la section « Comprendre le projet » de `../planning/SKILL.md`.
2. Lire et appliquer la section « Review du diff Git » ci-dessous.
3. Lire et appliquer `../securite-code/SKILL.md` (toujours).
3 ter. Lire et appliquer `../bonnes-pratiques/SKILL.md` (toujours). Un 🔴 est un constat bloquant.
4. Si le changement dépasse une zone locale, lire et appliquer la section « Analyse d'impact » de `../planning/SKILL.md`.
5. Lire et appliquer la section « Tests par risque » de `../verification-pre-push/SKILL.md`.
6. Lire et appliquer la section « Vérifier les régressions » ci-dessous.
7. Si le code a été généré ou modifié par agent, lire et appliquer la section « Vérifier le travail de l'IA » ci-dessous.
8. Lire et appliquer la section « Vérification avant livraison » de `../verification-pre-push/SKILL.md`.

## Sortie

- constats bloquants,
- sécurité (sortie de `securite-code`, failles hors périmètre notées),
- bonnes pratiques (sortie de `bonnes-pratiques` : une ligne par point de la grille),
- risques importants,
- améliorations facultatives,
- preuves exécutées,
- éléments non vérifiés,
- verdict final.

Ne pas corriger automatiquement les constats sauf demande explicite de l'utilisateur.

## Étapes détaillées

Texte d'origine des skills regroupés ici le 04/11/2026 (un rôle = une section).

### Review du diff Git

#### Périmètre

Commencer par identifier précisément les fichiers et lignes modifiés.

#### Chercher en priorité

- bugs logiques,
- comportement non demandé,
- cas limites,
- erreurs de données ou concurrence,
- duplication,
- code mort,
- incohérences avec conventions du projet,
- erreurs de sécurité pertinentes,
- régressions probables,
- tests manquants.

Classer les constats par gravité. Ne remplir la réponse de remarques stylistiques que si elles ont un impact réel.

### Vérifier les régressions

1. Reprendre le périmètre réel du changement.
2. Identifier les comportements qui partageaient la logique modifiée.
3. Vérifier les cas historiques et valeurs limites.
4. Rejouer les tests proches disponibles.
5. Examiner les changements de contrats, valeurs par défaut, conditions et effets secondaires.
6. Signaler ce qui reste invérifiable.

### Vérifier le travail de l'IA

- Vérifier que les fichiers, symboles, APIs et options mentionnés existent réellement.
- Vérifier que les versions et signatures utilisées correspondent au projet.
- Vérifier le diff réel plutôt que le résumé fourni par l'agent.
- Exiger des preuves pour les tests, builds et corrections annoncés.
- Rechercher les hypothèses silencieuses et les fonctionnalités inventées.
- Signaler explicitement les éléments non vérifiés.

### Préparer une validation indépendante

#### Objectif

Réduire le biais de confirmation entre implémenteur et reviewer.

#### Fournir au validateur

- demande originale ou critères d'acceptation ;
- plan validé ;
- diff final ;
- fichiers pertinents ;
- résultats bruts des tests ;
- architecture projet nécessaire.

#### Éviter si non nécessaire

- raisonnement détaillé de l'implémenteur ;
- justification subjective du choix effectué ;
- conclusion « tout est correct » de l'implémenteur ;
- historique complet de conversation.

#### Validation attendue

Le reviewer doit utiliser les skills existants pertinents :
- la section « Review du diff Git »
- « Analyse d'impact » (`planning`)
- « Tests par risque » (`verification-pre-push`)
- la section « Vérifier les régressions »
- la section « Vérifier le travail de l'IA »
- « Vérification avant livraison » (`verification-pre-push`)
- `viser-le-mlp` si UI/UX concernée

#### Verdict

- `PASS`
- `REVIEW_BLOCKED`
- `TEST_FAILED`
- `NEEDS_HUMAN_DECISION`

Pour risque élevé, ne pas accepter `PASS` si des preuves importantes n'ont pas pu être exécutées.
