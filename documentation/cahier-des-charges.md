# Cahier des charges du site d'outils et de contenus

Dec 14, 2026 · @Fenoherym

**Corrigé le 22 décembre 2026 :** pratiko couvre plusieurs domaines. Le chantier n'est pas le thème du site ; le calcul d'escalier est un outil parmi d'autres.

**Complété le 25 décembre 2026 :** le jeu « Reste le boss de ton code », le compte membre unique, « Mon espace » et les suggestions entrent en V1 (section Défis, comptes et suggestions). Les trois outils de la V1 sont l'escalier, le jeu et le prix de vente ; le tarif de freelance passe après le lancement.

## Résumé et principes

**pratiko, c'est l'endroit où on règle un problème concret en quelques minutes : un outil gratuit pour le faire, un guide pour le comprendre, une formation pour aller plus loin.**

C'est une plateforme de contenus sur plusieurs domaines : un blog, des outils gratuits, puis des mini-formations et une liste d’e-mails, tous gérés par le même CMS. Il vit d'abord de Google AdSense, puis d'une offre payante. La V1 se limite au nécessaire pour publier : trois outils, une quinzaine d'articles, les pages légales et un CMS simple.

- **Plusieurs domaines, ouverts un par un :** la marque et le design ne représentent aucun métier. Chaque domaine est bien rempli avant d'ouvrir le suivant, pour que Google le prenne au sérieux.
- **L'outil attire, l'article explique, la formation se vend :** chaque article renvoie vers au moins un outil.
- **Contenu rédigé par Claude, relu et enrichi par toi :** exemples faits avec tes outils, captures, remarques personnelles.
- **Construire petit, mesurer, puis ajouter :** rien n'entre en V1 s'il ne sert pas à publier ou à mesurer.
- **Budget de départ sous 100 $** pour la première année, nom de domaine et hébergement compris.

Domaine de lancement : argent et travail (section Domaines et premiers outils). Le calcul d'escalier, déjà construit, est rangé dans le domaine Maison.

## Modules de la plateforme

pratiko est une plateforme de contenus, pas un simple site d’outils. Une même application Laravel et un même CMS gèrent tous les modules ci-dessous. La V1 en active cinq, les autres sont prévus dans le code et la base dès le départ pour ne rien casser plus tard.

| Module | Rôle | En V1 | Plus tard |
| --- | --- | --- | --- |
| Blog | Articles qui répondent aux questions de chaque domaine et renvoient vers les outils | Articles, catégories, auteur, articles liés | Guides piliers, séries, mise à jour datée, commentaires |
| Outils | Outils gratuits (calculer, créer, convertir) qui attirent les visiteurs depuis Google | 3 outils : calcul d’escalier, jeu de défis, prix de vente et marge | 1 outil par mois, versions avancées payantes |
| Défis | Jeu où un développeur garde la main sur le code écrit par l'IA | 40 défis, 10 types, PHP/Laravel, JavaScript/Vue et SQL | D'autres technos, un article par mécanisme |
| Suggestions | Proposer l'étape suivante juste après un résultat | Réglées à la main dans le CMS | Selon les clics mesurés |
| Domaines et catégories | Pages qui regroupent articles et outils d’un même sujet | Catégories du blog avec texte d’introduction | Pages domaine qui mêlent outils, articles et formations |
| Médias | Images, schémas, captures, PDF | Médiathèque avec texte alternatif et WebP | Vidéos (YouTube MJ Stack), fichiers téléchargeables |
| SEO | Balises, sitemap, données structurées, redirections | Complet dès la V1 | Suivi des positions, audit automatique des pages |
| Comptes et rôles | Accès au CMS et, à part, espace des visiteurs | Administrateur (rôle rédacteur prévu) ; compte membre unique et facultatif, séparé du CMS | Rédacteurs invités |
| Liste d’e-mails | Garder le contact avec les visiteurs | Formulaire d’inscription simple | Guide offert, envois réguliers, séquences |
| Formations | Mini-formations gratuites puis payantes | Non | Cours, leçons, progression, paiement |
| Monétisation | Revenus du site | AdSense et bannière de consentement | Affiliation, formations, offre payante |
| Statistiques | Savoir ce qui marche | Mesure sans cookie et compteur de calculs | Tableau de bord par article et par outil |

Nom de code et nom du dépôt : pratiko. Le nom de marque final reste à choisir. MJ Stack, ta chaîne YouTube, peut figurer comme éditeur dans le pied de page.

## Objectifs et indicateurs

La V1 vise un site accepté par AdSense et des premières visites venues de Google, pas encore un revenu stable. Les chiffres ci-dessous sont des repères de départ, à ajuster après trois mois de mesures.

| Étape | Objectif | Indicateur | Repère |
| --- | --- | --- | --- |
| Mise en ligne V1 | Site publié et indexé | Pages indexées (Search Console) | 3 outils + 15 articles indexés |
| Mois 1 à 3 | Régularité de publication | Articles publiés par semaine | 2 par semaine |
| Mois 1 à 3 | Validation AdSense | Statut du compte AdSense | Compte approuvé |
| Mois 3 à 6 | Premières visites | Clics depuis Google par mois | 1 000 clics par mois |
| Mois 3 à 6 | Les outils sont utilisés | Utilisations par mois | 300 utilisations par mois |
| Mois 6 à 12 | Premiers revenus | Revenus AdSense par mois | Couvrir l'hébergement |
| Mois 6 à 12 | Intérêt pour le payant | Inscriptions à la liste d'attente | 100 inscrits |

