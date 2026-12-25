---
titre: Les fiches dans l'ordre
type: valider-ou-refuser
techno: JavaScript
mecanisme: Ordre des réponses
niveau: Intermédiaire
---

## Contexte

`chargerFiche(id)` renvoie une promesse. Certaines fiches répondent plus vite que d'autres.

## Étape : choisir

L'IA dit : « Les fiches sont demandées en même temps, et le tableau suit l'ordre de `ids`, même si les réponses reviennent dans le désordre. »

```js
async function chargerFiches(ids) {
  return Promise.all(
    ids.map((id) => chargerFiche(id)),
  );
}
```

### [x] Je valide

> `Promise.all` range chaque réponse à la place de sa demande, pas à son heure d'arrivée.

### [ ] Je refuse

> Les réponses arrivent bien dans le désordre, mais `Promise.all` les remet à leur place.

## Étape : choisir

Et si une seule fiche échoue ?

### [x] Tout échoue : on ne reçoit aucune fiche

> Une seule erreur suffit à faire échouer l'ensemble.

### [ ] On reçoit les autres, avec `undefined` à la place de celle-là

### [ ] On reçoit les autres, dans un tableau plus court

## Explication

`Promise.all` rend un tableau dans l'ordre des promesses données. L'IA a raison sur ce point.

Ce qu'elle ne dit pas : à la première erreur, tout est perdu. Si on veut garder les fiches qui ont répondu, il faut `Promise.allSettled`.

Le piège serait d'ajouter chaque fiche au tableau quand elle arrive : là, l'ordre serait celui des réponses.

```js
async function chargerFiches(ids) {
  const fiches = [];

  await Promise.all(
    ids.map(async (id) => {
      fiches.push(await chargerFiche(id));
    }),
  );

  return fiches;
}
```

## À retenir

`Promise.all` garde l'ordre des demandes, mais une seule erreur fait tout échouer.

## Preuve

Exécuté sur Node 22 avec trois fiches de lenteurs différentes. Code proposé : l'ordre des `ids`. Version avec `push` : l'ordre d'arrivée. Une fiche en erreur : l'ensemble est rejeté.
