---
titre: L'index ignoré
type: choisir-la-correction
techno: SQL
version: (MySQL 8, MariaDB 10.6)
mecanisme: Volume de données
niveau: Intermédiaire
---

## Contexte

La table `commandes` a des centaines de milliers de lignes, et un index sur `payee_le`. Pourtant, cette requête lit toute la table.

```sql
SELECT id, total
FROM commandes
WHERE YEAR(payee_le) = 2026
  AND MONTH(payee_le) = 3;
```

## Étape : choisir

Quelle version peut se servir de l'index pour aller droit aux bonnes lignes ?

### [x] Une période sur la colonne elle-même

```sql
SELECT id, total
FROM commandes
WHERE payee_le >= '2026-03-01'
  AND payee_le < '2026-04-01';
```

### [ ] Un seul calcul au lieu de deux

```sql
SELECT id, total
FROM commandes
WHERE DATE_FORMAT(payee_le, '%Y-%m') = '2026-03';
```

> Un calcul ou deux, la base doit toujours le refaire pour chaque ligne.

### [ ] Une recherche sur le début de la date

```sql
SELECT id, total
FROM commandes
WHERE payee_le LIKE '2026-03%';
```

> Pour comparer avec un texte, la base convertit chaque date : l'index ne l'aide pas.

## Explication

Un index est une liste triée des valeurs de la colonne. Il répond à « de telle date à telle date », comme un annuaire. Il ne sait rien de `YEAR(payee_le)` : pour connaître l'année, la base doit prendre chaque ligne et calculer.

La règle : laisser la colonne seule d'un côté de la comparaison, et mettre le calcul de l'autre.

## À retenir

Une fonction autour de la colonne, et l'index ne sert plus à la recherche.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 avec 20 000 commandes. `EXPLAIN` annonce une lecture par période de l'index pour la bonne réponse, et une lecture de toute la table pour les trois autres requêtes.
