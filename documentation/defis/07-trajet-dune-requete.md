---
titre: Le trajet d'une requête
type: remettre-dans-l-ordre
techno: Laravel
version: 13
mecanisme: Droits d'accès
niveau: Intermédiaire
---

## Contexte

Un client enregistre une facture. Chaque étape peut arrêter la requête avant la suivante.

## Étape : ordonner

Dans quel ordre Laravel passe-t-il par ces étapes ?

```php routes/web.php
Route::put('/factures/{facture}', [FactureController::class, 'update'])
    ->middleware('auth');
```

```php app/Http/Controllers/FactureController.php
public function update(FactureRequest $request, Facture $facture)
{
    $facture->update($request->validated());

    return back();
}
```

1. Le middleware `auth` vérifie qu'on est connecté
2. Laravel charge la facture demandée dans l'adresse
3. `FactureRequest::authorize()` dit si on a le droit
4. `FactureRequest::rules()` vérifie les champs
5. Le contrôleur enregistre la facture

## Explication

Connecté ? La facture existe-t-elle ? As-tu le droit ? Tes champs sont-ils bons ? Alors seulement, on écrit.

Cet ordre protège : quelqu'un qui n'a pas le droit est arrêté avant que l'application lui explique ce qui ne va pas dans ses champs.

## Correction

```php app/Http/Requests/FactureRequest.php
public function authorize(): bool
{
    return $this->user()->id === $this->route('facture')->user_id;
}

public function rules(): array
{
    return ['total' => ['required', 'integer', 'min:0']];
}
```

## À retenir

Le droit se vérifie avant les champs, et bien avant l'écriture.

## Preuve

Exécuté sur Laravel 13. Sans connexion : renvoi vers la connexion, même pour une facture qui n'existe pas. Connecté : 404 si elle n'existe pas, 403 si elle est à un autre même avec un champ faux, 422 si c'est la sienne avec un champ faux.
