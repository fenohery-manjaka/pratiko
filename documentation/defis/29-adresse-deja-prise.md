---
titre: L'adresse déjà prise
type: completer-le-code
techno: Laravel
version: 13
mecanisme: Données du visiteur
niveau: Débutant
---

## Contexte

Un client modifie son profil. Deux comptes ne peuvent pas avoir la même adresse e-mail, mais il doit pouvoir garder la sienne.

## Étape : choisir

Quel morceau va à la place de `/* ici */` ?

```php
$request->validate([
    'email' => ['required', 'email', /* ici */],
]);
```

### [x] Unique, sauf pour le client connecté

```php
Rule::unique('users')->ignore($request->user())
```

### [ ] Unique, tout simplement

```php
'unique:users'
```

> Il change juste son nom, et le formulaire lui répond que son adresse est déjà prise : par lui.

### [ ] Unique, sauf pour le compte envoyé par le formulaire

```php
Rule::unique('users')->ignore($request->input('id'))
```

> Le visiteur choisit lui-même le compte à ignorer : il met celui d'un autre, et son adresse passe.

### [ ] Présente dans la table

```php
'exists:users'
```

> C'est l'inverse : seule une adresse déjà connue serait acceptée.

## Explication

`unique` cherche l'adresse dans toute la table, y compris sur la ligne du client. `ignore` retire **sa** ligne de la recherche.

L'important est d'où vient l'identifiant à ignorer. La personne connectée vient du serveur : elle est sûre. Un champ du formulaire vient du visiteur : il y met ce qu'il veut, même si le champ est caché.

## À retenir

Un identifiant envoyé par le visiteur n'est jamais une preuve.

## Preuve

Exécuté sur Laravel 13. Bonne réponse : le client garde son adresse, et celle d'un autre est refusée. `unique:users` refuse la sienne. Avec l'`id` du formulaire, l'adresse d'un autre est acceptée.
