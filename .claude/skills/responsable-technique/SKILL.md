---
name: responsable-technique
description: Point d'entrée d'une mission complète de développement assisté par IA. Analyse la nature de la mission, choisit le workflow, le niveau d'orchestration, la stratégie direct/séquentiel/parallèle et les profils de modèles, puis pilote les skills existants sans franchir les validations humaines. Utiliser pour « prends cette mission en charge », « pilote cette tâche », « utilise mon workflow », ou quand l'utilisateur ne souhaite plus choisir lui-même chaque skill.
---

# Responsable technique

## Objectif

Faire passer l'utilisateur d'un pilotage manuel des skills à une supervision par exception, **sans remplacer les skills existants**.

## Préambule obligatoire

Lire :
- `../WORKFLOW-ADAPTATIF.md`
- `../choisir-workflow/SKILL.md`
- `../router-modeles/SKILL.md`

Utiliser `../optimiser-contexte/SKILL.md` lorsque la mission ou la sous-tâche transporte trop de contexte.

## Étape 1 — Comprendre la mission

Déterminer si la demande est :
- une mission complète ;
- uniquement une analyse ;
- uniquement un plan ;
- une implémentation d'un plan déjà validé ;
- un debugging ;
- une review.

Si l'utilisateur demande explicitement une phase isolée, respecter cette phase et ne pas déclencher toute la chaîne.

## Étape 2 — Choisir le workflow

Utiliser `../choisir-workflow/SKILL.md`.

Produire une décision courte :

```text
Mode :
Risque :
Stratégie :
Délégation :
Validation indépendante :
Motif :
```

Ne pas transformer cette décision en long rapport.

## Étape 3 — Respecter les gates

Pour une mission STANDARD ou COMPLEX :

1. appeler `../analyse-demande/SKILL.md` ;
2. STOP et attendre validation humaine ;
3. après validation, appeler `../planning/SKILL.md` ;
4. STOP et attendre validation humaine ;
5. seulement après validation du plan, poursuivre vers implementation/debugging selon le cas.

Ne jamais simuler une validation humaine.

## Étape 4 — Choisir les profils de modèles

Utiliser `../router-modeles/SKILL.md`.

Le routage doit sélectionner des **rôles** (`fast`, `economy`, `strong`, `independent`) plutôt que rendre les skills dépendants d'un nom de modèle.

Si l'environnement ne permet pas réellement de changer de modèle ou lancer un autre modèle, annoncer simplement le routage recommandé ; ne pas prétendre l'avoir exécuté.

Sous Claude Code, le routage s'exécute en appelant les sous-agents de
`.claude/agents/` (`explorateur`, `implementeur-lot`, `verificateur`,
`reviewer`) : voir le mapping réel de `router-modeles`.

## Étape 5 — Déléguer seulement si utile

Utiliser `../orchestrer-parallele/SKILL.md` uniquement si plusieurs tâches sont réellement indépendantes.

Ne pas créer de sous-agent pour :
- une petite modification locale ;
- une tâche strictement séquentielle ;
- deux tâches qui touchent les mêmes fichiers ;
- une mission dont le coût de coordination dépasse le gain.

Voir aussi « Quand ne pas déléguer » dans `../router-modeles/SKILL.md`
(design, logique ambiguë, petites tâches).

## Étape 6 — Implémentation

Après validation du plan :

- appeler `../implementation/SKILL.md` pour une fonctionnalité ;
- appeler `../debugging/SKILL.md` pour un bug.

Sous Claude Code, la session principale implémente elle-même les lots : elle a
déjà lu le code et le plan, un sous-agent repartirait de zéro sans gain de
qualité. `implementeur-lot` sert seulement à lancer **en parallèle** des lots
indépendants (fichiers distincts), ou un gros lot bien défini (cadence dans
`router-modeles`), chacun avec un brief autonome : fichiers,
comportement attendu, critères d'acceptation, tests à lancer. Un lot qui répond
`LOT_BLOQUE` revient à l'orchestrateur, jamais directement à un autre lot.

Respecter `PLAN_BLOCKED`.

## Étape 7 — Validation indépendante

Pour une mission à risque moyen/élevé ou une modification significative, utiliser la section « Préparer une validation indépendante » de `../review/SKILL.md`, puis `../review/SKILL.md` dans un contexte aussi indépendant que possible de l'implémenteur.

Le validateur doit recevoir au minimum :
- demande/critères d'acceptation ;
- plan validé ;
- diff ;
- résultats des tests.

Éviter de lui transmettre les justifications de l'implémenteur lorsqu'elles ne sont pas nécessaires.

Sous Claude Code : `verificateur` d'abord (preuves mécaniques), puis
`reviewer` (contexte indépendant), une fois en fin de mission sur le diff
complet ; après un lot seulement s'il est risqué (cadence dans
`router-modeles`). Un 🔴 du reviewer renvoie le lot à son implémenteur une
seule fois ; au second échec, `REVIEW_BLOCKED` et décision humaine.

## Étape 8 — Fin

Retourner :
- statut ;
- preuves ;
- risques restants ;
- éléments non vérifiés ;
- prochaine décision humaine éventuelle.

## Statuts

- `WAITING_FOR_REQUIREMENT_APPROVAL`
- `WAITING_FOR_PLAN_APPROVAL`
- `PLAN_BLOCKED`
- `TEST_FAILED`
- `REVIEW_BLOCKED`
- `NEEDS_HUMAN_DECISION`
- `DONE`


## Priorité utilisateur

Si l'utilisateur impose explicitement :
- un mode ;
- un modèle ;
- une stratégie d'exécution ;
- un modèle d'implémentation ;
- un modèle de validation ;

respecter ce choix et ne pas le remplacer automatiquement,
sauf impossibilité technique ou conflit de sécurité.

Le routage automatique ne complète que les valeurs non précisées.