Le revenu par visite AdSense varie beaucoup selon le pays des visiteurs et le domaine. Il se mesure, il ne se prévoit pas.

## Public visé

Le site s'adresse à des francophones qui cherchent une réponse pratique sur Google et veulent un résultat tout de suite.

- **Visiteur principal :** une personne qui a un problème concret à régler (un prix à fixer, un tarif à annoncer, un document à faire) et tape sa question dans Google.
- **Premier public :** les indépendants, freelances et petits vendeurs, avec le domaine Argent et travail.
- **Ce qu'il attend :** un résultat juste en moins d'une minute, sur téléphone, sans inscription.
- **Ce qui le fait revenir :** des articles clairs sur le même sujet, puis d'autres outils pour ses autres problèmes.
- **Langue V1 :** français uniquement. La France, la Belgique, la Suisse et le Canada rapportent plus en publicité que d'autres marchés francophones.
- **Appareils :** mobile d'abord. Chaque page et chaque outil doivent marcher sur un écran de 360 px de large.

## Stack technique

Une seule application Laravel, le dépôt pratiko, sert tout : les pages publiques en Blade, les outils en composants Vue dans ces pages, et l'administration en Vue avec Inertia.

| Partie | Technologie | Rôle |
| --- | --- | --- |
| Back-end | Laravel 13, PHP 8.3 ou plus (à confirmer dans la doc Laravel 13) | Routes, modèles, sécurité, files d'attente |
| Pages publiques | Blade, Tailwind CSS | HTML complet rendu côté serveur, lisible par Google |
| Outils | Composants Vue 3 montés dans une page Blade | Champs, calcul en direct, dessin, export |
| Administration (CMS) | Vue 3 + Inertia sous /admin, derrière connexion | Gestion des contenus, hors index Google |
| Base de données | MySQL 8 ou MariaDB (SQLite possible en local) | Contenus, médias, utilisateurs |
| Assets | Vite | Deux points d'entrée : `public.js` (outils) et `admin.js` (CMS) |
| Images | Intervention Image, stockage local | Redimensionnement et conversion en WebP |
| Éditeur d'articles | Tiptap (Vue) | Texte riche enregistré en HTML nettoyé |
| PDF (outils) | Génération côté navigateur (jsPDF) | Pas de charge serveur, marche hors ligne |
| Cache | Cache de page Laravel + en-têtes HTTP | Pages publiques servies en quelques millisecondes |

**Règles de séparation :**

- Le bundle de l'admin ne se charge jamais sur une page publique.
- Une page publique charge le JavaScript d'un outil seulement si elle contient cet outil.
- Tout le texte utile (titre, explication, FAQ) est dans le HTML Blade, jamais généré par Vue.
- Le calcul d'un outil se fait dans un module JavaScript pur, séparé de l'affichage, pour pouvoir le tester et le réutiliser.

## Arborescence et pages

La V1 compte une douzaine de types de pages publiques, toutes en Blade, plus l'administration sous `/admin`. Les URL sont en français, courtes, sans date ni identifiant, et ne changent plus une fois publiées.

| Page | URL | Contenu | Version |
| --- | --- | --- | --- |
| Accueil | `/` | pratiko lui-même : la promesse, les domaines, outils et guides à égalité, derniers articles, inscription e-mail. Aucun outil ni métier en vedette | V1 |
| Liste des outils | `/outils` | Tous les outils avec une phrase chacun | V1 |
| Page d'un outil | `/outils/{slug}` | Titre, explication, outil Vue, mode d'emploi, FAQ, articles liés | V1 |
| Blog | `/blog` | Articles récents, paginés par 12 | V1 |
| Catégorie | `/blog/{categorie}` | Introduction de la catégorie, ses articles et l'outil lié | V1 |
| Article | `/blog/{categorie}/{slug}` | Article, encadré vers l'outil lié, articles proches, inscription e-mail | V1 |
| Auteur | `/auteur/{slug}` | Qui écrit, son expérience, ses articles | V1 |
| À propos | `/a-propos` | Qui tu es, pourquoi ce site, comment les contenus sont faits | V1 |
| Contact | `/contact` | Formulaire simple avec protection anti-spam | V1 |
| Inscription confirmée | `/inscription/merci` | Confirmation après le double opt-in | V1 |
| Mentions légales et confidentialité | `/mentions-legales`, `/confidentialite` | Éditeur, hébergeur, cookies, publicité, droits RGPD | V1 |
| Page 404 | toute URL inconnue | Recherche simple et liens vers les outils | V1 |
| Page domaine | `/theme/{slug}` | Outils, articles et formations d'un même sujet | V2 |
| Recherche | `/recherche` | Recherche dans les articles et outils | V2 |
| Formations | `/formations`, `/formations/{slug}`, `/formations/{slug}/{lecon}` | Catalogue, page de formation, leçons | V3 |
| Jeu de défis | `/outils/defis-code-ia` | Une page d'outil comme les autres : série de 5, défi du jour, entraînement au choix, progression | V1 |
| Espace membre (« Mon espace ») | `/compte` | Reprendre où on en était, outils déjà utilisés, une suggestion, export et suppression du compte | V1 ; achats en V3 |

**Navigation :** en-tête avec Outils, Blog, Mon espace, À propos ; pied de page avec Contact, Mentions légales, Confidentialité et le lien « Gérer mes cookies ». Un fil d'Ariane s'affiche sur les pages d'outil, de catégorie et d'article.

