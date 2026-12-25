# Mettre pratiko en ligne

Guide pas à pas pour le VPS-1 d'OVHcloud (Ubuntu LTS), derrière Cloudflare.
Les fichiers cités sont dans `deploy/` et `.github/workflows/`.
Remplace partout `pratiko.example` par le vrai domaine.

## 1. Préparer le serveur (une seule fois)

1. **Accès** : connexion SSH par clé seulement, mot de passe désactivé
   (`PasswordAuthentication no` dans `/etc/ssh/sshd_config`).
2. **Pare-feu** : `ufw allow OpenSSH && ufw allow 'Nginx Full' && ufw enable`.
3. **Mises à jour de sécurité automatiques** : `apt install unattended-upgrades`.
4. **Logiciels** : Nginx, PHP 8.3 FPM (extensions `mbstring xml curl mysql
   gd intl zip bcmath`), MariaDB, Composer, Node 22, Supervisor, Git, Certbot.
5. **Base** : créer la base `pratiko` (utf8mb4) et un utilisateur réservé.
6. **Code** : `git clone https://github.com/fenohery-manjaka/pratiko.git
   /var/www/pratiko`, propriétaire `www-data` pour `storage/` et
   `bootstrap/cache/`.

## 2. Le fichier `.env` de production

Copier `.env.example` en `.env` sur le serveur, puis régler au moins :

| Clé | Valeur |
| --- | --- |
| `APP_ENV` / `APP_DEBUG` | `production` / `false` |
| `APP_URL` | `https://pratiko.example` (les liens des e-mails en dépendent) |
| `APP_KEY` | `php artisan key:generate` |
| `DB_*` | la base et l'utilisateur de l'étape 1 |
| `MAIL_*` | SMTP de Brevo : `smtp-relay.brevo.com`, port `587`, identifiants du compte Brevo |
| `MAIL_FROM_ADDRESS` | une adresse du domaine, validée dans Brevo (SPF et DKIM dans Cloudflare) |
| `SESSION_SECURE_COOKIE` | `true` |

Dans `/etc/php/8.3/fpm/php.ini`, régler `memory_limit = 256M` : une photo de
6000 px (le maximum accepté) occupe environ 100 Mo pendant sa conversion.

Le fichier `.env` ne quitte jamais le serveur et n'entre jamais dans Git.

## 3. Premier lancement

```bash
cd /var/www/pratiko
bash deploy/deploy.sh                       # dépendances, build, migrations, caches
php artisan db:seed --class=PageSeeder      # pages fixes (textes à relire)
php artisan db:seed --class=ToolSeeder      # calculateur d'escalier, en brouillon
php artisan db:seed --class=ChallengeGameSeeder   # page du jeu de défis, en brouillon
php artisan pratiko:import-challenges       # les défis, en brouillon
php artisan pratiko:create-admin ton@adresse.fr --name="Fenohery"
```

La commande envoie un lien pour choisir le mot de passe. À la première
ouverture de `/admin`, la double authentification est demandée.
Publie ensuite l'outil et relis les pages fixes depuis l'administration.

Le seeder `LocalAdminSeeder` ne fait rien hors de l'environnement local.

## 4. Nginx, HTTPS et Cloudflare

1. Copier `deploy/cloudflare-real-ip.conf` dans `/etc/nginx/snippets/`.
   Vérifier d'abord les plages sur https://www.cloudflare.com/ips/, puis une
   fois par an. Sans ce fichier, la limite « 5 messages par heure » vaudrait
   pour tous les visiteurs à la fois.
2. Copier `deploy/nginx.conf` dans `/etc/nginx/sites-available/pratiko`,
   l'activer, puis `nginx -t && systemctl reload nginx`.
3. HTTPS : `certbot --nginx -d pratiko.example -d www.pratiko.example`.
4. Le premier bloc de `nginx.conf` coupe toute requête qui ne vise pas le
   domaine ; Laravel refuse aussi tout domaine autre que celui d'`APP_URL`.
5. Cloudflare : mode SSL « Full (strict) ». Ne pas mettre en cache le HTML
   dans Cloudflare : pratiko a son propre cache de pages.

## 5. Tâches de fond

- **File d'attente** (les e-mails) : copier `deploy/supervisor.conf` dans
  `/etc/supervisor/conf.d/pratiko-worker.conf`, puis
  `supervisorctl reread && supervisorctl update`.
- **Planificateur** (purge des messages de contact et des inscriptions non
  confirmées), dans la crontab de `www-data` :
  `* * * * * cd /var/www/pratiko && php artisan schedule:run >> /dev/null 2>&1`
- **Sauvegarde quotidienne** : créer `/root/.my.cnf` (droits 600) avec les
  identifiants de la base, rendre `deploy/backup.sh` exécutable, puis dans la
  crontab de root :
  `30 3 * * * /var/www/pratiko/deploy/backup.sh >> /var/log/pratiko-backup.log 2>&1`.
  Pour une copie hors du serveur, configurer `rclone` et régler
  `RCLONE_REMOTE`. Critère de fin de V1 : restaurer une sauvegarde une fois
  sur un serveur de test.

## 6. Les mises en ligne suivantes

Depuis GitHub : onglet **Actions → deploy → Run workflow**. Les tests
tournent d'abord ; la mise en ligne n'a lieu que s'ils passent.

Secrets à créer une fois dans le dépôt (Settings → Secrets → Actions, dans
l'environnement `production`) :

| Secret | Contenu |
| --- | --- |
| `DEPLOY_HOST` | adresse IP du VPS |
| `DEPLOY_USER` | utilisateur SSH de déploiement |
| `DEPLOY_SSH_KEY` | clé privée réservée au déploiement |
| `DEPLOY_KNOWN_HOSTS` | sortie de `ssh-keyscan <adresse du VPS>` |

`deploy/deploy.sh` fait, dans l'ordre :

1. maintenance ;
2. code de `main` ;
3. dépendances ;
4. build des assets ;
5. migrations ;
6. caches Laravel ;
7. **vidage du cache des pages** (`php artisan pratiko:flush-page-cache`) ;
8. redémarrage du worker ;
9. fin de maintenance.

Ne jamais modifier un fichier directement sur le serveur : il serait écrasé
au déploiement suivant.

## 7. Après la mise en ligne

- **Search Console** : coller le code de validation dans Réglages, puis
  envoyer `https://pratiko.example/sitemap.xml`.
- **AdSense** : demander la validation du site. Une fois accepté :
  1. activer le message de consentement (Confidentialité et messages) ;
  2. coller l'identifiant éditeur, les numéros d'emplacements et la ligne
     `ads.txt` dans Réglages ;
  3. tester la bannière depuis une adresse européenne (VPN).
- **Umami** : régler l'adresse du script et l'identifiant du site dans
  Réglages.
- **Vitesse** : passer les pages publiques dans PageSpeed Insights mobile
  (objectif 90 ou plus).
