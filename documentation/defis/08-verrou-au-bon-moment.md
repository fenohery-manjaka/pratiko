---
titre: Le verrou au bon moment
type: remettre-dans-l-ordre
techno: Laravel
version: 13
mecanisme: Accès simultanés
niveau: Avancé
---

## Contexte

Il reste un seul article. Deux clients cliquent à la même seconde. On a choisi de verrouiller la ligne du produit.

## Étape : ordonner

Remets les étapes pour qu'un seul des deux obtienne l'article.

1. Ouvrir la transaction
2. Lire le produit avec `lockForUpdate()`
3. Vérifier qu'il reste du stock
4. Baisser le stock
5. Valider la transaction, ce qui relâche le verrou

## Explication

Un verrou ne vit que dans une transaction. Pris sans transaction, il est relâché aussitôt, et ne protège rien. Il faut aussi le prendre **avant** de lire : si on vérifie d'abord et qu'on verrouille ensuite, la valeur vérifiée est peut-être déjà périmée.

Le deuxième client attend à l'étape 2. Quand son tour vient, il lit le stock à jour : 0.

## Correction

```php
public function reserver(int $id): bool
{
    return DB::transaction(function () use ($id) {
        $produit = Produit::lockForUpdate()->findOrFail($id);

        if ($produit->stock < 1) {
            return false;
        }

        $produit->decrement('stock');

        return true;
    });
}
```

## À retenir

Verrouiller d'abord, lire ensuite, dans une transaction.

## Preuve

Exécuté sur Laravel 13 et MySQL 8 : 8 processus se disputent 100 produits en un seul exemplaire. Avec la transaction, 100 réservations exactement. Avec le même verrou sans transaction, il y a survente.
