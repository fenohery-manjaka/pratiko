---
name: analyse-demande
description: Analyse une demande utilisateur, client ou produit pour vérifier qu'elle est correctement comprise avant toute planification ou modification de code. Utiliser pour « analyse cette demande », « reformule ce besoin », « qu'est-ce que le client demande vraiment ? », « vérifie que tu as compris », ou au début d'un besoin ambigu. Produit une reformulation, les objectifs, contraintes, hypothèses et ambiguïtés. Ne doit PAS produire de plan technique détaillé ni modifier le code.
---

# Analyse de demande

## Objectif

Transformer une demande parfois informelle ou ambiguë en compréhension structurée, sans passer prématurément à la solution.

## Procédure

1. Identifier le résultat attendu, pas seulement les formulations employées.
2. Séparer explicitement :
   - objectifs,
   - contraintes,
   - comportements attendus,
   - éléments incertains,
   - hypothèses nécessaires.
3. Relever les contradictions ou demandes potentiellement incompatibles.
4. Reformuler le besoin avec des mots simples et vérifiables.
5. Distinguer ce qui est explicitement demandé de ce qui est seulement déduit.

## Sortie attendue

- `Compréhension`
- `Objectifs`
- `Contraintes`
- `Hypothèses`
- `Ambiguïtés / points à confirmer`
- `Critères de réussite`

## Frontière obligatoire

S'arrêter après la compréhension. Ne pas produire un plan d'implémentation et ne pas écrire de code.
