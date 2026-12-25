---
titre: Les prix triés
type: predire-le-resultat
techno: JavaScript
mecanisme: Types et conversions
niveau: Débutant
---

## Contexte

Une page affiche les prix du moins cher au plus cher.

## Étape : choisir

Qu'est-ce qui s'affiche ?

```js
const prix = [100, 25, 9];

prix.sort();

console.log(prix);
```

### [ ] `[9, 25, 100]`

> C'est ce qu'on attend, mais il faudrait dire à `sort` de comparer des nombres.

### [x] `[100, 25, 9]`

> Comparés comme des mots, « 100 » passe avant « 25 », qui passe avant « 9 ».

### [ ] `[100, 9, 25]`

### [ ] Une erreur : `sort` a besoin d'une fonction

> La fonction est facultative, et c'est tout le piège : rien ne prévient.

## Explication

Sans consigne, `sort` transforme chaque valeur en texte et les range comme dans un dictionnaire. Avec des prix à un seul chiffre, tout semble marcher. Le bug attend le premier prix à deux chiffres.

## Correction

```js
prix.sort((a, b) => a - b);
```

## À retenir

`sort()` tout seul range des mots, pas des nombres.

## Preuve

Exécuté sur Node 22 : le code affiche `[100, 25, 9]`, la correction `[9, 25, 100]`.
