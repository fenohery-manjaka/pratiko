---
titre: Le dernier jour du mois
type: valider-ou-refuser
techno: SQL
mecanisme: Dates et limites
niveau: Débutant
---

## Contexte

`payee_le` est une colonne `DATETIME` : elle contient le jour **et** l'heure du paiement.

## Étape : choisir

L'IA dit : « Voici le chiffre d'affaires de janvier 2026. »

```sql
SELECT SUM(total) AS chiffre
FROM commandes
WHERE payee_le BETWEEN '2026-01-01'
                   AND '2026-01-31';
```

### [ ] Je valide

> Regarde ce que devient une commande payée le 31 janvier à 10 h.

### [x] Je refuse

> Presque toutes les ventes du 31 janvier manquent.

## Étape : choisir

Que veut dire `'2026-01-31'` pour cette colonne ?

### [x] Le 31 janvier à minuit, au tout début de la journée

### [ ] Le 31 janvier à 23 h 59

> C'est ce qu'on lit en français, pas ce que la base comprend.

### [ ] Toute la journée du 31 janvier

> Un `DATETIME` est un instant précis, jamais une journée.

## Explication

Sans heure, la base ajoute 00:00:00. La période s'arrête donc au début du 31 janvier, et tout ce qui est payé ce jour-là après minuit est oublié. Aucune erreur, juste un chiffre un peu trop bas.

On s'en sort en prenant le jour d'après, **exclu** : cela marche pour tous les mois, sans chercher s'ils ont 28, 30 ou 31 jours.

## Correction

```sql
SELECT SUM(total) AS chiffre
FROM commandes
WHERE payee_le >= '2026-01-01'
  AND payee_le < '2026-02-01';
```

## À retenir

Une période va du premier jour inclus au lendemain exclu.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 avec trois commandes de 100 € : le 5 janvier, le 31 janvier à 10 h et le 1er février. Code proposé : 100 €. Correction : 200 €.