## Blog et contenus

Le blog est le cœur du trafic : chaque article répond à une vraie question d'un domaine et mène vers un outil, puis plus tard vers une formation.

**Types de contenus**

| Type | Exemple | Longueur | Version |
| --- | --- | --- | --- |
| Article réponse | « Comment calculer son prix de vente ? » | 800 à 1 500 mots | V1 |
| Tutoriel pas à pas | « Fixer son tarif de freelance en 5 étapes » | 1 200 à 2 000 mots | V1 |
| Page d’outil | Texte autour de l’outil | 800 à 1 200 mots | V1 |
| Guide pilier | « Tout savoir sur ses prix », qui relie 10 à 20 articles | 3 000 mots et plus | V2 |
| Comparatif ou liste | « Tarif à l’heure, à la journée ou au projet : que choisir » | 1 500 mots | V2 |
| Leçon de formation | Une leçon courte avec exercice | 500 à 1 000 mots + vidéo | V3 |

**Flux de rédaction**

1. Choix du sujet dans une liste tenue dans le CMS (question, mot-clé, outil lié).
2. Premier jet rédigé par Claude, collé dans le CMS en brouillon.
3. Relecture par toi : corrections, exemple réel fait avec l’outil, capture, remarque personnelle.
4. Vérification SEO dans le panneau du CMS (titre, description, slug, image, liens internes).
5. Publication, ajout automatique au sitemap et au flux RSS.

**Règles de qualité**

- Chaque article apporte quelque chose qu’un texte générique n’a pas : un calcul fait avec l’outil, une capture, un avis.
- Les chiffres et règles techniques citent leur source.
- Chaque article a une date de mise à jour affichée, revue au moins une fois par an.
- Pas d’article publié sans au moins un lien vers un outil et deux liens vers d’autres articles.
- Rythme : 15 articles avant la mise en ligne, puis 2 par semaine.

## SEO technique

Chaque page publique sort en HTML complet depuis le serveur, avec ses balises, ses données structurées et des liens vers les outils. Rien de ce que Google doit lire ne dépend de JavaScript.

**Balises par page**

- `<title>` unique, 60 caractères au plus, rempli depuis le champ SEO du CMS, sinon depuis le titre.
- `<meta name="description">` unique, 155 caractères au plus.
- `<link rel="canonical">` sur toutes les pages, y compris les pages paginées.
- Balises Open Graph et Twitter (titre, description, image 1200 × 630).
- `<html lang="fr">`, un seul `<h1>` par page, titres `<h2>` et `<h3>` dans l'ordre.
- `noindex` sur `/admin`, la recherche, les brouillons et les pages de prévisualisation.

**Fichiers et index**

- `sitemap.xml` généré automatiquement : outils, articles publiés, catégories, pages fixes, avec la date de dernière modification. Il se met à jour à chaque publication.
- `robots.txt` qui bloque `/admin` et indique le sitemap.
- Redirections 301 gérées dans le CMS quand une URL change. Aucune URL publiée ne doit finir en 404.
- Flux RSS du blog, utile pour l'indexation et les agrégateurs.

**Données structurées (JSON-LD)**

| Page | Types schema.org |
| --- | --- |
| Toutes | `Organization`, `WebSite` |
| Outil | `WebApplication` (gratuit, catégorie), `FAQPage` si une FAQ est présente, `BreadcrumbList` |
| Article | `Article` (auteur, dates, image), `BreadcrumbList` |
| Catégorie | `CollectionPage`, `BreadcrumbList` |

Google n'affiche plus les FAQ enrichies pour la plupart des sites, mais le balisage reste valide et aide à comprendre la page.

**Vitesse (Core Web Vitals sur mobile)**

- Objectifs : LCP sous 2,5 s, INP sous 200 ms, CLS sous 0,1, mesurés avec PageSpeed Insights.
- Images en WebP, tailles fixes (`width` et `height`), `loading="lazy"` sauf l'image du haut.
- Emplacements publicitaires à hauteur réservée, pour que la pub ne décale pas le texte.
- CSS Tailwind purgé, polices système ou une seule police auto-hébergée.
- JavaScript de l'outil chargé en `defer`, seulement sur sa page.

**Maillage interne vers les outils**

- Chaque article est rattaché à un outil principal dans le CMS. Un encadré vers l'outil s'affiche après le premier tiers de l'article et en fin d'article.
- Chaque page d'outil liste automatiquement les 5 derniers articles rattachés.
- Chaque article affiche 3 articles de la même catégorie.
- Le texte des liens décrit la cible (« calculer ton prix de vente »), jamais « cliquez ici ».

**Suivi**

- Google Search Console reliée dès la mise en ligne, sitemap envoyé.
- Mesure d'audience sans cookie en V1 (par exemple Plausible auto-hébergé ou Umami), pour ne pas alourdir la bannière de consentement. Le nombre de calculs lancés est compté côté serveur.

## CMS : rôles, écrans, modèles de données

Le CMS gère tous les contenus de la plateforme, pas seulement les outils. La V1 couvre ce qu’il faut pour écrire, illustrer, référencer et publier. Le reste est prévu dans la colonne Plus tard.

**Rôles**

