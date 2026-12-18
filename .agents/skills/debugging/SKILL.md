---
name: debugging
description: Orchestre une investigation complète de bug, de la reproduction à la correction minimale et à la vérification. Utiliser pour « debug ce bug », « corrige ce problème », « trouve pourquoi ça casse ». Couvre aussi, dans ses sections, la reproduction du bug (« reproduis ce bug », « trouve les conditions exactes ») et la cause racine (« trouve la cause racine », « pourquoi ça arrive ? »). Peut appeler investiguer-regression, planning, verification-pre-push et review. Reste dans la mission de debugging et évite les refactors non nécessaires.
---

# Debugging

## Orchestration

1. Si nécessaire, lire et appliquer la section « Comprendre le projet » de `../planning/SKILL.md`.
2. Lire et appliquer la section « Reproduire un bug » ci-dessous.
3. Autour du chemin fautif, lire et appliquer la section « Explorer le codebase » de `../planning/SKILL.md`.
4. Lire et appliquer la section « Trouver la cause racine » ci-dessous.
5. Si le comportement fonctionnait auparavant ou qu'un changement récent est suspect, lire et appliquer `../investiguer-regression/SKILL.md`.
6. Écrire le test qui reproduit le bug et le voir échouer. Impossible à automatiser : dire pourquoi, la preuve sera le test navigateur.
7. Appliquer le correctif minimal traitant la cause ; le test passe au vert.
8. Pour les autres tests, lire et appliquer la section « Tests par risque » de `../verification-pre-push/SKILL.md`.
9. Lire et appliquer la section « Vérifier les régressions » de `../review/SKILL.md`.
10. Lire et appliquer la section « Review du diff Git » de `../review/SKILL.md`.

Ne pas transformer un bug local en refonte générale sauf nécessité démontrée.

## Étapes détaillées

Texte d'origine des skills regroupés ici le 04/11/2026 (un rôle = une section).

### Reproduire un bug

1. Extraire le symptôme observable.
2. Identifier les préconditions et données nécessaires.
3. Reproduire avec le chemin le plus court possible.
4. Distinguer comportement attendu et comportement réel.
5. Réduire les variables jusqu'à isoler les conditions nécessaires.
6. Conserver une preuve exploitable pour vérifier le futur correctif.

### Trouver la cause racine

1. Partir du scénario reproductible.
2. Suivre le flux d'exécution et de données.
3. Formuler plusieurs hypothèses si nécessaire.
4. Éliminer les hypothèses par preuves.
5. Localiser la première divergence par rapport au comportement attendu.
6. Distinguer cause racine, facteurs aggravants et symptômes secondaires.
