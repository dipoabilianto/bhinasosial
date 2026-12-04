#!/usr/bin/env bash
#
# Backup database + media untuk hosting cPanel (proc_open biasanya dimatikan).
# Mendukung MySQL (mysqldump) dan SQLite (sqlite3 .backup).
# Pasang di cron user deploy, contoh:
#   30 1 * * * /home/natali877/bhinasosial-app/deploy/cpanel-backup.sh >> /home/natali877/backups-bhinasosial/backup.log 2>&1
#
set -Eeuo pipefail

APP_DIR="${APP_DIR:-$HOME/bhinasosial-app}"
DEST="${BACKUP_DIR:-$HOME/backups-bhinasosial}"
STAMP="$(date +%Y%m%d_%H%M%S)"
mkdir -p "$DEST"

cd "$APP_DIR"
[ -f .env ] || { echo "ERROR: .env tidak ditemukan"; exit 1; }

get_env() { grep -E "^$1=" .env | tail -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//'; }
DB_CONNECTION="$(get_env DB_CONNECTION)"
DB_DATABASE="$(get_env DB_DATABASE)"
APP_KEY="$(get_env APP_KEY)"

ARCHIVE="$DEST/bhinasosial_${STAMP}.tar.gz.enc"

echo "[$(date '+%F %T')] backup $STAMP ($DB_CONNECTION)"

if [ "$DB_CONNECTION" = "mysql" ]; then
    DB_USERNAME="$(get_env DB_USERNAME)"
    DB_PASSWORD="$(get_env DB_PASSWORD)"
    DB_HOST="$(get_env DB_HOST)"; DB_HOST="${DB_HOST:-127.0.0.1}"
    DB_PORT="$(get_env DB_PORT)"; DB_PORT="${DB_PORT:-3306}"
    DBDUMP="$DEST/db_${STAMP}.sql.gz"
    MYSQL_PWD="$DB_PASSWORD" mysqldump --single-transaction --quick --routines --triggers \
        -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USERNAME" "$DB_DATABASE" | gzip -9 > "$DBDUMP"
else
    # SQLite: online backup lewat sqlite3 CLI (aman untuk mode WAL)
    DB_SQL="$DEST/db_${STAMP}.sqlite"
    if command -v sqlite3 >/dev/null 2>&1; then
        sqlite3 "$DB_DATABASE" ".backup '$DB_SQL'"
    else
        cp "$DB_DATABASE" "$DB_SQL"
    fi
    DBDUMP="$DEST/db_${STAMP}.sqlite.gz"
    gzip -9 "$DB_SQL"
fi

MEDIA="$DEST/media_${STAMP}.tar.gz"
tar -czf "$MEDIA" -C storage/app public 2>/dev/null || true

# Encrypt database + media dengan APP_KEY (AES-256-CBC, PBKDF2).
tar -czf - -C "$DEST" "$(basename "$DBDUMP")" "media_${STAMP}.tar.gz" \
    | openssl enc -aes-256-cbc -salt -pbkdf2 -iter 200000 -pass "pass:$APP_KEY" -out "$ARCHIVE"

rm -f "$DBDUMP" "$MEDIA"
find "$DEST" -maxdepth 1 -name 'bhinasosial_*.tar.gz.enc' -mtime +14 -delete

echo "[$(date '+%F %T')] backup selesai: $ARCHIVE"
