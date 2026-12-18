---
name: router-modeles
description: Sélectionne le profil de modèle adapté à chaque rôle selon complexité, risque, vitesse et budget, sans rendre les autres skills dépendants d'un nom de modèle précis. Utiliser depuis responsable-technique après classification du workflow.
---

# Router les modèles

## Principe

Les skills décrivent des rôles, pas des marques ou versions de modèles.

Profils :
- `fast` : priorité vitesse ;
- `economy` : priorité coût/quota ;
- `primary` : équilibre qualité/vitesse ;
- `strong` : raisonnement/architecture/ambiguïté ;
- `independent` : validation dans un contexte distinct de l'implémenteur.

## Routage conseillé

### FAST
- implementation: `fast` ou `primary`
- validation: même modèle possible si risque faible

### ECONOMY
- analyse/planning: `primary` ou `strong`
- implementation: `economy`
- validation: `independent`, idéalement plus fort

### STANDARD
- analyse/planning: `primary`
- implementation: `primary`
- validation: `independent`

### COMPLEX
- analyse/planning: `strong`
- exploration: `primary` ou `economy` selon difficulté
- implementation: `primary` ou `strong`
- validation: `strong + independent`

### INVESTIGATION
- orchestrateur: `primary` ou `strong`
- explorateurs: profils minimaux suffisants
- synthèse: `primary` ou `strong`

## Mapping local facultatif

Le projet peut maintenir un mapping séparé, par exemple :

```yaml
model_profiles:
  fast: terra
  economy: luna
  primary: terra
  strong: sol
  independent: terra
```

Ce mapping est une configuration locale et peut changer sans modifier les skills.

## Mapping réel sous Claude Code

Les sous-agents de `.claude/agents/` portent leur modèle. Les appeler par leur
nom (outil Agent, `subagent_type`) exécute réellement le routage :

| Rôle | Sous-agent | Modèle |
|---|---|---|
| exploration (`economy` / `fast`) | `explorateur` | haiku |
| lots validés indépendants lancés en parallèle (`primary`) | `implementeur-lot` | sonnet |
| contrôle mécanique (`economy`) | `verificateur` | haiku |
| validation (`strong + independent`) | `reviewer` | opus |

L'orchestrateur (session principale) garde l'analyse, le plan, les arbitrages,
la synthèse **et l'implémentation** : un sous-agent repart de zéro (relecture
d'`AGENTS.md` et des fichiers). Il n'est utile que pour paralléliser des lots
indépendants, ou pour un gros lot bien défini (plus de 3 fichiers) que Sonnet
fait avec moins de quota que la session principale.

## Cadence des sous-agents (quota)

Chaque sous-agent recharge tout le contexte : le 19/10, 80 sous-agents en une
matinée ont coûté environ 1,5 fois le quota d'une journée chargée sans eux.

- `explorateur` : seulement quand on ne sait pas où chercher. Fichier ou
  symbole connu : lecture directe.
- `implementeur-lot` : gros lot bien défini, ou lots indépendants en
  parallèle. Petit lot (3 fichiers au plus) : session principale.
- `verificateur` puis `reviewer` : **une fois, en fin de mission**, sur le diff
  complet. Après un lot seulement s'il touche la sécurité, les droits, la
  publication ou le consentement publicitaire.

## Quand ne pas déléguer

On délègue le mécanique, on garde le jugement.

| Situation | Implémentation | Toujours délégable |
|---|---|---|
| Design / UI (nouvel écran, retouche visuelle, animation) | session principale | `explorateur`, `verificateur` |
| Logique métier ambiguë ou règle à interpréter | session principale | `explorateur`, `verificateur` |
| Petite tâche (1 à 3 fichiers, brief plus long que le travail) | session principale | `verificateur` si code applicatif |
| Lot délicat mais bien défini | session principale | tout |
| Gros lot bien défini (plus de 3 fichiers, sans design ni règle à interpréter) | `implementeur-lot` | tout |
| Plusieurs lots indépendants (fichiers distincts) | `implementeur-lot` en parallèle | tout |

Ne pas déléguer ne veut pas dire ne pas vérifier : `verification-pre-push`
s'applique quel que soit le modèle qui a écrit le code.

## Limite importante

Un skill peut **recommander** un modèle.
Il ne doit prétendre l'avoir changé ou lancé que si le runtime/CLI utilisé permet effectivement ce routage.
