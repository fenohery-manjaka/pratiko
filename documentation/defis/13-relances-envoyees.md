---
titre: Les relances « envoyées »
type: trouver-la-ligne
techno: JavaScript
mecanisme: Attente asynchrone
niveau: Débutant
---

## Contexte

Un bouton « Relancer les clients ». `envoyerEmail` renvoie une promesse, qui échoue si l'e-mail ne part pas.

L'IA dit : « Le message de confirmation est renvoyé une fois toutes les relances parties. »

## Étape : lignes

Le message s'affiche avant qu'un seul e-mail soit parti. Touche la ligne responsable.

```js
async function envoyerRelances(clients) {
  clients.forEach(async (client) => {
    await envoyerEmail(client.email);
  });

  return `${clients.length} relances envoyées`;
}
```

Attendu : 2

## Explication

`forEach` ignore ce que renvoie la fonction qu'on lui donne. Ici, elle renvoie une promesse : personne ne l'attend. Le `await` met en pause la petite fonction fléchée, pas `envoyerRelances`.

Et si un envoi échoue, le message annonce quand même que tout est parti.

Avec `for...of`, le `await` est directement dans `envoyerRelances`, qui attend donc chaque envoi. Pour tout envoyer en même temps, `await Promise.all(clients.map(…))` attend aussi.

## Correction

```js
async function envoyerRelances(clients) {
  for (const client of clients) {
    await envoyerEmail(client.email);
  }

  return `${clients.length} relances envoyées`;
}
```

## À retenir

`forEach` n'attend jamais.

## Preuve

Exécuté sur Node 22 avec 3 clients. Code proposé : 0 e-mail parti quand le message est renvoyé, et le même message si un envoi échoue. Correction : 3 partis, et une erreur si un envoi échoue.
