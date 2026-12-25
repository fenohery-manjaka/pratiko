---
titre: La réponse en retard
type: enqueter
techno: Vue
version: 3
mecanisme: Ordre des réponses
niveau: Avancé
---

## Contexte

Un champ de recherche de clients. Un utilisateur envoie une capture : le champ contient « dupont », la liste montre des Dubois et des Durand. Impossible à refaire au bureau. Il était dans le train.

## Étape : choisir

Voici le code. Quelle est la cause ?

```js
const recherche = ref('');
const resultats = ref([]);

watch(recherche, async (texte) => {
  const reponse = await fetch(`/api/clients?nom=${encodeURIComponent(texte)}`);

  resultats.value = await reponse.json();
});
```

### [x] La réponse pour « du » est arrivée après celle pour « dupont »

> Sur une connexion lente, une vieille réponse peut arriver la dernière, et elle écrase la bonne.

### [ ] `watch` a raté les dernières lettres

> `watch` réagit à chaque changement du champ.

### [ ] Le serveur cherche mal : « dupont » devrait exclure Dubois

> Le serveur a bien répondu, mais à la question d'avant.

### [ ] Le navigateur a gardé une ancienne réponse en mémoire

> L'adresse demandée change à chaque lettre : ce n'est pas la même réponse.

## Étape : choisir

Quelle correction supprime vraiment le problème ?

### [ ] Attendre 300 ms après la dernière touche avant de chercher

> Cela rend le bug plus rare, donc plus dur à trouver. Il existe toujours.

### [x] Ignorer une réponse si le texte a changé depuis

### [ ] Vider la liste au début de chaque recherche

> La vieille réponse arrive après, et remplit la liste vidée.

## Explication

Les requêtes partent dans l'ordre, mais rien ne garantit que les réponses reviennent dans le même ordre. Ici, la dernière **arrivée** gagne, pas la dernière **demandée**.

Vue appelle `onCleanup` juste avant de relancer le `watch` : c'est le bon moment pour marquer l'ancienne demande comme périmée.

## Correction

```js
const recherche = ref('');
const resultats = ref([]);

watch(recherche, async (texte, ancienTexte, onCleanup) => {
  let perime = false;
  onCleanup(() => {
    perime = true;
  });

  const reponse = await fetch(`/api/clients?nom=${encodeURIComponent(texte)}`);
  const clients = await reponse.json();

  if (!perime) {
    resultats.value = clients;
  }
});
```

## À retenir

La dernière réponse reçue n'est pas forcément la bonne.

## Preuve

Exécuté sur Vue 3.5 avec une réponse « du » retardée. Code proposé : la liste affiche « du » alors que le champ contient « dupont ». Correction : la liste affiche « dupont ».
