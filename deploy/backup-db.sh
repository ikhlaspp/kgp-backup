#!/usr/bin/env bash
# Backup harian MySQL KGP (Task 4.6). Jadwalkan via cron:
#   0 2 * * * /usr/local/bin/kgp-backup-db.sh
set -euo pipefail

DB_NAME="kgp"
DB_USER="kgp"
DB_PASS="GANTI_PASSWORD_KUAT"          # samakan dengan .env
BACKUP_DIR="/var/backups/kgp"
RETENTION_DAYS=14

mkdir -p "$BACKUP_DIR"
chmod 700 "$BACKUP_DIR"

STAMP="$(date +%Y%m%d-%H%M%S)"
FILE="$BACKUP_DIR/$DB_NAME-$STAMP.sql.gz"

mysqldump --user="$DB_USER" --password="$DB_PASS" \
  --single-transaction --quick --routines --triggers "$DB_NAME" \
  | gzip > "$FILE"

# Hapus backup lebih tua dari retensi
find "$BACKUP_DIR" -name "$DB_NAME-*.sql.gz" -mtime +"$RETENTION_DAYS" -delete

echo "Backup OK: $FILE ($(du -h "$FILE" | cut -f1))"
