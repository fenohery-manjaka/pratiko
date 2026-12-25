---
titre: L'échéance décalée
type: cadrer-la-demande
techno: JavaScript
mecanisme: Dates et limites
niveau: Intermédiaire
---

## Contexte

Tu as demandé : « Affiche la date d'échéance en français. » L'échéance est enregistrée ainsi : `2026-03-01`. À Paris, la page dit « 01/03/2026 ». Un client en Martinique lit « 28/02/2026 ».

```js
function afficherEcheance(echeance) {
  return new Date(echeance).toLocaleDateString('fr-FR');
}
```

## Étape : choisir

Quelle phrase, ajoutée à la demande, avait le plus de chances d'éviter ça ?

### [ ] « Utilise le format jour/mois/année. »

> Le format est déjà bon. C'est le jour qui est faux.

### [ ] « Gère bien les fuseaux horaires. »

> Vague : l'IA peut comprendre « convertis la date selon le pays », ce qui est justement le problème.

### [x] « C'est un jour, sans heure. Il doit être le même à Paris et en Martinique. »

> Elle dit ce qu'est cette donnée, et donne un exemple à vérifier.

### [ ] « Utilise une bibliothèque de dates reconnue. »

> Une bibliothèque applique ta demande. Si la demande est floue, le résultat aussi.

## Explication

`new Date('2026-03-01')` est lu comme le 1er mars à **minuit, heure universelle**. En Martinique, il est encore 20 h la veille, et le navigateur affiche la veille.

Un jour d'échéance n'est pas un instant. Il faut le dire, car le code ne peut pas le deviner. Ajoute un exemple précis avec le résultat attendu : tu pourras le vérifier toi-même.

## Correction

```js
function afficherEcheance(echeance) {
  return new Date(echeance).toLocaleDateString('fr-FR', {
    timeZone: 'UTC',
  });
}
```

## À retenir

Dis ce qu'est la donnée, et donne un exemple avec le résultat attendu.

## Preuve

Exécuté sur Node 22 dans les deux fuseaux. Code proposé : 01/03/2026 à Paris, 28/02/2026 en Martinique. Correction : 01/03/2026 partout. Ce qu'une IA répond peut varier : c'est le code qui est prouvé, pas l'effet de la phrase.
