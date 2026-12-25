---
titre: Les doublons effacés
type: cadrer-la-demande
techno: SQL
mecanisme: Jointures et regroupements
niveau: Intermédiaire
---

## Contexte

Tu as demandé : « Supprime les clients en double. » L'IA a rendu cette requête. Après l'avoir lancée, les clients en double ont disparu. Tous, y compris la fiche qu'il fallait garder.

```sql
DELETE FROM clients
WHERE email IN (
    SELECT email
    FROM (
        SELECT email
        FROM clients
        GROUP BY email
        HAVING COUNT(*) > 1
    ) AS doublons
);
```

## Étape : choisir

Quelle demande avait le plus de chances d'éviter ça ?

### [ ] « Supprime les clients en double, sans faire d'erreur. »

> Pour l'IA, il n'y a pas d'erreur : elle a supprimé les clients en double.

### [x] « Pour chaque e-mail en double, garde la fiche la plus ancienne. Montre-moi d'abord les lignes qui partiraient. »

> Elle dit quoi **garder**, et donne une chance de voir le résultat avant.

### [ ] « Supprime les clients en double avec une requête rapide. »

> Elle effacera trop, mais vite.

### [ ] « Supprime les clients en double. C'est très important. »

> L'importance ne dit pas quelle fiche garder.

## Explication

« Supprimer les doublons » a deux sens : enlever les copies en trop, ou enlever tout ce qui est en double. Tu pensais au premier, l'IA a écrit le second.

Pour tout ce qui efface ou modifie en masse, demande toujours deux choses : ce qui doit **rester**, et une liste à relire avant. Puis lance la requête sur une copie, avec une sauvegarde. La phrase aide, elle ne remplace pas ces précautions.

## Correction

```sql
DELETE copie
FROM clients AS copie
JOIN clients AS gardee
  ON gardee.email = copie.email
 AND gardee.id < copie.id;
```

## À retenir

Avant d'effacer, dis ce qui doit rester, et regarde la liste.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 avec quatre fiches, dont trois pour la même adresse. Requête proposée : il reste 1 fiche. Correction : il en reste 2, dont la plus ancienne des trois.
