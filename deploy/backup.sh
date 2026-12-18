#!/usr/bin/env bash
# Sauvegarde quotidienne de pratiko : base MariaDB + médias, gardée 14 jours
# sur le serveur, puis copiée hors du serveur si rclone est configuré.
# Cron (root) : 30 3 * * * /var/www/pratiko/deploy/backup.sh >> /var/log/pratiko-backup.log 2>&1
#
# Identifiants de la base : fichier /root/.my.cnf (droits 600), jamais dans ce script :
#   [client]
#   user=pratiko
#   password=...
set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/pratiko}"
BACKUP_DIR="${BACKUP_DIR:-/var/backups/pratiko}"
DB_NAME="${DB_NAME:-pratiko}"
KEEP_DAYS="${KEEP_DAYS:-14}"
RCLONE_REMOTE="${RCLONE_REMOTE:-}"   # ex. « b2:pratiko-sauvegardes » ; vide = pas de copie externe

stamp="$(date +%F)"
mkdir -p "$BACKUP_DIR"
chmod 700 "$BACKUP_DIR"

mysqldump --single-transaction --quick --routines "$DB_NAME" | gzip > "$BACKUP_DIR/db-$stamp.sql.gz"
tar -czf "$BACKUP_DIR/media-$stamp.tar.gz" -C "$APP_DIR/storage/app/public" .

find "$BACKUP_DIR" -type f -mtime +"$KEEP_DAYS" -delete

if [ -n "$RCLONE_REMOTE" ]; then
    rclone copy "$BACKUP_DIR" "$RCLONE_REMOTE" --max-age 48h
fi

echo "$(date -Is) sauvegarde OK : db-$stamp.sql.gz, media-$stamp.tar.gz"
