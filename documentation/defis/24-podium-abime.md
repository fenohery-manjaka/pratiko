---
titre: Le podium abîmé
type: relire-une-modification
techno: JavaScript
mecanisme: Données partagées
niveau: Débutant
---

## Contexte

`podium` renvoie les trois meilleurs joueurs. La page affiche aussi la liste complète, dans l'ordre d'inscription, à partir du même tableau `joueurs`.

## Étape : lignes

Relis la modification. Touche chaque problème.

```diff podium.js
 function podium(joueurs) {
-  const tries = [...joueurs].sort((a, b) => b.points - a.points);
+  const tries = joueurs.sort((a, b) => b.points - a.points);
 
-  return tries.slice(0, 3);
+  return tries.slice(1, 3);
 }
```

Attendu : 2-3, 5-6

## Explication

`sort` range le tableau **sur place**. Sans la copie `[...joueurs]`, la liste d'inscription de la page est mélangée elle aussi, alors que la fonction n'avait qu'à la lire.

`slice(1, 3)` commence au deuxième : le vainqueur disparaît, et il ne reste que deux joueurs. Les positions commencent à 0, et la fin n'est pas comprise.

## Correction

```js podium.js
function podium(joueurs) {
  const tries = [...joueurs].sort((a, b) => b.points - a.points);

  return tries.slice(0, 3);
}
```

## À retenir

`sort` modifie le tableau qu'on lui donne : copie-le d'abord.

## Preuve

Exécuté sur Node 22 avec quatre joueurs. Après la modification : deux joueurs renvoyés, sans le premier, et la liste d'inscription changée. Avant : trois joueurs, liste intacte.
