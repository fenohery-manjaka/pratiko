---
name: investiguer-regression
description: Cherche quand et par quel changement un comportement auparavant correct a régressé. Utiliser pour « c'est une régression », « depuis quand c'est cassé ? », « quel commit a provoqué ça ? ». Utilise l'historique Git et la comparaison de comportements quand disponible.
---

# Investiguer une régression

1. Établir le dernier état connu fonctionnel si possible.
2. Examiner l'historique des fichiers et symboles concernés.
3. Comparer les changements susceptibles d'affecter le comportement.
4. Utiliser `git log`, `git blame` ou `git bisect` lorsque pertinent.
5. Relier le changement suspect au scénario de reproduction.
6. Ne pas accuser un commit sans preuve fonctionnelle suffisante.
