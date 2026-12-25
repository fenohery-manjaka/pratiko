---
titre: L'e-mail parti trop tôt
type: predire-le-resultat
techno: Laravel
version: 13
mecanisme: Erreurs et reprises
niveau: Intermédiaire
---

## Contexte

Une boutique. Le stock du produit est déjà à 0, et la base interdit un stock négatif : la dernière ligne lève donc une erreur. L'e-mail est envoyé tout de suite, sans file d'attente.

## Étape : choisir

Que se passe-t-il ?

```php
DB::transaction(function () use ($commande) {
    $commande->update(['statut' => 'payée']);

    Mail::to($commande->email)
        ->send(new CommandePayee($commande));

    $commande->produit->decrement('stock');
});
```

### [ ] Rien n'est enregistré, aucun e-mail ne part

> La transaction annule la base. Elle ne peut pas rattraper un e-mail.

### [x] La commande reste impayée, mais le client a reçu l'e-mail

> La base revient en arrière, l'e-mail est déjà parti.

### [ ] La commande est payée, seul le stock n'a pas bougé

> Une transaction, c'est tout ou rien : le changement de statut est annulé aussi.

### [ ] La commande est payée et l'e-mail part, l'erreur est ignorée

> L'erreur annule la transaction, puis remonte à l'application.

## Explication

Une transaction protège la base de données, et rien d'autre. Un e-mail, un paiement ou un fichier écrit pendant la transaction ne s'annule pas.

La règle : d'abord réussir tout ce qui est en base, ensuite prévenir le monde extérieur. `DB::afterCommit` attend que la transaction soit vraiment validée.

## Correction

```php
DB::transaction(function () use ($commande) {
    $commande->update(['statut' => 'payée']);
    $commande->produit->decrement('stock');

    DB::afterCommit(fn () => Mail::to($commande->email)
        ->send(new CommandePayee($commande)));
});
```

## À retenir

Une transaction n'annule que la base.

## Preuve

Exécuté sur Laravel 13. Code proposé : statut inchangé et 1 e-mail envoyé. Correction : statut inchangé et aucun e-mail ; avec du stock, la commande est payée et l'e-mail part.
