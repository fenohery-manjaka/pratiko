---
titre: Les clients introuvables
type: enqueter
techno: SQL
mecanisme: Valeurs NULL
niveau: Intermédiaire
---

## Contexte

Hier, la page « Clients qui n'ont jamais commandé » en montrait 214. Ce matin, elle est vide, sans la moindre erreur.

Une seule chose a changé cette nuit : on peut maintenant commander **sans compte**. Dans ce cas, `commandes.client_id` reste à `NULL`.

## Étape : choisir

Voici la requête de la page. Quelle est la cause ?

```sql
SELECT id, nom
FROM clients
WHERE id NOT IN (
    SELECT client_id
    FROM commandes
);
```

### [x] Une commande sans compte met un `NULL` dans la liste, et `NOT IN` n'est plus jamais vrai

### [ ] Les 214 clients ont commandé cette nuit

> Possible en théorie. Vérifie toujours, mais regarde d'abord ce qui a changé.

### [ ] Il manque un `DISTINCT` : la liste contient des doublons

> Les doublons ne changent rien au résultat d'un `NOT IN`.

### [ ] La table est devenue trop grande et la requête est coupée

> Une requête coupée donne une erreur, pas une liste vide.

## Étape : choisir

Quelle correction tient, même avec d'autres commandes sans compte ?

### [x] Demander s'il existe une commande de ce client

```sql
SELECT c.id, c.nom
FROM clients c
WHERE NOT EXISTS (
    SELECT 1
    FROM commandes o
    WHERE o.client_id = c.id
);
```

### [ ] Écarter les clients sans identifiant

```sql
SELECT id, nom
FROM clients
WHERE id IS NOT NULL
  AND id NOT IN (
    SELECT client_id
    FROM commandes
);
```

> Le `NULL` est dans les commandes, pas dans les clients. La liste reste vide.

## Explication

`id NOT IN (1, NULL)` veut dire « id différent de 1 **et** id différent de `NULL` ». Or, en SQL, comparer avec `NULL` ne donne ni vrai ni faux, mais « inconnu ». La condition n'est donc jamais vraie, et toutes les lignes sont écartées.

`NOT EXISTS` pose la question autrement : « existe-t-il une commande de ce client ? ». Les commandes sans client ne correspondent à personne et ne gênent plus.

## À retenir

Un seul `NULL` dans un `NOT IN`, et le résultat est vide.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 avec 3 clients, dont 1 a commandé. La requête trouve 2 clients, puis 0 dès qu'on ajoute une commande sans compte. Avec `NOT EXISTS` : toujours 2. Avec `id IS NOT NULL` : toujours 0.
