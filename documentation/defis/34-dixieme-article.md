---
titre: Le dixième article
type: choisir-le-test
techno: JavaScript
mecanisme: Dates et limites
niveau: Débutant
---

## Contexte

La règle : 10 % de remise **à partir de 10 articles**. Un client en achète 10 et n'a pas sa remise.

```js
function remise(quantite) {
  return quantite > 10 ? 0.1 : 0;
}
```

## Étape : choisir

Quel test aurait attrapé le problème ?

### [ ] Un seul article

```js
expect(remise(1)).toBe(0);
```

> Il passe : la fonction a raison pour 1.

### [ ] Neuf articles

```js
expect(remise(9)).toBe(0);
```

> Tout près de la limite, mais du côté où la fonction a raison.

### [x] Dix articles

```js
expect(remise(10)).toBe(0.1);
```

### [ ] Cinquante articles

```js
expect(remise(50)).toBe(0.1);
```

> Il passe : la fonction a raison pour 50.

## Explication

`>` et `>=` donnent le même résultat partout, sauf sur une seule valeur : la limite. Tester 1 et 50 donne deux tests verts et une fausse tranquillité.

Pour chaque règle avec « à partir de », « au plus », « avant le », teste la valeur pile sur la limite, puis celle juste avant.

## Correction

```js
function remise(quantite) {
  return quantite >= 10 ? 0.1 : 0;
}
```

## À retenir

Le bug se cache pile sur la limite : teste cette valeur-là.

## Preuve

Exécuté sur Node 22 : seul le test avec 10 articles échoue sur le code proposé. Les quatre passent avec la correction.
