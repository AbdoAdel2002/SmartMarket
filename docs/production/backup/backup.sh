#!/bin/bash
set -euo pipefail

# SmartMarket Database Backup Script
# Version: 2.0.0

# Configuration
DB_NAME="smartmarket"
DB_USER="root"
DB_PASSWORD=""
DB_HOST="127.0.0.1"
BACKUP_DIR="/var/www/smartmarket/backups"
RETENTION_DAYS=30

# Date
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
DATE=$(date +%Y%m%d)

log_info() {
    echo "[INFO] $(date): $*"
}

log_error() {
    echo "[ERROR] $(date): $*" >&2
}

# Check if database credentials exist
check_credentials() {
    if [ -z "$DB_PASSWORD" ]; then
        # Try to get from .env
        if [ -f /var/www/smartmarket/shared/.env ]; then
            source /var/www/smartmarket/shared/.env
        fi
    fi
}

# Create backup
backup_database() {
    log_info "Starting backup of $DB_NAME..."

    # Create backup directory if it doesn't exist
    mkdir -p "$BACKUP_DIR"

    # Database backup
    if [ -n "$DB_PASSWORD" ]; then
        mysqldump -h"$DB_HOST" -u"$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" | gzip > "$BACKUP_DIR/db_${DATE}_${TIMESTAMP}.sql.gz"
    else
        mysqldump -h"$DB_HOST" -u"$DB_USER" "$DB_NAME" | gzip > "$BACKUP_DIR/db_${DATE}_${TIMESTAMP}.sql.gz"
    fi

    log_info "Backup created: db_${DATE}_${TIMESTAMP}.sql.gz"
}

# Verify backup
verify_backup() {
    log_info "Verifying backup..."

    if gunzip -t "$BACKUP_DIR/db_${DATE}_${TIMESTAMP}.sql.gz"; then
        log_info "Backup verified successfully"
    else
        log_error "Backup verification failed!"
        exit 1
    fi
}

# Clean old backups
clean_old_backups() {
    log_info "Cleaning backups older than $RETENTION_DAYS days..."

    find "$BACKUP_DIR" -name "db_*.sql.gz" -mtime +$RETENTION_DAYS -delete

    log_info "Old backups cleaned"
}

# Upload to remote server (optional)
upload_backup() {
    # Add your remote backup storage here (S3, remote server, etc.)
    log_info "Upload not configured - skipping"
}

# Main
main() {
    check_credentials
    backup_database
    verify_backup
    clean_old_backups
    upload_backup

    log_info "Backup completed successfully"
}

main "$@"

# Restore function
restore_database() {
    local backup_file="$1"

    if [ ! -f "$backup_file" ]; then
        log_error "Backup file not found: $backup_file"
        exit 1
    fi

    log_info "Restoring database from $backup_file..."

    gunzip -c "$backup_file" | mysql -h"$DB_HOST" -u"$DB_USER" -p"$DB_PASSWORD" "$DB_NAME"

    log_info "Database restored successfully"
}

# If called with "restore" argument
if [ "${1:-}" = "restore" ]; then
    restore_database "${2:-}"
fi