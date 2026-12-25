---
titre: Le panier partagé
type: trouver-la-ligne
techno: JavaScript
mecanisme: Données partagées
niveau: Intermédiaire
---

## Contexte

Une caisse sert plusieurs clients à la suite. Le deuxième client trouve dans son panier les articles du premier.

## Étape : lignes

Touche la ligne responsable.

```js
const PANIER_VIDE = { articles: [], total: 0 };

function nouveauPanier() {
  return { ...PANIER_VIDE };
}

function ajouter(panier, article) {
  panier.articles.push(article.nom);
  panier.total += article.prix;
}
```

Attendu : 4

## Explication

`{ ...PANIER_VIDE }` fait bien un nouvel objet, mais ne copie que le premier étage. `total` est un nombre : il est copié. `articles` est un tableau : seule son adresse est copiée, et tous les paniers remplissent **le même** tableau.

D'où un symptôme trompeur : le total est juste, la liste est fausse.

## Correction

```js
function nouveauPanier() {
  return { articles: [], total: 0 };
}
```

## À retenir

`{ ...objet }` copie le premier étage, pas ce qu'il y a dedans.

## Preuve

Exécuté sur Node 22 : après l'achat du premier client, le panier neuf du deuxième contient déjà son article, avec un total de 0. Correction : il est vide.
