---
titre: Une boutique en panne
type: completer-le-code
techno: JavaScript
mecanisme: Erreurs et reprises
niveau: Intermédiaire
---

## Contexte

On envoie le stock à plusieurs boutiques. Si l'une ne répond pas, les autres doivent être servies, et on veut savoir **combien** ont échoué.

## Étape : choisir

Quel morceau va à la place de `/* ici */` ?

```js
async function envoyerATous(boutiques) {
  const bilans = await Promise./* ici */(boutiques.map(envoyerStock));

  return bilans.filter((b) => b.status === 'rejected').length;
}
```

### [x] `allSettled`

> Il attend tout le monde, et rend un bilan pour chacun : réussi ou échoué.

### [ ] `all`

> À la première panne, tout est rejeté : on ne sait plus rien des autres.

### [ ] `any`

> Il s'arrête à la première réussite et ne parle pas des échecs.

### [ ] `race`

> Il s'arrête à la première réponse, bonne ou mauvaise.

## Explication

Les quatre lancent les mêmes envois. Ce qui change, c'est **quand** ils rendent la main et **ce qu'ils disent** des échecs.

- `all` : tout ou rien ;
- `allSettled` : un bilan complet ;
- `any` : la première réussite ;
- `race` : le premier arrivé.

Ici, une panne est un résultat normal, pas une raison de tout arrêter.

## À retenir

Si un échec ne doit pas arrêter les autres : `Promise.allSettled`.

## Preuve

Exécuté sur Node 22 avec trois boutiques dont une en panne. `allSettled` : 1 échec compté, après les trois réponses. `all`, `any` et `race` : une erreur.
