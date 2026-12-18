---
name: orchestrer-parallele
description: Décide si plusieurs sous-tâches peuvent être confiées à des agents en parallèle, prépare leurs périmètres et leurs dépendances, puis définit le fan-in. Utiliser uniquement lorsque responsable-technique identifie un vrai gain de parallélisme.
---

# Orchestrer en parallèle

## Précondition

Le parallélisme doit apporter un gain supérieur à son coût de coordination.

## Vérifications avant fan-out

Pour chaque tâche :
- objectif indépendant ;
- entrées disponibles ;
- dépendances satisfaites ;
- fichiers/zones non conflictuels ;
- sortie attendue claire ;
- possibilité de fusion définie.

## Bonnes candidates

- explorations read-only de zones différentes ;
- recherche backend et frontend indépendantes ;
- audit sécurité distinct d'un audit UX ;
- préparation de tests indépendante ;
- modifications d'écriture isolées par branche/worktree.

## Refuser le parallélisme si

- tâche B dépend de A ;
- mêmes fichiers modifiés ;
- contrat fonctionnel pas encore stabilisé ;
- intégration plus coûteuse que l'exécution séquentielle ;
- quota/budget insuffisant.

## Contrat minimal de sous-agent

```text
Mission:
Objectif:
Périmètre:
Contexte minimum:
Fichiers/zones:
Interdictions:
Critères de réussite:
Sortie attendue:
Dépendances:
```

## Fan-in

Le responsable doit :
1. collecter les résultats ;
2. vérifier contradictions et conflits ;
3. synthétiser ;
4. décider si une intégration est sûre ;
5. revenir à l'humain si arbitrage fonctionnel nécessaire.

Ne jamais considérer plusieurs réponses parallèles comme automatiquement compatibles.
