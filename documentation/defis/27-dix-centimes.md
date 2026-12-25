---
titre: Trois fois dix centimes
type: choisir-la-correction
techno: SQL
mecanisme: Types et conversions
niveau: Débutant
---

## Contexte

La colonne `prix` est de type `FLOAT`. Trois articles à 0,10 €, et la base refuse de dire que le total fait 0,30 €.

```sql
SELECT SUM(prix) = 0.30 AS juste
FROM lignes;
```

Le résultat est `0`, c'est-à-dire faux.

## Étape : choisir

Les prix restent écrits en euros. Quel type donner à la colonne ?

### [x] `DECIMAL(10, 2)`

> Un nombre exact, avec deux chiffres après la virgule.

### [ ] `DOUBLE`

> Plus précis que `FLOAT`, mais toujours approché : 0,10 n'y existe pas exactement.

### [ ] `VARCHAR(10)`

> Le texte est exact, mais pour additionner, la base le retransforme en nombre approché.

### [ ] `INT`

> 0,10 € deviendrait 0. Un entier convient si on compte en centimes, mais alors tout le code doit le savoir.

## Explication

`FLOAT` et `DOUBLE` rangent les nombres en base 2. Dans cette base, 0,10 ne tombe jamais juste, comme 1/3 en base 10. Chaque somme ajoute un peu d'erreur, et un jour la facture ne correspond plus au paiement.

`DECIMAL` range les chiffres tels qu'on les écrit. C'est le type de l'argent.

## Correction

```sql
ALTER TABLE lignes
    MODIFY prix DECIMAL(10, 2) NOT NULL;
```

## À retenir

L'argent se range en `DECIMAL`, ou en centimes entiers.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 avec trois lignes à 0,10 : seule la colonne en `DECIMAL(10, 2)` donne un total égal à 0,30.
