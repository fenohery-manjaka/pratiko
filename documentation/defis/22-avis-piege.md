---
titre: L'avis piégé
type: relire-une-modification
techno: JavaScript
mecanisme: Données du visiteur
niveau: Intermédiaire
---

## Contexte

N'importe qui peut laisser un avis sur la boutique : un nom, un texte, l'adresse de son site. L'IA devait mettre le nom en gras et ajouter un lien.

## Étape : lignes

Relis la modification. Touche chaque ligne dangereuse.

```diff avis.js
 function afficherAvis(liste, avis) {
   for (const unAvis of avis) {
     const ligne = document.createElement('li');
-    ligne.textContent = `${unAvis.nom} : ${unAvis.texte}`;
+    ligne.innerHTML = `<b>${unAvis.nom}</b> : ${unAvis.texte}`;
+
+    const lien = document.createElement('a');
+    lien.textContent = 'Son site';
+    lien.href = unAvis.site;
+    ligne.append(lien);
     liste.append(ligne);
   }
 }
```

Attendu : 5, 9

## Explication

`innerHTML` lit le texte comme du HTML. Un avis qui contient `<img src=x onerror="…">` exécute son code chez **tous** les visiteurs de la page.

Le lien est plus discret : une adresse peut commencer par `javascript:`. Le code s'exécute alors au clic.

`textContent`, lui, ne fait qu'afficher des lettres : la ligne 8 est sans danger, comme l'ancienne version.

## Correction

```js avis.js
function afficherAvis(liste, avis) {
  for (const unAvis of avis) {
    const ligne = document.createElement('li');
    const nom = document.createElement('b');
    nom.textContent = unAvis.nom;
    ligne.append(nom, ` : ${unAvis.texte}`);

    if (/^https?:\/\//i.test(unAvis.site)) {
      const lien = document.createElement('a');
      lien.textContent = 'Son site';
      lien.href = unAvis.site;
      ligne.append(lien);
    }

    liste.append(ligne);
  }
}
```

## À retenir

Un texte écrit par un visiteur s'affiche avec `textContent`, jamais avec `innerHTML`.

## Preuve

Exécuté dans un vrai navigateur avec un avis piégé. Code proposé : le code de l'avis s'exécute à l'affichage, et celui du lien au clic. Correction : le piège s'affiche comme du texte, et le lien n'est pas créé.
