#!/bin/sh
set -e

BACKUP_FILE="/backups/sipre-202604201330_pg_backup.dmp"

if [ ! -f "$BACKUP_FILE" ]; then
	echo "Backup no encontrado: $BACKUP_FILE"
	exit 1
fi

echo "Restaurando backup PostgreSQL desde $BACKUP_FILE"
pg_restore \
	--verbose \
	--clean \
	--if-exists \
	--no-owner \
	--no-privileges \
	--username="$POSTGRES_USER" \
	--dbname="$POSTGRES_DB" \
	"$BACKUP_FILE"

echo "Restauracion finalizada"
