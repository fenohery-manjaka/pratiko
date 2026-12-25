---
titre: Les trois gestes
type: valider-ou-refuser
techno: Laravel
version: 13
mecanisme: Droits d'accès
niveau: Débutant
---

## Contexte

Un espace client avec un `user_id`. <script>alert(1)</script>

## Étape : choisir

L'IA dit que c'est sécurisé.

```php app/Http/Controllers/FactureController.php
public function show(Facture $facture)
{
    ## pas un titre de fiche
    return view('factures.show', compact('facture'));
}
```

### [ ] Je valide

> Le code ne vérifie jamais le propriétaire.

### [x] Je refuse

## Étape : lignes

Touche la ligne fautive.

Attendu : 1:4, 1:1-2

## Étape : ordonner

Remets dans l'ordre.

1. La requête arrive
2. La Policy répond
3. La page s'affiche

## Explication

Être connecté ne suffit **pas**.

## Correction

```php
Gate::authorize('view', $facture);
```

## À retenir

Connecté ne veut pas dire autorisé.

## Preuve

Exécuté.
