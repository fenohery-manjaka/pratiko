---
titre: Le bon jeu d'essai
type: choisir-le-test
techno: SQL
mecanisme: Jointures et regroupements
niveau: Intermédiaire
---

## Contexte

L'IA dit : « Tous les clients, avec leur nombre de commandes payées, et 0 pour ceux qui n'en ont pas. »

```sql
SELECT c.nom, COUNT(o.id) AS payees
FROM clients c
LEFT JOIN commandes o ON o.client_id = c.id
WHERE o.statut = 'payée'
GROUP BY c.id, c.nom;
```

## Étape : choisir

Tu veux l'essayer avant de la croire. Quelles données montrent qu'elle est fausse ?

### [ ] Un client avec deux commandes payées

> Résultat : 2. Juste.

### [ ] Deux clients avec une commande payée chacun

> Résultat : 1 et 1. Juste.

### [ ] Un client avec une commande payée et une annulée

> Résultat : 1. Juste.

### [x] Un client qui n'a aucune commande

> Il devrait apparaître avec 0. Il n'apparaît pas.

## Explication

`LEFT JOIN` garde bien le client sans commande, avec `NULL` dans les colonnes de la commande. Mais `WHERE o.statut = 'payée'` passe **après**, et `NULL` n'est pas « payée » : la ligne est jetée. Le `LEFT` ne sert plus à rien.

La condition sur la commande doit aller dans la jointure.

Avec des données où tout le monde a commandé, la requête paraît parfaite. Le bon jeu d'essai contient toujours le cas « rien ».

## Correction

```sql
SELECT c.nom, COUNT(o.id) AS payees
FROM clients c
LEFT JOIN commandes o ON o.client_id = c.id
                     AND o.statut = 'payée'
GROUP BY c.id, c.nom;
```

## À retenir

Un filtre sur la table de droite dans le `WHERE` annule le `LEFT JOIN`.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 avec les quatre jeux de données : la requête proposée et la correction ne diffèrent que pour le client sans commande.
