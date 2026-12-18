---
name: bonnes-pratiques
description: Contrôle des bonnes pratiques de codage dans pratiko - une responsabilité par fichier, pas de doublon, contrats étroits, réglage explicite plutôt que déduit, reprise sans perte, entrées bornées, séparation public / admin / outil. À lancer à CHAQUE plan (rubrique « bonnes pratiques ») et à CHAQUE vérification de code (verification-pre-push, review, reviewer), quelle que soit la taille du lot, et pour « est-ce que ça suit les bonnes pratiques ? ». Un 🔴 bloque « terminé » et le commit.
---

# Bonnes pratiques de codage pratiko

## Rôle

Vérifier que le code prévu (au plan) ou écrit (à la vérification) est
**construit proprement**, pas seulement qu'il marche. Le skill complète
`securite-code` (failles) et `laravel-best-practices` (conventions Laravel) ;
il ne les remplace pas.

## Deux moments

- **Au plan** : remplir la rubrique 4 « bonnes pratiques », une ligne par
  point de la grille : « respecté parce que… » (avec le fichier ou le
  mécanisme réutilisé) ou « corrigé : avant → après ». Un écart trouvé se
  corrige dans le plan avant de le présenter.
- **À la vérification** : appliquer la grille au diff
  (`git diff HEAD -- <fichiers>` + fichiers non suivis du lot). Un écart du lot
  se corrige dans le lot ; un écart vu dans du code non touché va dans
  `docs/problemes-detectes.md` (P0-P3), sans élargir la mission.

## La grille et comment la contrôler

### 1. Une responsabilité par fichier

- Taille des fichiers touchés :
  `git diff --name-only HEAD | xargs -I{} sh -c 'wc -l "{}"' | sort -rn | head`.
  Au-delà de **500 lignes**, le fichier ne reçoit qu'un branchement (appel,
  import, prop, événement) : la logique nouvelle va dans un service, une
  action, un composable (`resources/js/composables/`) ou une fonction pure.
- Contrôleur : validation (Form Request), autorisation (Policy), appel d'un
  service, réponse. Pas de requête complexe, de boucle métier ni de mise en
  forme.
- **Calcul d'un outil** : module JavaScript pur (pas de DOM, pas de Vue, pas
  de `fetch`), qui reçoit des nombres et rend un résultat, testé par Vitest.
  Le composant Vue ne fait qu'afficher et appeler ce module.

### 2. Pas de doublon

- Avant chaque classe, fonction, composant ou table nouvelle : chercher le
  verbe et le nom métier (ex. `rg -i "slug|redirect"`), lire le voisin le plus
  proche.
- Mécanisme voisin trouvé : le réutiliser, ou extraire la partie commune
  (trait, service, composant Blade, composable) et faire passer les deux par
  elle. Jamais recopier en adaptant.
- Mécanismes communs à réutiliser dès qu'ils existent (vérifier avant de les
  citer) : balises SEO et JSON-LD (un composant Blade unique), génération du
  sitemap, création automatique des redirections au changement de slug,
  nettoyage du HTML des articles, conversion des images en WebP, encadré
  « Calcule-le directement », formulaire d'inscription e-mail.

### 3. Contrats étroits

- Une capacité nouvelle = une interface ou un service à part, utilisé
  seulement par ce qui en a besoin ; jamais une méthode imposée à toutes les
  implémentations.
- Composant Vue : des props et des événements nommés, pas d'accès au parent
  ni à `window` pour échanger des données. Un outil reçoit ses valeurs de
  départ par props (lues depuis l'URL partagée).

### 4. Explicite plutôt que déduit

- Un état, un droit ou une option a son propre champ ou réglage, nommé par ce
  qu'il fait. Jamais déduit d'un champ qui veut dire autre chose
  (« publié » ≠ « a une date de publication » ; « indexable » ≠ « publié »).
- Seuils et durées dans `config/*.php`, nommés avec leur unité
  (`contact_retention_days`), jamais en nombre magique. Les repères d'un
  outil (hauteur de marche 16 à 18 cm…) sont des constantes nommées du module
  de calcul, avec leur source en commentaire.

### 5. Reprise sans perte

- Job (redimensionnement d'image, envoi d'e-mail, purge) : relancé, il ne
  refait pas une étape déjà réussie et n'envoie pas deux fois le même e-mail.
- Serveur : une exception attrapée est journalisée (`Log::warning` avec le
  contexte utile, sans donnée personnelle) ou relancée ; un `catch` vide est 🔴.
  Côté navigateur, une fonction accessoire (compteur de calculs, mesure) peut
  échouer en silence mais ne casse jamais l'outil.
- Écritures liées entre elles (slug changé + redirection créée) : dans une
  transaction.

### 6. Entrées validées et bornées

- Toute entrée validée : type, taille, nombre, valeurs permises (liste fermée
  plutôt que texte libre). Champs d'un outil : bornes min / max réalistes,
  message clair hors bornes.
- Fichiers : type réel et taille maximale vérifiés côté serveur ; `throttle`
  sur toute route publique qui écrit (contact, inscription, compteur).
- Pas de `$request->all()` ; cache de page vidé ou invalidé à chaque
  publication.

## Gravité

- 🔴 **bloquant** (pas de « terminé », pas de commit) : logique de plus de
  20 lignes ajoutée dans un fichier de plus de 500 lignes ; mécanisme
  existant recopié ; `catch` vide côté serveur ; calcul d'outil mêlé à
  l'affichage ; bundle admin chargé sur une page publique ; texte utile
  généré par Vue au lieu de Blade ; entrée fichier non bornée.
- 🟠 **important** : à corriger dans le lot, dit dans le verdict s'il reste.
- 🟡 **mineur** : nom peu clair, seuil sans unité, fonction un peu longue.

## Sortie

Section « Bonnes pratiques » du compte rendu (ou rubrique 4 du plan) :

- une ligne par point de la grille : ✅ respecté (comment) ou l'écart avec
  `chemin:ligne`, sa gravité et la correction (faite ou à faire) ;
- **Hors du lot** : entrées ajoutées à `docs/problemes-detectes.md` ;
- **Non vérifié** : ce qui n'a pas pu l'être.

Un 🔴 non corrigé donne `NOT_READY`.
