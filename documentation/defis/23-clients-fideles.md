---
titre: Les clients fidèles
type: relire-une-modification
techno: SQL
mecanisme: Dates et limites
niveau: Intermédiaire
---

## Contexte

La règle : un cadeau pour chaque client qui a payé **1 000 € ou plus en 2026**. `payee_le` contient le jour et l'heure. L'IA a « rendu la requête plus lisible ».

## Étape : lignes

Relis la modification. Touche chaque changement qui casse la règle.

```diff
 SELECT client_id, SUM(total) AS depense
 FROM commandes
 WHERE payee_le >= '2026-01-01'
-  AND payee_le < '2027-01-01'
+  AND payee_le <= '2026-12-31'
 GROUP BY client_id
-HAVING SUM(total) >= 1000
+HAVING SUM(total) > 1000
 ORDER BY depense DESC;
```

Attendu : 4-5, 7-8

## Explication

`<= '2026-12-31'` s'arrête au 31 décembre **à minuit** : les achats du dernier jour disparaissent.

`> 1000` oublie le client qui a payé 1 000 € tout juste. La règle dit « ou plus ».

Les deux erreurs se cachent au même endroit : juste sur la limite. C'est là qu'il faut essayer un exemple.

## Correction

```sql
SELECT client_id, SUM(total) AS depense
FROM commandes
WHERE payee_le >= '2026-01-01'
  AND payee_le < '2027-01-01'
GROUP BY client_id
HAVING SUM(total) >= 1000
ORDER BY depense DESC;
```

## À retenir

Quand une limite change, essaie la valeur qui tombe pile dessus.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 avec trois clients : 1 500 € en juin, 1 000 € tout juste, et 1 200 € payés le 31 décembre à 18 h. Avant la modification : 3 clients. Après : 1 seul.
