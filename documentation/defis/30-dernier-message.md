---
titre: Le dernier message
type: completer-le-code
techno: SQL
mecanisme: Jointures et regroupements
niveau: Avancé
---

## Contexte

Une messagerie. On veut le **dernier** message de **chaque** client.

## Étape : choisir

Quel morceau va à la place de `/* ici */` ?

```sql
SELECT client_id, texte
FROM (
    SELECT client_id, texte,
           ROW_NUMBER() OVER (/* ici */) AS rang
    FROM messages
) AS classes
WHERE rang = 1;
```

### [x] Un classement par client, du plus récent au plus ancien

```sql
PARTITION BY client_id ORDER BY envoye_le DESC
```

### [ ] Un classement du plus récent au plus ancien

```sql
ORDER BY envoye_le DESC
```

> Un seul classement pour tout le monde : on obtient un seul message, le dernier de tous.

### [ ] Un classement par client, dans l'ordre des dates

```sql
PARTITION BY client_id ORDER BY envoye_le
```

> Le rang 1 est alors le **premier** message de chaque client.

### [ ] Un classement par date, trié par client

```sql
PARTITION BY envoye_le ORDER BY client_id
```

> Un paquet par instant : presque tous les messages ont le rang 1.

## Explication

`PARTITION BY` dit « recommence à compter pour chaque… ». `ORDER BY` dit qui a le rang 1. Il suffit de lire la demande à voix haute : le **dernier** (`envoye_le DESC`) de **chaque client** (`PARTITION BY client_id`).

Un `GROUP BY client_id` avec `MAX(envoye_le)` donne la bonne date, mais pas le texte qui va avec.

## À retenir

« De chaque » se dit `PARTITION BY`, « le dernier » se dit `ORDER BY … DESC`.

## Preuve

Exécuté sur MySQL 8 et MariaDB 10.6 avec deux clients et quatre messages : seule la bonne réponse rend le dernier message de chacun.
