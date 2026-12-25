---
titre: L'export trop lourd
type: cadrer-la-demande
techno: Laravel
version: 13
mecanisme: Volume de données
niveau: Intermédiaire
---

## Contexte

Tu as demandé : « Écris l'export des clients en CSV. » L'IA a rendu ce code. Il marche chez toi, avec 20 clients. En ligne, avec 100 000 clients, PHP s'arrête : plus de mémoire.

```php
public function exporter(string $chemin): void
{
    $fichier = fopen($chemin, 'w');

    foreach (Client::all() as $client) {
        fputcsv($fichier, [$client->nom, $client->email], escape: '');
    }

    fclose($fichier);
}
```

## Étape : choisir

Quelle phrase, ajoutée à la demande, avait le plus de chances d'éviter ça ?

### [ ] « Écris un code propre, optimisé et professionnel. »

> Personne ne sait ce que cela veut dire, l'IA non plus. Ce code est déjà propre.

### [x] « Il y a 100 000 clients et PHP a 128 Mo de mémoire. »

> Un fait chiffré, qu'on peut vérifier. L'IA ne pouvait pas le deviner.

### [ ] « Ajoute des commentaires et des types partout. »

> Le même problème, mieux présenté.

### [ ] « Vérifie bien ton code avant de répondre. »

> Le code est juste pour ce qu'elle sait. Il lui manque une information, pas une relecture.

## Explication

`Client::all()` charge tous les clients en mémoire d'un coup. Avec 20, c'est la bonne solution. L'IA a répondu à la question posée : c'est la **taille** qui manquait.

Donne les chiffres que toi seul connais : combien de lignes, quelle mémoire, combien de temps. Cela aide beaucoup. Cela ne garantit rien : relis quand même, et essaie avec le vrai volume.

## Correction

```php
public function exporter(string $chemin): void
{
    $fichier = fopen($chemin, 'w');

    foreach (Client::query()->lazyById(1000) as $client) {
        fputcsv($fichier, [$client->nom, $client->email], escape: '');
    }

    fclose($fichier);
}
```

## À retenir

Donne des chiffres, pas des adjectifs.

## Preuve

Exécuté sur Laravel 13 avec 100 000 clients et 128 Mo. Code proposé : arrêt, mémoire épuisée. Avec `lazyById` : 100 000 lignes écrites. Ce qu'une IA répond peut varier : c'est le code qui est prouvé, pas l'effet de la phrase.
