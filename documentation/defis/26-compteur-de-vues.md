---
titre: Le compteur de vues
type: choisir-la-correction
techno: Laravel
version: 13
mecanisme: Accès simultanés
niveau: Intermédiaire
---

## Contexte

Un article a beaucoup de succès. Le compteur de vues est toujours plus bas que le nombre réel de visites.

```php
public function compter(Article $article): void
{
    $article->vues = $article->vues + 1;
    $article->save();
}
```

## Étape : choisir

Quelle version ne perd aucune vue ?

### [ ] Mettre le tout dans une transaction

```php
public function compter(Article $article): void
{
    DB::transaction(function () use ($article) {
        $article->vues = $article->vues + 1;
        $article->save();
    });
}
```

> Une transaction n'empêche pas deux visites de partir du même nombre.

### [x] Laisser la base ajouter 1

```php
public function compter(Article $article): void
{
    $article->increment('vues');
}
```

### [ ] Relire l'article juste avant

```php
public function compter(Article $article): void
{
    $article->refresh();
    $article->vues = $article->vues + 1;
    $article->save();
}
```

> Le trou est plus petit, mais il est toujours là : entre la lecture et l'écriture.

## Explication

Deux visites lisent 41 en même temps. Chacune calcule 42, chacune écrit 42 : une vue est perdue. Le calcul est fait dans PHP, sur un nombre déjà ancien.

`increment` envoie `SET vues = vues + 1`. C'est la base qui calcule, sur la valeur du moment, une visite après l'autre.

## À retenir

Pour ajouter 1, demande à la base d'ajouter 1.

## Preuve

Exécuté sur Laravel 13 et MySQL 8 : 8 processus comptent chacun 100 vues du même article. Avec `increment` : 800. Avec le code d'origine, la transaction ou la relecture, il en manque à chaque fois.
