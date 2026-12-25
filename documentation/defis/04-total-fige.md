---
titre: Le total figé
type: predire-le-resultat
techno: Vue
version: 3
mecanisme: Réactivité
niveau: Intermédiaire
---

## Contexte

Un panier. Le total doit suivre la quantité.

## Étape : choisir

Qu'est-ce qui s'affiche ?

```js
const panier = reactive({ prix: 10, quantite: 1 });
const { prix, quantite } = panier;

const total = computed(() => prix * quantite);

panier.quantite = 3;

console.log(total.value);
```

### [ ] `30`

> Ce serait vrai avec `panier.prix * panier.quantite`.

### [x] `10`

> `quantite` est devenu un simple nombre, copié avant le changement.

### [ ] `undefined`

> Le calcul marche, mais sur les valeurs du départ.

## Explication

Vue suit les lectures faites **à travers** `panier`. En sortant `prix` et `quantite` de l'objet, on obtient deux nombres ordinaires, figés à ce moment-là. `computed` ne lit plus rien de réactif : il ne se recalculera jamais.

`toRefs` garde le lien : chaque propriété devient une référence qui suit l'objet.

## Correction

```js
const panier = reactive({ prix: 10, quantite: 1 });
const { prix, quantite } = toRefs(panier);

const total = computed(() => prix.value * quantite.value);
```

## À retenir

Sortir une valeur d'un objet réactif, c'est couper le fil.

## Preuve

Exécuté sur Vue 3.5 : 10 avec le code proposé, 30 avec la correction.
