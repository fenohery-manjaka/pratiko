---
titre: La liste qui rame
type: trouver-la-ligne
techno: Laravel
version: 13
mecanisme: Volume de données
niveau: Débutant
---

## Contexte

La page des commandes était rapide pendant les tests, avec 3 commandes. En ligne, elle en montre 50 et elle traîne.

## Étape : lignes

Touche la ligne qui envoie une requête de plus pour chaque commande.

```php
public function dernieres(): array
{
    $commandes = Commande::latest('id')->take(50)->get();

    return $commandes->map(fn (Commande $commande) => [
        'numero' => $commande->id,
        'total' => $commande->total,
        'client' => $commande->client->nom,
    ])->all();
}
```

Attendu : 8

## Explication

`$commande->client` a l'air d'une simple lecture. C'est une requête, envoyée la première fois qu'on demande le client de cette commande. Dans une boucle de 50, cela fait 50 requêtes, plus celle de la liste.

`with('client')` charge tous les clients en une fois, avant la boucle. La ligne 8 ne change pas : elle trouve le client déjà là.

## Correction

```php
public function dernieres(): array
{
    $commandes = Commande::with('client')->latest('id')->take(50)->get();

    return $commandes->map(fn (Commande $commande) => [
        'numero' => $commande->id,
        'total' => $commande->total,
        'client' => $commande->client->nom,
    ])->all();
}
```

## À retenir

Une relation lue dans une boucle, c'est une requête par tour.

## Preuve

Exécuté sur Laravel 13 avec 50 commandes : 51 requêtes avec le code proposé, 2 avec la correction, et le même résultat.
