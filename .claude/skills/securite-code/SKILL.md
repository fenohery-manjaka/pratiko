---
name: securite-code
description: Revue de sécurité systématique de tout code modifié dans pratiko (Laravel + Blade public + admin Vue/Inertia) - droits de l'admin, HTML des articles, XSS, injections, CSRF, formulaires publics, cache de page, redirections, uploads, secrets, RGPD, dépendances. À lancer à CHAQUE vérification de code (verification-pre-push, review, reviewer) et pour « audit sécurité », « y a-t-il une faille ? ». Une faille dans le lot se corrige dans le lot ; une faille vue hors du lot ne se corrige pas : elle s'écrit dans docs/problemes-detectes.md.
---

# Sécurité du code pratiko

## Rôle

Chercher, sur le changement en cours, tout ce qu'un attaquant pourrait
exploiter : un visiteur anonyme (formulaires, compteur, URL partagée d'un
outil), un robot de spam, un rédacteur qui tente une action d'administrateur,
un contenu collé dans l'éditeur qui contient du script.

Le skill ne remplace pas « Review du diff Git » (`review`) ni l'agent
`reviewer` : il leur fournit la grille de sécurité.

## Étape 1 — Périmètre

- **Dans le lot** : les lignes ajoutées ou modifiées (`git diff HEAD -- <fichiers>`
  et fichiers non suivis du lot), plus le code qu'elles appellent ou qui les
  appelle quand la faille en dépend.
- **Hors du lot** : tout code lu en chemin et non modifié par le lot.

Une faille dans le lot se corrige dans le lot. Une faille hors du lot ne se
corrige jamais d'office : étape 4.

## Étape 2 — Suivre la donnée

Pour chaque fichier du lot, partir de ce qui vient de l'extérieur et suivre
jusqu'à l'usage dangereux.

Entrées à risque : `request()` / `$request->…`, paramètres de route et de
requête (valeurs d'un outil dans l'URL : `?h=280&l=350`), en-têtes, cookies,
formulaires publics (contact, inscription), compteur d'usage d'un outil,
corps HTML venu de Tiptap, fichiers envoyés à la médiathèque, champs SEO,
slugs, réglages (codes AdSense), props et `fetch` côté Vue.

Usages dangereux : requête SQL, rendu HTML (Blade, `v-html`, JSON-LD), URL de
redirection, chemin de fichier, commande système, écriture dans les logs,
contenu mis en cache de page.

## Étape 3 — La grille

Chaque point : ce qu'on cherche → ce qui est attendu dans pratiko.

1. **Droits de l'admin** : route `/admin` sans `auth` ou sans sa Policy ;
   action réservée à l'administrateur (publier, réglages, utilisateurs,
   redirections, export des abonnés) accessible à un rédacteur ; brouillon ou
   prévisualisation visible sans connexion.
2. **Accès aux données d'autrui (IDOR)** : un rédacteur qui modifie le
   brouillon d'un autre en changeant l'id ; lien de désinscription ou de
   confirmation qui accepte un id au lieu d'un jeton long et aléatoire.
3. **Routes publiques** : formulaire ou compteur sans `throttle` ni
   anti-spam (pot de miel, délai) ; route ajoutée aux exceptions CSRF ;
   compteur d'outil qui accepte n'importe quel `tool_id` ou un nombre envoyé
   par le client.
4. **Injection SQL** : `DB::raw`, `whereRaw`, `orderByRaw` construits par
   concaténation ; colonne ou sens de tri venu du client sans liste blanche ;
   `LIKE` sans échappement de `%` / `_` (recherche V2).
5. **XSS** : `{!! !!}` en Blade ou `v-html` en Vue sur autre chose que le HTML
   d'article nettoyé à l'enregistrement (liste blanche de balises et
   d'attributs, pas de `on*`, pas de `javascript:`) ; titre, slug, texte
   alternatif, champs SEO sont des données non sûres ; JSON-LD ou données
   passées à Vue sans `@json` / `Js::from` (`JSON_HEX_TAG`). Seule exception
   admise : le code AdSense des réglages, saisi par l'administrateur seul.
6. **Remplissage de masse** : `$request->all()` passé à `create()`,
   `update()`, `fill()` ; `$guarded = []` sur un modèle qui reçoit des
   données du client ; champ `role`, `status`, `author_id` modifiable par un
   rédacteur.
7. **Cache de page** : une page mise en cache qui contient un contenu propre
   à une session (nom de l'admin connecté, jeton CSRF d'un autre, message
   flash, brouillon) ; cache servi à un admin connecté sur une
   prévisualisation ; cache pas vidé après dépublication.
8. **Redirection ouverte** : `redirect()` vers une URL venue du client ;
   table `redirects` dont `to_path` accepte une URL externe ou `//domaine`
   → chemins internes commençant par `/` seulement.
9. **Fichiers et uploads** : type réel (pas l'extension seule) et taille
   maximale vérifiés côté serveur ; SVG refusé ou nettoyé ; nom de fichier
   régénéré ; aucun chemin construit avec une donnée client (`../`) ; aucun
   fichier exécutable servi depuis `public/` ou `storage/`.
10. **Secrets et données personnelles (RGPD)** : e-mail, message de contact
    ou `request()->all()` écrit dans les logs ou une exception ; secret en dur
    dans le code ; secret renvoyé au front ; adresse IP stockée par le
    compteur d'usage (interdit : compteur par jour sans donnée personnelle) ;
    message de contact conservé au-delà de 12 mois.
11. **Consentement et publicité** : script AdSense ou cookie publicitaire
    chargé avant le choix du visiteur ; lien « Gérer mes cookies » cassé ;
    annonce sur Contact, Confidentialité, Mentions légales ou l'admin.
12. **Authentification** : limite de tentatives de connexion ; double
    authentification de l'administrateur active ; régénération de session ;
    jeton de confirmation d'inscription à usage unique ; comparaison de secret
    par `hash_equals`.
13. **Commandes et code dynamique** : `exec`, `shell_exec`, `eval`,
    `unserialize` sur une donnée externe (préférer `json_decode`).
14. **Dépendances** : nouveau paquet Composer ou npm → `composer audit` /
    `npm audit --omit=dev` ; version connue comme vulnérable.

Ne rien signaler sans scénario concret : qui attaque, par quelle requête, ce
qu'il obtient. Un motif dangereux protégé en amont (donnée déjà nettoyée,
liste blanche) se note comme vérifié, pas comme faille.

## Étape 4 — Faille hors du lot

Ne pas la corriger. L'écrire dans `docs/problemes-detectes.md` (le créer s'il
n'existe pas), préfixée **[Sécurité]**, classée P0 à P3 :

1. Chercher d'abord si elle y est déjà (`rg` sur le fichier et la fonction).
   Si oui, compléter l'entrée par un paragraphe daté.
2. Sinon, ajouter une entrée : date, gravité, `fichier:ligne`, scénario
   d'attaque, correction proposée.
3. La citer dans le compte rendu de la mission (une ligne).

## Sortie

Section « Sécurité » du compte rendu :

- **Failles du lot** : 🔴 bloquante / 🟠 importante / 🟡 mineure, chacune avec
  `chemin:ligne`, scénario d'attaque et correction (faite ou à faire).
  Une faille 🔴 non corrigée donne `NOT_READY`.
- **Vérifié sans faille** : les points de la grille réellement contrôlés, en
  une ligne.
- **Hors du lot** : entrées ajoutées à `docs/problemes-detectes.md`.
- **Non vérifié** : ce qui n'a pas pu l'être.
