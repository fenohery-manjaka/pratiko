---
titre: Deux retraits en même temps
type: completer-le-code
techno: SQL
mecanisme: Accès simultanés
niveau: Avancé
---

## Contexte

Un compte a 100 €. Deux retraits de 80 € arrivent à la même seconde. Ils doivent passer **l'un après l'autre**, pour que le second voie qu'il ne reste que 20 €.

## Étape : choisir

Quel morceau va à la place de `/* ici */` ?

```sql
START TRANSACTION;

SELECT solde FROM comptes WHERE id = 1 /* ici */;

-- L'application vérifie ici que le solde suffit.

UPDATE comptes SET solde = solde - 80 WHERE id = 1;

COMMIT;
```

### [x] `FOR UPDATE`

> La ligne est réservée dès la lecture : le deuxième retrait attend, puis lit 20 €.

### [ ] Rien : la transaction suffit

> Les deux lisent 100 €, les deux acceptent, et le compte finit à −60 €.

### [ ] `LOCK IN SHARE MODE`

> Les deux ont le droit de lire, puis chacun attend que l'autre lâche. La base en arrête un avec une erreur.

### [ ] `LIMIT 1`

> Il n'y a déjà qu'une ligne, et cela ne réserve rien.

## Explication

Une transaction garantit « tout ou rien », pas « chacun son tour ». Une lecture simple ne bloque personne.

`FOR UPDATE` dit à la base : « je lis cette ligne **pour la modifier** ». Elle la réserve jusqu'au `COMMIT`.

## À retenir

Si tu lis pour décider puis modifier, réserve la ligne dès la lecture.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 avec deux connexions. Sans rien ou avec `LIMIT 1` : le compte finit à −60. Avec `LOCK IN SHARE MODE` : une des deux reçoit l'erreur 1213. Avec `FOR UPDATE` : la deuxième attend, puis lit 20.
