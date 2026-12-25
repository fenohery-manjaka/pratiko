---
titre: Les chiffres d'un autre
type: enqueter
techno: Laravel
version: 13
mecanisme: Cache
niveau: Intermédiaire
---

## Contexte

Une cliente appelle : son tableau de bord annonce 12 factures, elle en a 3. Le temps de vérifier, tout est redevenu juste. L'après-midi, un autre client signale la même chose.

## Étape : choisir

Voici le code. Quelle est la cause ?

```php
public function index()
{
    $chiffres = Cache::remember('tableau-de-bord', 600, fn () => [
        'factures' => auth()->user()->factures()->count(),
    ]);

    return view('tableau', $chiffres);
}
```

### [x] Le premier client qui passe remplit la mémoire, et les autres lisent ses chiffres

### [ ] `count()` compte les factures de tout le monde

> La relation part bien du client connecté.

### [ ] La session des deux clients a été échangée

> Tout le reste de la page était juste : seul ce chiffre est faux.

### [ ] Dix minutes, c'est trop long : il faut 60 secondes

> Le mauvais chiffre s'afficherait moins longtemps, mais il s'afficherait encore.

## Étape : lignes

Touche la ligne à corriger.

```php
public function index()
{
    $chiffres = Cache::remember('tableau-de-bord', 600, fn () => [
        'factures' => auth()->user()->factures()->count(),
    ]);

    return view('tableau', $chiffres);
}
```

Attendu : 3

## Explication

La clé `'tableau-de-bord'` est la même pour tout le monde. Pendant dix minutes, Laravel ne refait pas le calcul : il ressort la valeur rangée sous cette clé, celle du premier passé. Puis elle expire, et un autre client prend sa place.

Tout ce qui change le résultat doit être dans la clé : le client, mais aussi la langue, le mois affiché, un filtre.

## Correction

```php
public function index()
{
    $cle = 'tableau-de-bord:'.auth()->id();

    $chiffres = Cache::remember($cle, 600, fn () => [
        'factures' => auth()->user()->factures()->count(),
    ]);

    return view('tableau', $chiffres);
}
```

## À retenir

Tout ce qui change le résultat doit être dans la clé.

## Preuve

Exécuté sur Laravel 13. Un client de 12 factures passe d'abord, une cliente de 3 factures ensuite. Code proposé : elle voit 12. Correction : elle voit 3.
