---
titre: Le double clic
type: choisir-le-test
techno: JavaScript
mecanisme: Action répétée
niveau: Intermédiaire
---

## Contexte

Un client impatient clique deux fois sur « Payer ». Il est débité deux fois. `envoyerPaiement` met une seconde à répondre, et `envois` compte ses appels.

```js
async function payer() {
  bouton.texte = 'Paiement…';
  await envoyerPaiement();
  bouton.texte = 'Payé';
}
```

## Étape : choisir

Quel test aurait attrapé le problème ?

### [ ] Un paiement part

```js
await payer();

expect(envois).toBe(1);
```

> Un clic, un envoi : il passe.

### [ ] Le bouton finit sur « Payé »

```js
await payer();

expect(bouton.texte).toBe('Payé');
```

> Il vérifie l'affichage, pas le nombre d'envois.

### [x] Deux clics avant la réponse

```js
await Promise.all([payer(), payer()]);

expect(envois).toBe(1);
```

### [ ] Le bouton change de texte tout de suite

```js
const paiement = payer();

expect(bouton.texte).toBe('Paiement…');
await paiement;
```

> Il passe. Changer le texte n'empêche pas de cliquer encore.

## Explication

Le bug n'existe que pendant l'attente. Un test qui attend la fin avant de recommencer ne le verra jamais : il faut lancer le deuxième clic **pendant** le premier.

La correction côté page évite l'accident. Côté serveur, il faut aussi refuser un paiement déjà fait : on ne contrôle jamais ce que le navigateur envoie.

## Correction

```js
let enCours = false;

async function payer() {
  if (enCours) {
    return;
  }

  enCours = true;
  bouton.texte = 'Paiement…';

  try {
    await envoyerPaiement();
    bouton.texte = 'Payé';
  } finally {
    enCours = false;
  }
}
```

## À retenir

Teste la deuxième action pendant la première, pas après.

## Preuve

Exécuté sur Node 22 : seul le troisième test échoue sur le code proposé, avec 2 envois. Les quatre passent avec la correction.