| Rôle | Droits | Version |
| --- | --- | --- |
| Administrateur | Tout : contenus, médias, outils, abonnés, redirections, réglages, utilisateurs | V1 (toi) |
| Rédacteur | Créer et modifier ses brouillons, envoyer en relecture, sans publier | Prévu en V1 dans le code, utilisé en V2 |
| Formateur | Créer des formations et des leçons | V3 |
| Membre (visiteur inscrit) | Retrouver sa progression, puis ses achats et ses formations | V1, hors CMS : table et connexion séparées ; achats et formations en V3 |

Connexion par e-mail et mot de passe (Laravel Breeze ou Fortify), double authentification pour l'administrateur, limite de tentatives. Droits gérés par des Policies Laravel, pour ajouter un rôle sans réécrire les écrans.

**Écrans**

| Écran | En V1 | Plus tard |
| --- | --- | --- |
| Tableau de bord | Articles publiés, brouillons, dernières modifications | Vues, calculs et inscriptions par contenu (V2) |
| Articles | Liste, filtres, édition Tiptap, catégorie, outil lié, image, panneau SEO, prévisualisation | Planification, relecture, historique des versions (V2) |
| Idées d'articles | Liste simple : question, mot-clé, outil lié, statut | Import depuis Search Console (V2) |
| Catégories | Nom, slug, introduction, SEO, ordre | Pages domaine qui regroupent catégories et outils (V2) |
| Pages d'outil | Introduction, mode d'emploi, FAQ, SEO, composant Vue choisi dans une liste | Paramètres par défaut réglables, version payante (V3) |
| Défis | Liste, filtres, taux de réussite, signalements, publication groupée, import de fiches, éditeur avec modèle par type, aperçu jouable | Statistiques par mécanisme (V2) |
| Suggestions | Pour chaque outil : l'outil ou l'article suivant, la phrase affichée, les clics | |
| Pages fixes | À propos, Mentions légales, Confidentialité | Pages d’atterrissage libres (V2) |
| Auteurs | Nom, photo, biographie, liens | Plusieurs auteurs (V2) |
| Médiathèque | Envoi, texte alternatif obligatoire, WebP automatique | Dossiers, vidéos, fichiers téléchargeables (V2) |
| Abonnés e-mail | Liste, export CSV, désinscription | Envois et séquences (V2) |
| Redirections | Création automatique au changement de slug, ajout manuel | Repérage des 404 fréquentes (V2) |
| Messages de contact | Lecture, marquer comme traité | Réponse depuis le CMS (V2) |
| Réglages | Nom du site, logo, codes AdSense, Search Console, consentement | Emplacements publicitaires par type de page (V2) |
| Formations | Non | Cours, leçons, quiz, prix (V3) |
| Ventes | Non | Commandes, accès, remboursements (V3) |

**Statuts d'un contenu :** brouillon et publié en V1. En relecture et planifié arrivent en V2. Seul l'état publié apparaît sur le site et dans le sitemap.

**Modèles de données V1**

| Table | Champs principaux |
| --- | --- |
| `users` | id, name, email, password, role, bio, avatar\_media\_id, two\_factor\_secret |
| `categories` | id, name, slug, intro, seo\_title, seo\_description, position |
| `posts` | id, type (article, tutoriel, guide), title, slug, excerpt, body\_html, category\_id, tool\_id, cover\_media\_id, author\_id, status, published\_at, updated\_content\_at, seo\_title, seo\_description, canonical\_url, noindex, reading\_time |
| `post_ideas` | id, question, keyword, tool\_id, status, post\_id |
| `tools` | id, name, slug, component\_key, intro\_html, howto\_html, seo\_title, seo\_description, is\_published, published\_at |
| `tool_faqs` | id, tool\_id, question, answer\_html, position |
| `pages` | id, title, slug, body\_html, seo\_title, seo\_description |
| `media` | id, path, alt, width, height, mime, size, variants (JSON) |
| `subscribers` | id, email, source (page d’inscription), confirmed\_at, unsubscribed\_at, token |
| `redirects` | id, from\_path, to\_path, hits |
| `contact_messages` | id, name, email, message, handled\_at |
| `settings` | key, value (JSON) |
| `tool_usages` | id, tool\_id, day, count (compteur par jour, sans donnée personnelle) |
| `tool_suggestions` | id, tool\_id, mechanism, phrase, target\_tool\_id ou target\_post\_id, is\_active, position, clicks |
| `challenges` | id, slug, title, type, technology, technology\_version, mechanism, level, source (la fiche), payload (JSON lu par le jeu), is\_published |
| `challenge_results` | id, challenge\_id, day, passed, failed (sans donnée personnelle) |
| `challenge_reports` | id, challenge\_id, reason, message, handled\_at |
| `members` | id, email, login\_token\_hash, confirmed\_at, last\_seen\_at, dismissed\_suggestions |
| `member_tool_data` | id, member\_id, tool\_id, revision, data (JSON), summary, last\_used\_at |

**Tables prévues plus tard :** `post_revisions` et `scheduled_at` (V2), `themes` (V2), `courses`, `lessons`, `enrollments`, `orders`, `products` (V3). Le champ `type` des articles et la table `subscribers` existent dès la V1 pour ne pas migrer de données ensuite.

Le HTML des articles est nettoyé côté serveur à l'enregistrement (liste blanche de balises), pour bloquer tout script injecté.

## Domaines et premiers outils

Un domaine regroupe des outils, des guides et, plus tard, des formations. En ajouter un ne demande ni nouveau design ni nouveau code de page.

