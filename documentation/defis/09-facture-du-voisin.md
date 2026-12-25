---
titre: La facture du voisin
type: valider-ou-refuser
techno: Laravel
version: 13
mecanisme: Droits d'accès
niveau: Débutant
---

## Contexte

Un espace client. Chaque facture a un `user_id`. Il n'y a aucun autre contrôle ailleurs dans le code.

## Étape : choisir

L'IA dit : « Chaque client connecté ne voit que ses propres factures. »

```php routes/web.php
Route::get('/factures/{facture}', [FactureController::class, 'show'])
    ->middleware('auth');
```

```php app/Http/Controllers/FactureController.php
public function show(Facture $facture)
{
    return view('factures.show', compact('facture'));
}
```

### [ ] Je valide

> Essaie de changer le numéro dans l'adresse : la facture d'un autre s'affiche.

### [x] Je refuse

> Un client connecté peut lire la facture d'un autre : il lui suffit de changer le numéro dans l'adresse.

## Étape : choisir

Que manque-t-il ?

### [x] Vérifier que la facture appartient au client connecté

### [ ] Ajouter le middleware `verified`

> Il vérifie que l'adresse e-mail est confirmée, pas à qui est la facture.

### [ ] Remplacer le numéro par un identifiant difficile à deviner

> Plus dur à deviner n'est pas interdit : un lien copié suffit.

## Explication

`auth` répond à une seule question : « es-tu connecté ? ». Il ne vérifie jamais à qui appartient la facture. Laravel charge celle de l'adresse, quelle qu'elle soit, et la méthode l'affiche.

Il faut une deuxième question : « as-tu le droit de voir **cette** facture ? ». C'est le rôle d'une Policy.

## Correction

```php app/Policies/FacturePolicy.php
public function view(User $user, Facture $facture): bool
{
    return $user->id === $facture->user_id;
}
```

```php app/Http/Controllers/FactureController.php
public function show(Facture $facture)
{
    Gate::authorize('view', $facture);

    return view('factures.show', compact('facture'));
}
```

## À retenir

Être connecté ne veut pas dire avoir le droit.

## Preuve

Exécuté sur Laravel 13. Avec le code proposé, le client 10 ouvre la facture du client 20 (réponse 200). Avec la correction, il est refusé (403) et voit toujours la sienne (200).
