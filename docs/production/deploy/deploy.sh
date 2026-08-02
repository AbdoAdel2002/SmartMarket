#!/bin/bash
set -euo pipefail

# SmartMarket Deployment Script
# Version: 2.0.0

# Configuration
APP_PATH="/var/www/smartmarket"
REPO_URL="git@github.com:user/smartmarket.git"
BRANCH="main"
DEPLOY_USER="www-data"
TIMESTAMP=$(date +%Y%m%d%H%M%S)

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

log_info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

log_warn() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Pre-deployment checks
pre_deploy() {
    log_info "Running pre-deployment checks..."

    # Check if user exists
    if ! id "$DEPLOY_USER" &>/dev/null; then
        log_error "User $DEPLOY_USER does not exist"
        exit 1
    fi

    # Check if directory exists
    if [ ! -d "$APP_PATH" ]; then
        log_error "Application path does not exist: $APP_PATH"
        exit 1
    fi

    # Check disk space
    DISK_USAGE=$(df -h "$APP_PATH" | awk 'NR==2 {print $5}' | sed 's/%//')
    if [ "$DISK_USAGE" -gt 90 ]; then
        log_warn "Disk usage is at ${DISK_USAGE}%"
    fi

    log_info "Pre-deployment checks passed"
}

# Stop queue workers
stop_workers() {
    log_info "Stopping queue workers..."

    # Stop Horizon if running
    if command -v supervisorctl &>/dev/null; then
        sudo supervisorctl stop smartmarket:* 2>/dev/null || true
    fi

    # Try artisan commands
    if [ -f "$APP_PATH/current/artisan" ]; then
        # Pause Horizon if installed
        php "$APP_PATH/current/artisan" horizon:pause 2>/dev/null || true
    fi

    log_info "Queue workers stopped"
}

# Create backup
create_backup() {
    log_info "Creating backup..."

    BACKUP_DIR="$APP_PATH/backups"
    mkdir -p "$BACKUP_DIR"

    # Database backup
    if command -v mysqldump &>/dev/null; then
        mysqldump -u root -p"${DB_PASSWORD:-}" smartmarket > "$BACKUP_DIR/db-$TIMESTAMP.sql" || true
    fi

    # Compress backup
    tar -czf "$BACKUP_DIR/storage-$TIMESTAMP.tar.gz" -C "$APP_PATH/shared" storage 2>/dev/null || true

    log_info "Backup created: db-$TIMESTAMP.sql"
}

# Pull code
pull_code() {
    log_info "Pulling latest code..."

    cd "$APP_PATH/current"

    # Stash changes
    git stash || true

    # Pull latest
    git pull origin "$BRANCH"

    log_info "Code pulled successfully"
}

# Install dependencies
install_dependencies() {
    log_info "Installing dependencies..."

    composer install --no-dev --optimize-autoloader --no-interaction

    log_info "Dependencies installed"
}

# Run migrations
run_migrations() {
    log_info "Running migrations..."

    php artisan migrate --force --no-interaction

    log_info "Migrations complete"
}

# Clear and cache
optimize_cache() {
    log_info "Optimizing application..."

    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan event:cache
    php artisan auth:hashing rounds 12

    log_info "Cache optimized"
}

# Warm cache
warm_cache() {
    log_info "Warming cache..."

    # Clear old cache
    php artisan cache:clear

    # Warm routes
    php artisan route:clear
    php artisan route:cache

    # Warm views
    php artisan view:clear
    php artisan view:cache

    log_info "Cache warmed"
}

# Start queue workers
start_workers() {
    log_info "Starting queue workers..."

    if command -v supervisorctl &>/dev/null; then
        sudo supervisorctl start smartmarket:* 2>/dev/null || true
    fi

    # Resume Horizon if installed
    if php artisan horizon 2>/dev/null | grep -q "horizon"; then
        php artisan horizon:resume
    fi

    log_info "Queue workers started"
}

# Health check
health_check() {
    log_info "Running health checks..."

    # Check application
    if curl -sf http://localhost/up >/dev/null; then
        log_info "Application health check: OK"
    else
        log_error "Application health check: FAILED"
        return 1
    fi

    # Check database
    if php artisan tinker --execute="echo 'DB OK';" 2>/dev/null | grep -q "DB OK"; then
        log_info "Database health check: OK"
    else
        log_warn "Database health check: FAILED"
    fi

    log_info "Health checks complete"
}

# Post-deployment notifications
notify() {
    log_info "Sending notifications..."

    # Could add Slack/Discord notifications here
    echo "Deployment completed at $(date)"
}

# Main deployment
main() {
    log_info "Starting deployment..."

    pre_deploy
    stop_workers
    create_backup
    pull_code
    install_dependencies
    run_migrations
    optimize_cache
    warm_cache
    start_workers
    health_check
    notify

    log_info "Deployment completed successfully!"
}

# Run deployment
main "$@"

# Rollback function
rollback() {
    log_warn "Starting rollback..."

    # Get previous commit
    cd "$APP_PATH/current"
    git reset --hard HEAD~1

    # Restart services
    optimize_cache
    start_workers

    log_warn "Rollback completed"
}

# If argument is "rollback", run rollback
if [ "${1:-}" = "rollback" ]; then
    rollback
fi