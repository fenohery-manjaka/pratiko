---
titre: La base lit autrement
type: remettre-dans-l-ordre
techno: SQL
mecanisme: Jointures et regroupements
niveau: Débutant
---

## Contexte

On cherche les clients qui ont payé plus de 100 € en tout.

## Étape : ordonner

La requête commence par `SELECT`, mais la base ne la suit pas de haut en bas. Dans quel ordre raisonne-t-elle ?

```sql
SELECT client_id, SUM(total) AS depense
FROM commandes
WHERE statut = 'payée'
GROUP BY client_id
HAVING SUM(total) > 100
ORDER BY depense DESC;
```

1. Prendre la table `commandes`
2. Garder les commandes payées (`WHERE`)
3. Faire un paquet par client (`GROUP BY`)
4. Garder les paquets de plus de 100 € (`HAVING`)
5. Trier les paquets restants (`ORDER BY`)

## Explication

`WHERE` trie des lignes, avant les paquets. `HAVING` trie des paquets, une fois les sommes faites. C'est pour cela que `WHERE SUM(total) > 100` est refusé : à ce moment-là, aucune somme n'existe encore.

Se tromper d'étage donne une erreur, ou pire, un chiffre plausible mais faux.

## À retenir

`WHERE` filtre des lignes, `HAVING` filtre des paquets.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 : une commande annulée n'entre jamais dans la somme, et `WHERE SUM(total) > 100` est refusé par la base.
