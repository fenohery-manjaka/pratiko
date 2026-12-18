---
name: choisir-workflow
description: Classifie une mission de développement et recommande FAST, ECONOMY, STANDARD, COMPLEX, INVESTIGATION ou DEBUG, ainsi qu'une stratégie DIRECT, SEQUENTIAL, PARALLEL ou FAN_OUT_FAN_IN. Utiliser depuis responsable-technique ou seul pour décider comment traiter une tâche sans encore l'exécuter.
---

# Choisir le workflow

## Critères

Évaluer :
- complexité ;
- risque ;
- volume ;
- ambiguïté ;
- urgence ;
- coût/quota ;
- dépendances ;
- surface du repository ;
- besoin de preuve ;
- coût de coordination.

## Décision

### FAST
Choisir si :
- changement local ;
- comportement évident ;
- faible risque ;
- impact limité ;
- peu ou pas d'ambiguïté.

### ECONOMY
Choisir si :
- tâche bien cadrée ;
- volume plutôt important ;
- travail mécanique/répétitif ;
- modèle économique suffisant pour l'exécution ;
- filet de tests/review disponible.

### STANDARD
Choisir par défaut pour une fonctionnalité normale nécessitant analyse + plan + implémentation.

### COMPLEX
Choisir si au moins un élément est significatif :
- architecture ;
- transversalité ;
- données/migrations ;
- sécurité/authentification ;
- logique métier critique ;
- nombreuses dépendances ;
- forte ambiguïté ;
- coût élevé d'une erreur.

### INVESTIGATION
Choisir si le résultat attendu est d'abord de comprendre, auditer, cartographier ou comparer.

### DEBUG
Choisir si la mission part d'un comportement incorrect à reproduire et diagnostiquer.

## Stratégie

Choisir séparément :
- DIRECT
- SEQUENTIAL
- PARALLEL
- FAN_OUT_FAN_IN

Ne choisir PARALLEL que si les dépendances l'autorisent.

## Sortie

```text
Mode:
Risque: faible|moyen|élevé
Stratégie:
Délégation: aucune|optionnelle|recommandée
Validation indépendante: non|recommandée|obligatoire
Motif: une phrase
```
