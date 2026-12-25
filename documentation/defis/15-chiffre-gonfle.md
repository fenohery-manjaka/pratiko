---
titre: Le chiffre gonflé
type: trouver-la-ligne
techno: SQL
mecanisme: Jointures et regroupements
niveau: Intermédiaire
---

## Contexte

Chaque commande a un `total`, et une ou plusieurs lignes, une par produit acheté.

L'IA dit : « Pour chaque client, ce qu'il a dépensé et le nombre d'articles achetés. »

## Étape : lignes

Un des deux chiffres est faux. Touche la ligne qui le calcule.

```sql
SELECT c.nom,
       SUM(o.total) AS depense,
       SUM(l.quantite) AS articles
FROM clients c
JOIN commandes o ON o.client_id = c.id
JOIN lignes l ON l.commande_id = o.id
GROUP BY c.id, c.nom;
```

Attendu : 2

## Explication

La jointure avec `lignes` répète la commande autant de fois qu'elle a de lignes. Une commande de 100 € avec 3 produits apparaît 3 fois, et `SUM(o.total)` compte 300 €. Le nombre d'articles, lui, est juste : chaque ligne n'apparaît qu'une fois.

Il faut additionner les lignes **avant** de les joindre : une commande, une ligne.

## Correction

```sql
SELECT c.nom,
       SUM(o.total) AS depense,
       SUM(l.quantite) AS articles
FROM clients c
JOIN commandes o ON o.client_id = c.id
JOIN (
    SELECT commande_id, SUM(quantite) AS quantite
    FROM lignes
    GROUP BY commande_id
) l ON l.commande_id = o.id
GROUP BY c.id, c.nom;
```

## À retenir

Joindre une table « plusieurs » multiplie les lignes, donc les sommes.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 avec une commande de 100 € et trois lignes d'un article. Code proposé : 300 € et 3 articles. Correction : 100 € et 3 articles.
