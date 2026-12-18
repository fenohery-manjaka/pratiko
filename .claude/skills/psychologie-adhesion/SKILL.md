---
name: psychologie-adhesion
description: Applique la psychologie (biais cognitifs, psychologie inversée, neurosciences, neuromarketing) à une page ou à un parcours pratiko pour faire adhérer vite puis faire revenir, sans tromper. À utiliser pour « rends cette page plus captivante », « pourquoi les gens partent sans calculer », « pourquoi personne ne s'inscrit », « enquête psychologie / neuromarketing », titres d'accroche, page d'accueil, page d'un outil, encadré vers l'outil, formulaire d'inscription e-mail, page de formation.
---

# Psychologie de l'adhésion

pratiko vit de visiteurs venus de Google avec une question précise. Ils doivent avoir leur
réponse vite, faire confiance au résultat, puis rester (un article lié, un autre outil) et
plus tard s'inscrire à la liste d'e-mails. Ce skill sert ce parcours, dans l'intérêt du
visiteur : pas de gagnant et de perdant.

## Ce que le skill produit

Pour une page ou un parcours donné, une **fiche de leviers** : quoi changer, pourquoi ça marche
(source), à quel point la preuve est solide, comment le mesurer, et ce qu'il ne faut pas faire.
Il ne code rien : la fiche nourrit ensuite un plan normal (AGENTS.md §1).

## Démarche

1. **Lire la page réelle** (capture, maquette, vue Blade) et noter le moment du parcours :
   arrivée depuis Google (5 premières secondes), premier calcul, confiance dans le résultat,
   suite (article lié, autre outil, partage du lien), inscription e-mail, retour.
   Un levier ne vaut que pour son moment.
2. **Nommer le frein** du visiteur à ce moment (« je ne sais pas quoi mesurer », « est-ce
   que ce résultat est juste ? », « c'est encore un site plein de pub », « je n'ai pas le
   temps de lire », « on va me spammer »).
3. **Choisir 3 à 5 leviers** dans `references/leviers.md`, pas plus. Pour chacun : la phrase
   ou l'élément exact à créer ou changer, dans les mots du visiteur (artisan ou particulier
   qui construit ou rénove), pas dans un vocabulaire de marketing.
4. **Enquêter quand un chiffre est affiché** (nombre de calculs faits, budget moyen d'un
   escalier, normes) : chiffre réel mesuré sur le site, ou étude réelle avec source, année
   et lien. Jamais de chiffre inventé ou « plausible ».
5. **Prévoir la mesure** : l'indicateur qui dira si le levier marche (calculs lancés par
   visite, clic vers l'article lié, inscriptions, retour) et, si possible, une version A/B.
6. **Passer le garde-fou** (plus bas) sur chaque levier retenu.

## Format de la fiche

| Levier | Ce qu'on change (mots exacts) | Pourquoi (source) | Preuve | Mesure | Garde-fou |
|---|---|---|---|---|---|

Preuve : **solide** (méta-analyses, effets répliqués), **moyenne** (quelques études, effets
réels mais variables), **fragile** (étude unique, réplication ratée ou contestée). Une preuve
fragile se dit telle ; elle se teste avant d'être généralisée.

## Contraintes propres à pratiko

- **La réponse d'abord** : l'outil et son résultat sont visibles sans défiler sur un écran de
  360 px. Un levier qui retarde la réponse (pop-up, mur d'inscription) est refusé.
- **Confiance** : la source des repères (normes, formule de Blondel) et la date de mise à jour
  sont affichées ; l'auteur est une vraie personne (page Auteur, À propos).
- **Publicité** : jamais entre un champ et son résultat, jamais déguisée en bouton ou en
  contenu ; hauteur réservée pour ne rien décaler.
- **Inscription e-mail** : proposée après la valeur (après le calcul ou en fin d'article),
  e-mail seul, case de consentement non cochée, double confirmation.

## Garde-fou

Un levier est refusé s'il repose sur un fait faux ou s'il se retourne contre le visiteur :
- **Vrai ou rien** : compteurs, nombre d'inscrits, places restantes, prix barré, avis et
  témoignages correspondent à la réalité. La fausse urgence et la fausse rareté sont des
  pratiques commerciales interdites (directive 2005/29/CE, annexe I, point 7 ; règlement
  sur les services numériques, art. 25, pour les interfaces trompeuses).
- **Sortie facile** : refuser, fermer, se désinscrire est aussi simple qu'accepter ; pas de
  « confirmshaming » (« Non merci, je préfère rater mon escalier »).
- **Pas contre son intérêt** : un résultat juste et rapide passe avant le temps passé sur
  la page ou le nombre de pubs vues.
- **Consentement** : aucune donnée personnelle utilisée pour un levier sans accord ; la
  bannière de consentement n'est pas truquée (refuser aussi visible qu'accepter).

## Après la fiche

Les leviers retenus deviennent des comportements testables dans le plan (AGENTS.md §6).
Le texte qui porte un levier est en Blade (lisible par Google), jamais généré par Vue.
