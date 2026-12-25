---
titre: La moyenne des avis
type: predire-le-resultat
techno: SQL
mecanisme: Valeurs NULL
niveau: Débutant
---

## Contexte

Trois clients ont laissé un avis. Leurs notes : 5, 1, et `NULL` pour celui qui a écrit un commentaire sans mettre de note.

## Étape : choisir

Que renvoie cette requête ?

```sql
SELECT COUNT(*) AS avis,
       AVG(note) AS moyenne
FROM avis;
```

### [ ] 3 avis, moyenne 2

> Il faudrait compter l'avis sans note comme un zéro. SQL ne le fait pas.

### [x] 3 avis, moyenne 3

> `COUNT(*)` compte les lignes. `AVG(note)` ne regarde que les notes données : (5 + 1) / 2.

### [ ] 2 avis, moyenne 3

> Ce serait le résultat de `COUNT(note)`, qui saute les `NULL`.

### [ ] 3 avis, moyenne `NULL`

> Une addition avec `NULL` donnerait `NULL`, mais `AVG` saute ces lignes.

## Explication

`COUNT(*)` compte des lignes, `COUNT(note)`, `AVG(note)` et `SUM(note)` ne voient que les valeurs remplies. Les deux chiffres de cette requête ne parlent donc pas des mêmes avis.

Ici, c'est sans doute ce qu'on veut. Mais si l'écran dit « 3 sur 5, d'après 3 avis », il ment : il n'y a que 2 notes.

## Correction

```sql
SELECT COUNT(note) AS notes,
       AVG(note) AS moyenne
FROM avis;
```

## À retenir

`COUNT(*)` compte les lignes, `COUNT(colonne)` compte les valeurs.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 : 3 avis et une moyenne de 3 ; avec la correction, 2 notes et la même moyenne.
