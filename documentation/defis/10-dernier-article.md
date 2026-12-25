---
titre: Le dernier article
type: valider-ou-refuser
techno: Laravel
version: 13
mecanisme: Accès simultanés
niveau: Avancé
---

## Contexte

Une boutique en ligne. `stock` est un entier, et `$quantite` a déjà été validée : c'est un entier d'au moins 1.

## Étape : choisir

L'IA dit : « Même si deux clients réservent le dernier article en même temps, un seul l'obtient. Pas besoin de verrou ni de transaction. »

```php
public function reserver(int $produitId, int $quantite): bool
{
    $lignes = Produit::whereKey($produitId)
        ->where('stock', '>=', $quantite)
        ->decrement('stock', $quantite);

    return $lignes === 1;
}
```

### [x] Je valide

> La vérification du stock et sa baisse se font dans une seule requête.

### [ ] Je refuse

> L'absence de verrou visible fait peur, mais la base en pose un toute seule pendant la modification.

## Étape : choisir

Pourquoi le deuxième client est-il refusé ?

### [x] La base vérifie sa condition après la modification du premier

### [ ] Laravel ouvre une transaction autour de `decrement`

> Non : `decrement` envoie un simple `UPDATE`.

### [ ] `whereKey` bloque le produit jusqu'à la fin de la méthode

> `whereKey` ajoute juste une condition sur l'identifiant.

## Explication

Laravel envoie un seul `UPDATE … SET stock = stock - 1 WHERE id = ? AND stock >= 1`. La base bloque la ligne le temps de la modifier. Le deuxième client attend, puis sa condition est vérifiée sur le stock à jour : 0. Aucune ligne n'est modifiée, donc la méthode renvoie `false`.

Le piège est cette version « plus lisible ». Elle lit le stock, puis le baisse : entre les deux, un autre client a pu lire la même valeur.

```php
public function reserver(int $produitId, int $quantite): bool
{
    $produit = Produit::findOrFail($produitId);

    if ($produit->stock < $quantite) {
        return false;
    }

    $produit->decrement('stock', $quantite);

    return true;
}
```

## À retenir

Vérifier et modifier dans la même requête, pas dans deux.

## Preuve

Exécuté sur Laravel 13 et MySQL 8 : 8 processus se disputent 100 produits en un seul exemplaire. Code proposé : 100 réservations exactement. Version « plus lisible » : il y a survente à chaque essai.
