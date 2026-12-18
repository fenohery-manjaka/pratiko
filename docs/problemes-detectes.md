# Problèmes détectés hors mission

Classement : P0 (bloquant, à traiter tout de suite) à P3 (à garder en tête).

## 2026-12-18 · P1 · Dépendances PHP avec failles connues

- **Où** : `composer.lock` (kit Laravel de départ).
- **Constat** : `composer audit` signale 33 avis de sécurité sur 8 paquets :
  `guzzlehttp/guzzle`, `symfony/error-handler`, `symfony/http-foundation`,
  `symfony/http-kernel`, `symfony/mailer`, `symfony/mime`, `symfony/routing`,
  `symfony/serializer` (dont plusieurs « high »).
- **Impact** : à corriger avant la mise en ligne ; sans risque en local.
- **Correction proposée** : `composer update "symfony/*" guzzlehttp/guzzle --with-all-dependencies`,
  puis `composer audit` et la suite de tests.
