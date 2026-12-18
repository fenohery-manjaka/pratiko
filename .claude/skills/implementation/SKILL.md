---
name: implementation
description: Exécute un plan technique déjà validé par l'utilisateur. Utiliser pour « implémente ce plan », « applique ce plan », « passe à l'implémentation ». Couvre aussi l'implémentation par lots (« implémente par étapes », « fais ce lot ») dans sa section dédiée ; s'appuie sur planning, verification-pre-push et review. Ne doit pas refaire silencieusement le planning. Si le plan est bloqué ou incorrect, retourner PLAN_BLOCKED et expliquer pourquoi.
---

# Implémentation

## Précondition obligatoire

Un plan validé doit exister dans le contexte de la tâche.

Si aucun plan exploitable n'existe, ne pas inventer une architecture à la volée.

Il faut AUSSI un feu vert d'exécution explicite : le « oui » écrit de
l'utilisateur au plan (AGENTS.md §1). « Attends » ou une correction : STOP,
ne modifier aucun fichier. Un
« prototype » se fait hors du vrai code. Une fois lancé, aller au bout de tous
les lots sans revenir vers l'utilisateur (deux contacts par chantier).

## Orchestration

1. Si nécessaire, lire et appliquer la section « Comprendre le projet » de `../planning/SKILL.md`.
2. Relire le plan validé et identifier le premier lot exécutable, avec ses
   comportements attendus.
3. Pour exécuter les modifications par lots, lire et appliquer la section « Implémenter par lots » ci-dessous.
4. Après les lots concernés, lire et appliquer la section « Tests par risque » de `../verification-pre-push/SKILL.md`.
5. Sur les zones affectées, lire et appliquer la section « Vérifier les régressions » de `../review/SKILL.md`.
6. Sur le résultat final, lire et appliquer la section « Review du diff Git » de `../review/SKILL.md`.

## Plan invalide

Si l'implémentation révèle une hypothèse fausse, une dépendance absente, un risque non prévu ou une impossibilité technique :

`PLAN_BLOCKED`

Puis expliquer :
- l'étape bloquée,
- la preuve,
- l'impact,
- ce qui doit être replanifié.

Ne pas remplacer le plan sans validation humaine.

## Étapes détaillées

Texte d'origine des skills regroupés ici le 04/11/2026 (un rôle = une section).

### Implémenter par lots

1. Découper le plan validé en lots cohérents.
2. Tests d'abord : pour chaque comportement du lot, écrire le test nommé par
   sa phrase, le lancer et le voir échouer (AGENTS.md §6). Pas de test
   automatisable : dire pourquoi et prévoir la preuve navigateur.
3. Modifier uniquement ce qui appartient au lot courant, jusqu'au vert.
4. Préserver les conventions et abstractions existantes.
5. Vérifier localement le lot avant de continuer.
6. Éviter les refactors non nécessaires au besoin.
7. Signaler immédiatement une hypothèse du plan qui s'avère fausse.

Un lot ne doit pas masquer un changement d'architecture improvisé.