| Domaine | Ce qu'on y règle | Ouverture |
| --- | --- | --- |
| Argent et travail | Prix de vente, marge, tarif de freelance, puis facture, devis et budget | V1, domaine principal |
| Maison | L'escalier, puis d'autres outils selon la demande | V1, un outil et trois guides |
| Numérique | Le jeu de défis, puis images, PDF, mots de passe | V1 pour le jeu, le reste après la demande AdSense |

**Outils de la V1**

| Outil | Ce qu'il fait | État |
| --- | --- | --- |
| Prix de vente et marge | À partir des coûts et de la marge voulue, donne le prix de vente, la marge et le taux de marque ; marche aussi à l'envers | À construire |
| Calcul d'escalier droit | Voir plus bas | Fait |
| Reste le boss de ton code | Jeu de défis sur le code écrit par une IA, voir plus bas | Fait, défis à relire et publier |

**Outils suivants (V1.x) :** tarif de freelance (à partir du revenu voulu, des charges et des jours réellement vendus, le tarif à la journée et à l'heure), facture et devis en PDF, budget du mois, compression d'images. La facture vient après, car les mentions obligatoires changent selon le pays.

Les taux de TVA, de charges et d'impôts ne sont jamais imposés par l'outil : le visiteur les saisit, car ils dépendent de son pays et de son statut.

**Les 15 premiers articles (piste)**

- **Argent et travail (12) :** calculer son prix de vente, marge ou taux de marque, fixer son tarif de freelance, coût de revient, seuil de rentabilité, tarif à l'heure ou au projet, combien de jours un freelance vend vraiment par an, faire une remise sans perdre d'argent, augmenter ses prix, frais oubliés quand on vend en ligne, prix hors taxes ou toutes taxes, annoncer son prix à un client.
- **Maison (3) :** hauteur de marche, formule de Blondel, échappée d'un escalier.

**Calculateur d'escalier droit (fait)**

| Entrée | Unité | Obligatoire | Valeur par défaut |
| --- | --- | --- | --- |
| Hauteur à monter, sol fini à sol fini | cm | Oui | aucune |
| Longueur au sol disponible (reculement) | cm | Non | aucune |
| Largeur de l'escalier | cm | Non | 80 |
| Hauteur de marche souhaitée | cm | Non | 17 |
| Épaisseur des marches | cm | Non | 4 |
| Longueur de la trémie et épaisseur du plancher | cm | Non | aucune |

| Résultat | Détail |
| --- | --- |
| Nombre de marches | Nombre de hauteurs, nombre de girons (une marche de moins) |
| Hauteur de marche exacte | Hauteur à monter divisée par le nombre de marches, au millimètre |
| Giron | Profondeur de marche, calculée par la formule de Blondel ou par le reculement donné |
| Contrôle de Blondel | 2 × hauteur + giron, avec un voyant vert entre 60 et 64 cm |
| Reculement total | Longueur au sol occupée par l'escalier |
| Angle de pente | En degrés, avec un voyant selon le confort |
| Longueur du limon | Longueur de la pièce de bois ou métal qui porte les marches |
| Échappée | Hauteur libre au-dessus des marches si la trémie est donnée, voyant rouge sous 190 cm |

**Fonctions**

- Calcul en direct à chaque changement de champ, sans bouton.
- Dessin de profil en SVG, coté (hauteurs, girons, reculement, angle), mis à jour en direct.
- Messages clairs quand une valeur sort des repères de confort, avec une proposition corrigée.
- Export PDF d'une page : résultats, dessin, date, adresse du site.
- Lien de partage : les valeurs sont dans l'URL (`?h=280&l=350`), pour partager ou revenir au calcul.
- Bouton « Copier les résultats ».

**Règles du composant (valables pour tous les outils)**

- La logique de calcul est un module JavaScript pur, couvert par des tests (Vitest) avec au moins 10 cas vérifiés à la main.
- Le composant pèse moins de 60 Ko compressé, PDF compris (jsPDF chargé seulement au clic).
- Aucun envoi au serveur, sauf un compteur anonyme « calcul lancé », une fois par visite. Deux exceptions : le résultat anonyme d'un défi, et la sauvegarde demandée par un membre connecté.
- Un emplacement publicitaire au plus dans la zone de l'outil, jamais entre un champ et son résultat.

**Texte de la page en Blade, pour chaque outil (environ 800 à 1 200 mots) :** à quoi sert l'outil, comment trouver les valeurs à saisir, la règle de calcul expliquée simplement, un exemple chiffré avec capture, 5 à 8 questions fréquentes, liens vers les articles liés.

Les repères de confort (hauteur de marche 16 à 18 cm, giron 25 à 32 cm, échappée 190 cm au moins) sont des repères courants. Les textes réglementaires varient selon le pays et le type de bâtiment, et la page doit le dire.

## Défis, comptes et suggestions

Le jeu amène des visiteurs qui reviennent, le compte garde leur progression, les suggestions les mènent vers l'étape suivante.

### Le jeu : « Reste le boss de ton code »

**Le problème :** un développeur qui laisse l'IA coder finit par valider sans comprendre. **Le but :** qu'il reste celui qui décide.

**Quatre réflexes, dix types de défis**

| Réflexe | Types |
| --- | --- |
| Comprendre | Prédire le résultat ; remettre dans l'ordre |
| Repérer | Valider ou refuser ; trouver la ligne ; enquêter ; relire une modification |
| Corriger | Choisir la correction ; compléter le code |
| Piloter l'IA | Choisir le test ; cadrer la demande |

**Une partie :** une série de 5 défis de types mélangés, ou le défi du jour, ou un entraînement choisi (réflexe, type, techno, mécanisme, difficulté). Un mécanisme raté revient après 1, 3, 7 et 21 jours, avec un autre défi si possible. La série commence par le réflexe le plus faible. Chaque défi se partage par un lien. Dans « valider ou refuser », la moitié des codes sont justes.

**Un seul moteur :** une fiche est une suite d'étapes, et chaque étape emploie un des trois gestes : `choisir`, `lignes`, `ordonner`.

| Ajouter… | Demande |
| --- | --- |
| Un défi, une techno, un mécanisme | Une fiche, rien d'autre |
| Un type de défi | Une ligne dans `config/challenges.php` |
| Un nouveau geste | Une classe PHP et un composant Vue |

**Contenu**

- Départ avec 40 défis, 4 par type, en PHP/Laravel, JavaScript/Vue et SQL.
- Une techno à la fois ensuite, avec au moins 10 défis solides.
- On part des mécanismes, qui vieillissent peu (droits, NULL, accès simultanés, attente asynchrone, cache).
- Blog : un article par mécanisme, jamais un par défi.

**Mise à jour**

1. Claude écrit les fiches dans `documentation/defis/`, avec le code fautif et le code corrigé.
2. `documentation/defis/preuves/prouver.mjs` exécute le code sorti des fiches et refuse une fiche sans preuve.
3. `php artisan pratiko:import-challenges`, ou l'écran Défis, les importe en brouillon. Une fiche modifiée à la main dans le CMS n'est jamais écrasée.
4. Tu joues l'aperçu, puis tu publies. Une techno que tu ne maîtrises pas est relue par quelqu'un qui la pratique.

Le bouton « Signaler un problème » et le taux de réussite montrent les fiches à revoir.

### Un seul compte, facultatif

- **Un compte pour tout pratiko**, jamais un compte par outil.
- **Tous les outils gratuits marchent sans compte.** La progression reste alors dans le navigateur.
- **Avec un compte**, elle se retrouve sur tous les appareils. À l'inscription, ce qui est déjà fait est repris.
- **Connexion par un lien reçu par e-mail**, sans mot de passe, valable 30 minutes et une seule fois.
- **Créer un compte n'inscrit pas à la liste d'e-mails**, sauf case cochée.
- **Le jeu propose de garder la progression après 5 défis**, pas avant.

**Séparation avec le CMS :** les membres ne vont jamais dans `users`, car tout compte vérifié de cette table entre dans `/admin`. Ils ont leur table et leur connexion (`members`).

Les pages publiques restent en cache et identiques pour tous ; les données du membre se chargent à part. Un nouvel outil réutilise la même sauvegarde (`resources/js/tools/partage/sauvegarde.ts`) : il dit seulement comment lire, fusionner et résumer ses données.

**Données personnelles :** le membre télécharge ses données et supprime son compte lui-même. Une adresse jamais confirmée est effacée après 7 jours, un compte sans visite après 2 ans.

### Mon espace et suggestions

**Mon espace montre ce qui sert au membre, pas le catalogue :**

1. reprendre où il en était ;
2. les outils qu'il a déjà utilisés, sans rien à cocher ;
3. une seule suggestion, qu'il peut masquer pour de bon ;
4. un lien « Voir tous les outils ».

Après la connexion, il revient dans l'outil où il était.

**Les suggestions arrivent juste après un résultat**, jamais pendant l'utilisation. Elles marchent aussi sans compte.

| Il vient de… | On lui propose… |
| --- | --- |
| Calculer son tarif de freelance | Faire un devis avec ce tarif |
| Calculer son prix de vente | Vérifier sa marge après une remise |
| Rater un défi sur les droits d'accès | L'article qui explique ce mécanisme |

Ce sont des règles simples, choisies dans le CMS : pas d'IA, pas de profilage. On compte les clics, sans donnée personnelle, et une suggestion que personne ne suit est changée ou retirée.

## Publicité, cookies et RGPD

Pour montrer des annonces personnalisées aux visiteurs d'Europe, du Royaume-Uni et de Suisse, Google exige une plateforme de consentement certifiée et compatible avec le cadre TCF de l'IAB. La solution gratuite est celle de Google, dans AdSense, menu Confidentialité et messages ([source](https://support.google.com/adsense/answer/13554116?hl=en)).

**Exigences V1**

- Bannière de consentement Google (Confidentialité et messages) activée avant la première annonce, en français.
- Aucune annonce ni cookie publicitaire avant le choix du visiteur dans ces trois zones.
- Lien « Gérer mes cookies » dans le pied de page, qui rouvre la bannière.
- Fichier `ads.txt` à la racine, avec la ligne fournie par AdSense.
- Mesure d'audience sans cookie, pour ne rien ajouter à la bannière.
- Formulaire de contact : seuls nom, e-mail et message, conservés 12 mois puis supprimés automatiquement.
- Page Confidentialité qui explique : quelles données, pourquoi, combien de temps, les partenaires publicitaires (Google), les droits d'accès et de suppression, l'adresse de contact.
- Mentions légales : éditeur du site, hébergeur avec son adresse, contact.

**Emplacements publicitaires V1**

- Annonces automatiques AdSense désactivées au départ, emplacements placés à la main pour garder la page lisible.
- Article : un emplacement après l'introduction, un au milieu, un en fin d'article.
- Page d'outil : un emplacement sous l'outil, un dans le texte explicatif.
- Aucune annonce sur Contact, Confidentialité, Mentions légales et dans l'administration.

**Préparation de la demande AdSense**

AdSense ne demande pas de minimum de visiteurs. Il demande 18 ans, un contenu original de qualité, le respect du règlement et l'accès au code HTML du site. Le conseil courant, qui n'est pas une règle officielle, est d'attendre que l'outil et une quinzaine d'articles soient en ligne, avec À propos, Contact et Confidentialité.

## Liste d’e-mails

La liste d’e-mails commence dès la V1 avec un simple formulaire, car chaque inscrit gagné tôt compte pour les formations plus tard. Les envois réguliers attendent la V2.

| Fonction | Version |
| --- | --- |
| Formulaire d’inscription (e-mail seul) sur l’accueil, les articles et les pages d’outil | V1 |
| Double confirmation par e-mail (double opt-in), case de consentement non cochée | V1 |
| Stockage dans la table `subscribers`, export CSV, lien de désinscription | V1 |
| Guide PDF offert à l’inscription (par exemple « Fixer ses prix : la checklist ») | V2 |
| Lettre régulière avec les nouveaux articles et outils | V2 |
| Séquence de bienvenue automatique, segments par domaine | V3 |
| Annonce des formations aux inscrits | V3 |

L’envoi passe par un service d’e-mails transactionnels avec une offre gratuite, branché sur le mailer Laravel, et non par le serveur lui-même, pour ne pas finir en spam. Le choix du service reste à faire.

## Monétisation par étapes

Les revenus s’ajoutent un par un, chacun quand le trafic le justifie. AdSense d’abord, car il ne demande rien à vendre.

| Étape | Source de revenus | Ce qu’il faut côté site | Déclencheur |
| --- | --- | --- | --- |
| V1 | Google AdSense | Emplacements fixes, bannière de consentement, `ads.txt` | 3 outils + 15 articles en ligne |
| V2 | Affiliation (logiciels, services, matériel) | Liens marqués `rel="sponsored"`, mention d’affiliation sur la page | 1 000 visites par mois |
| V2 | Petits produits numériques (modèles PDF, tableaux) | Fiche produit, paiement, lien de téléchargement | 100 inscrits à la liste |
| V3 | Mini-formations payantes | Module formations, espace membre, paiement | Formations gratuites suivies |
| V3 | Version avancée des outils | Fonctions réservées aux membres, abonnement | Demandes répétées des visiteurs |
| V4 | Partenariats et sponsors | Pages ou articles sponsorisés, clairement signalés | Audience stable |

Avant toute vente, il faut savoir quelle plateforme de paiement accepte un vendeur basé à Madagascar (voir la feuille de route). Chaque programme d’affiliation a aussi ses propres conditions de pays à vérifier.

## Hébergement et coût de départ

L'hébergement retenu est le VPS-1 d’OVHcloud, environ 55 $ par an payé à l’année. Avec le nom de domaine, la première année revient à environ 67 $, sous le budget de 100 $.

| Poste | Choix | Coût la première année |
| --- | --- | --- |
| Serveur | OVHcloud VPS-1 : 2 vCœurs, 4 Go de RAM, 40 Go NVMe, trafic illimité, sauvegarde hebdomadaire incluse ([page OVHcloud](https://www.ovhcloud.com/en/vps/cheap-vps/), à partir de 4,54 $ par mois) | environ 55 $, à vérifier au paiement |
| Nom de domaine | Un .com ou .fr | environ 10 à 15 $, à vérifier à l'achat |
| Certificat HTTPS | Let's Encrypt | 0 |
| DNS et protection | Cloudflare, offre gratuite | 0 |
| E-mail de contact | Redirection gratuite vers ton Gmail (Cloudflare Email Routing) | 0 |
| Sauvegardes en plus | Copie quotidienne de la base et des médias hors du serveur | 0 |
| Déploiement | GitHub Actions depuis le dépôt pratiko, ou script de déploiement | 0 |
| **Total** |  | **environ 67 $** |

**Mise en place du serveur :** Ubuntu LTS, Nginx, PHP-FPM, MariaDB, Supervisor pour les files d'attente, pare-feu (UFW), connexion SSH par clé uniquement, mises à jour de sécurité automatiques.

**Montée en puissance :** OVHcloud permet de passer à une offre plus grosse sans changer d’hébergeur. Sur la même page, le VPS-2 (4 vCœurs, 8 Go) part de 8,50 $ par mois et le VPS-3 (6 vCœurs, 12 Go) de 12,32 $ par mois. Le cache des pages et Cloudflare repoussent ce besoin.

**Points de vigilance**

- OVHcloud annonce une nouvelle gamme VPS 2027, avec un VPS 1 à partir de 3,81 € HT par mois ([blog OVHcloud](https://blog.ovhcloud.com/vps-2027/)). Vérifie au moment de commander quelle gamme et quel prix s’affichent.
- Le prix annuel d’environ 55 $ vient d’un comparatif du 19 octobre 2026, pas de la page d’OVHcloud.
- Les offres écartées : Tranokala (pas de SSH ni de terminal, peu de marge pour grandir) et l'offre gratuite d’hebergeur-discount.

## Planning V1

La V1 se construit en quatre phases de deux semaines, à temps partiel. Les articles s'écrivent en parallèle dès la phase 2, pour en avoir 15 relus à la mise en ligne.

*Diagram: La V1 tient en huit semaines, puis la demande AdSense (planning V1 · 4 phases de 2 semaines, puis la demande AdSense)*

Après la mise en ligne, le rythme passe à deux articles par semaine. Les outils suivants, au-delà des trois de la V1, ne démarrent qu'une fois la demande AdSense envoyée.

**Critères de fin de V1**

- [ ] Chaque outil donne les bons résultats sur ses 10 cas de test.
- [ ] Toutes les pages publiques passent PageSpeed Insights mobile avec un score de 90 ou plus.
- [ ] Sitemap envoyé dans Search Console, sans erreur.
- [ ] Bannière de consentement active et testée depuis une adresse européenne (VPN).
- [ ] Sauvegarde restaurée une fois avec succès sur un serveur de test.
- [ ] 15 articles publiés, chacun relié à un outil.

## Feuille de route par versions

Chaque version démarre quand la précédente a montré un résultat mesuré, pas à une date fixe. Les déclencheurs sont des repères de départ.

| Version | Objectif | Déclencheur |
| --- | --- | --- |
| V1 Lancement | Site en ligne, indexé, accepté par AdSense | Fin du planning V1 |
| V1.x Rythme | 2 articles par semaine, un nouvel outil par mois | Mise en ligne V1 |
| V2 Croissance | CMS plus complet, lettre d'e-mails, affiliation, pages domaine | 30 articles et 1 000 visites par mois |
| V3 Formations et ventes | Formations, achats dans Mon espace, premiers revenus hors publicité | 100 inscrits et une plateforme de paiement validée |
| V4 Élargir | Nouveaux domaines ou version anglaise, autres auteurs, partenariats | Revenus stables sur 6 mois |

**Ce que chaque module gagne à chaque version**

| Module | V1 | V2 | V3 | V4 |
| --- | --- | --- | --- | --- |
| Blog | Articles, tutoriels, catégories, auteur | Guides piliers, comparatifs, relecture, planification | Leçons liées aux articles | Plusieurs auteurs, autre langue |
| Outils | Escalier, jeu de défis, prix de vente et marge, suggestions | Tarif de freelance, facture, devis, budget, images | Version avancée pour membres | Outils de nouveaux domaines |
| Domaines | Argent et travail, Maison, Numérique (le jeu) | Numérique complet, pages domaine | Formations dans les pages domaine | Nouveaux domaines |
| CMS | Contenus, médias, SEO, redirections | Historique, planification, statistiques, rôle rédacteur | Formations, ventes, rôle formateur | Gestion multi-langue |
| E-mails | Inscription et double opt-in | Guide offert, lettre régulière | Séquences, segments | Lettres par domaine |
| Monétisation | AdSense | Affiliation, produits PDF | Formations, abonnement | Sponsors |
| Comptes | Administrateur ; compte membre unique, Mon espace | Rédacteurs | Achats et formations dans Mon espace | Équipe élargie |
| Statistiques | Mesure sans cookie, compteur de calculs | Tableau de bord par contenu | Revenus par contenu | Comparaison par domaine |

**Encaissement depuis Madagascar**

- **AdSense :** la page officielle des paiements Western Union Quick Cash liste Madagascar, en euros ([source](https://support.google.com/adsense/answer/2850006?hl=fr)). Le virement bancaire direct est à vérifier dans ton compte AdSense, dans Paiements.
- **Ventes (V2 et V3) :** à vérifier avant de construire quoi que ce soit de payant. Les pistes à comparer sont Stripe, Paddle, Lemon Squeezy, PayPal et Gumroad : lequel accepte un vendeur basé à Madagascar, sur quel compte il verse, et à quels frais.
- Une plateforme « revendeur officiel » (Paddle, Lemon Squeezy) gère aussi la TVA des clients européens à ta place.

## Points à vérifier

- [x] Choisir le thème : plusieurs domaines, lancement par Argent et travail (décidé le 22 décembre 2026).
- [ ] Choisir le nom de marque final (pratiko reste le nom de code) et vérifier que le nom de domaine est libre.
- [ ] Créer le dépôt GitHub pratiko, pour que le projet préparé y soit poussé.
- [ ] Commander le VPS-1 OVHcloud en vérifiant la gamme et le prix annuel affichés.
- [ ] Confirmer la version de PHP demandée par Laravel 13.
- [ ] Choisir le service d’envoi d’e-mails pour la confirmation des inscriptions et les liens de connexion des membres.
- [ ] Relire et publier les 40 défis dans le CMS, puis écrire un article par mécanisme.
- [ ] Vérifier dans AdSense les modes de paiement proposés pour Madagascar (Western Union, virement).
- [ ] Vérifier quelle plateforme de paiement accepte un vendeur à Madagascar, avant la V2.
- [ ] Faire relire les repères de l'escalier (hauteurs, giron, échappée) par une source sérieuse du pays visé, et la citer sur la page.
- [ ] Faire relire Mentions légales et Confidentialité : les obligations dépendent du pays de l'éditeur et de celui des visiteurs.
- [ ] Lire le règlement AdSense en entier avant la demande, en particulier sur le contenu rédigé avec une IA et le placement des annonces.

## Sources

- [Exigences de Google sur le consentement en Europe, au Royaume-Uni et en Suisse](https://support.google.com/adsense/answer/13554116?hl=en)
- [Paiements AdSense par Western Union Quick Cash](https://support.google.com/adsense/answer/2850006?hl=fr)
- [Offres VPS OVHcloud](https://www.ovhcloud.com/en/vps/cheap-vps/)
- [Gamme VPS 2027 d’OVHcloud](https://blog.ovhcloud.com/vps-2027/)
