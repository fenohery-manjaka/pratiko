---
titre: L'ancien tarif
type: cadrer-la-demande
techno: Laravel
version: 13
mecanisme: Cache
niveau: Débutant
---

## Contexte

Tu as demandé : « La page des tarifs est lente, mets-la en cache. » Elle est devenue rapide. Lundi, tu changes un prix dans l'administration. Mardi, la page montre toujours l'ancien.

```php
public function tarifs(): array
{
    return Cache::rememberForever('tarifs', fn () => Tarif::query()
        ->pluck('prix', 'nom')
        ->all());
}
```

## Étape : choisir

Quelle phrase, ajoutée à la demande, avait le plus de chances d'éviter ça ?

### [ ] « La page doit être la plus rapide possible. »

> Elle l'est. C'est même pour cela qu'elle ne relit plus jamais les prix.

### [x] « Quand je change un prix, la page doit le montrer tout de suite. »

> Elle dit ce qui doit se passer **après** un changement, le moment que l'IA ne voit pas.

### [ ] « Utilise les bonnes pratiques de Laravel. »

> `rememberForever` en fait partie. Il manque juste le moment où l'oublier.

### [ ] « Explique-moi ton code. »

> Tu aurais peut-être vu le problème. L'IA, elle, aurait décrit le même code.

## Explication

Mettre en cache, c'est décider de deux choses : ce qu'on garde, et **quand on l'oublie**. La demande ne parlait que de la première.

Décris toujours la suite : « et quand la donnée change ? ». Ensuite, essaie toi-même : change un prix, recharge la page.

## Correction

```php app/Models/Tarif.php
protected static function booted(): void
{
    static::saved(fn () => Cache::forget('tarifs'));
    static::deleted(fn () => Cache::forget('tarifs'));
}
```

## À retenir

Un cache se demande avec sa fin : quand faut-il l'oublier ?

## Preuve

Exécuté sur Laravel 13. Code proposé : après le changement, la page montre toujours l'ancien prix. Avec la correction : le nouveau prix, tout de suite. Ce qu'une IA répond peut varier : c'est le code qui est prouvé, pas l'effet de la phrase.
