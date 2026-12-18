# Workflow adaptatif

## Modes

### FAST
Pour une petite tâche locale, évidente et à faible risque.

- orchestration minimale ;
- pas de sous-agent par défaut ;
- pas de parallélisme ;
- tests ciblés ;
- review légère si nécessaire.

### ECONOMY
Pour une tâche bien cadrée, plutôt mécanique ou volumineuse.

- analyse/planning avec un modèle suffisamment fiable ;
- implémentation avec un modèle économique si adapté ;
- tests renforcés ;
- validation par un contexte ou modèle indépendant.

### STANDARD
Mode par défaut pour une fonctionnalité normale.

```text
analyse-demande
→ validation humaine
→ planning
→ validation humaine
→ implementation
→ validation indépendante
→ STOP
```

### COMPLEX
Pour architecture, logique transverse, migration importante, sécurité, données sensibles ou gros changement.

- analyse approfondie ;
- exploration éventuellement distribuée ;
- plan avec dépendances explicites ;
- validation humaine ;
- implémentation séquentielle ou parallèle selon dépendances ;
- tests renforcés ;
- validation indépendante forte.

### INVESTIGATION
Pour audit, recherche, compréhension ou diagnostic.

- priorité à l'observation ;
- explorations read-only parallèles si elles sont indépendantes ;
- synthèse ;
- aucune implémentation tant qu'une décision ou cause n'est pas suffisamment établie.

### DEBUG
Pour bug reproductible.

Utiliser le skill `debugging` existant.
Après deux tentatives infructueuses sur le même symptôme, arrêter toute nouvelle variante à l'aveugle et revenir à l'observation/cause racine.

---

## Stratégies d'exécution

Le mode et la stratégie sont deux décisions différentes.

- `DIRECT` : un seul agent.
- `SEQUENTIAL` : tâches dépendantes dans l'ordre.
- `PARALLEL` : uniquement tâches indépendantes.
- `FAN_OUT_FAN_IN` : plusieurs explorations, puis synthèse avant la suite.

Le parallélisme n'est jamais un mode en soi.

---

## Gates humaines

Le responsable ne doit pas supprimer les frontières existantes.

Pour STANDARD et COMPLEX :

```text
compréhension
→ VALIDATION HUMAINE
→ plan
→ VALIDATION HUMAINE
→ exécution
```

Pour FAST, une étape peut être allégée uniquement si la demande est réellement triviale et qu'aucune décision produit/architecture n'est nécessaire.

---

## Definition of Done

Une mission significative ne peut pas être `DONE` uniquement parce que l'implémenteur l'affirme.

Le responsable attend les preuves pertinentes issues des skills existants :
- « Tests par risque » (`verification-pre-push`)
- « Vérifier les régressions » (`review`)
- « Review du diff Git » (`review`)
- « Vérifier le travail de l'IA » (`review`)
- « Vérification avant livraison » (`verification-pre-push`)

Pour un risque moyen ou élevé, privilégier une validation indépendante de l'implémenteur.
