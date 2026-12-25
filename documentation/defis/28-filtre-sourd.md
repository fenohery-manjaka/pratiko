---
titre: Le filtre sourd
type: choisir-la-correction
techno: Vue
version: 3
mecanisme: Réactivité
niveau: Intermédiaire
---

## Contexte

Quand on change de ville, la liste devrait se recharger. Il ne se passe rien, et la console est vide.

```js
const filtres = reactive({ ville: '', page: 1 });

watch(() => filtres, () => charger());
```

## Étape : choisir

Quelle version recharge la liste à **chaque** changement d'un filtre ?

### [x] Surveiller l'objet réactif directement

```js
const filtres = reactive({ ville: '', page: 1 });

watch(filtres, () => charger());
```

### [ ] Lancer aussi la fonction au départ

```js
const filtres = reactive({ ville: '', page: 1 });

watch(() => filtres, () => charger(), { immediate: true });
```

> La liste se charge une fois, au départ, puis plus jamais.

### [ ] Surveiller la ville

```js
const filtres = reactive({ ville: '', page: 1 });

watch(filtres.ville, () => charger());
```

> `filtres.ville` est un simple texte, lu une fois. Vue affiche un avertissement et ne surveille rien.

## Explication

`() => filtres` renvoie toujours le même objet. Vue compare « avant » et « après », voit la même boîte, et ne regarde pas dedans.

En donnant `filtres` lui-même, Vue surveille tout son contenu. On peut aussi viser une seule valeur avec une fonction : `() => filtres.ville`.

## À retenir

`watch` compare la boîte, pas son contenu, sauf si tu lui donnes l'objet réactif.

## Preuve

Exécuté sur Vue 3.5, en changeant la ville puis la page. Bonne réponse : 2 chargements. Code d'origine : 0. Avec `immediate` : 1, au départ seulement. Avec `filtres.ville` : 0.
