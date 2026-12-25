---
titre: Qui parle en premier ?
type: remettre-dans-l-ordre
techno: JavaScript
mecanisme: Attente asynchrone
niveau: Intermédiaire
---

## Contexte

Quatre messages dans la console. Le minuteur est réglé sur 0 milliseconde.

## Étape : ordonner

Dans quel ordre les lettres s'affichent-elles ?

```js
console.log('A');

setTimeout(() => console.log('B'), 0);

Promise.resolve().then(() => console.log('C'));

console.log('D');
```

1. `A`
2. `D`
3. `C`
4. `B`

## Explication

JavaScript finit d'abord le code en cours : `A`, puis `D`. Ensuite il vide la file des promesses : `C`. Un minuteur passe après, même réglé sur 0 : `B`.

C'est pour cela qu'un `setTimeout(…, 0)` ne veut pas dire « tout de suite », mais « quand tout le reste sera fini ».

## À retenir

Le code en cours, puis les promesses, puis les minuteurs.

## Preuve

Exécuté sur Node 22 : A, D, C, B.
