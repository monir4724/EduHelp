#!/bin/sh
set -e

cd /var/www/html

# Ensure .env exists
if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

# Ensure writable directories exist
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database
chmod -R 775 storage bootstrap/cache database

# Read DB_CONNECTION from environment or .env (default: sqlite)
ACTIVE_DB_CONNECTION="${DB_CONNECTION:-$(grep -E '^DB_CONNECTION=' .env 2>/dev/null | head -n1 | cut -d'=' -f2 | tr -d '\r\"')}"
ACTIVE_DB_CONNECTION="${ACTIVE_DB_CONNECTION:-sqlite}"

# Ensure SQLite database file exists only when using SQLite
if [ "$ACTIVE_DB_CONNECTION" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-$(grep -E '^DB_DATABASE=' .env 2>/dev/null | head -n1 | cut -d'=' -f2 | tr -d '\r\"')}"
    DB_FILE="${DB_FILE:-database/database.sqlite}"
    if [ ! -f "$DB_FILE" ]; then
        mkdir -p "$(dirname "$DB_FILE")"
        touch "$DB_FILE"
    fi
fi

# Install Composer autoload/vendor if missing (e.g. fresh named volume)
if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist
fi

# Generate APP_KEY if empty
if ! grep -qE '^APP_KEY=base64:' .env 2>/dev/null; then
    php artisan key:generate --force --no-interaction
fi

# Run migrations
php artisan migrate --force --no-interaction

# Seed only when the database has no users yet (avoids duplicating curriculum rows on restart)
USER_COUNT=$(php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
try {
    echo Illuminate\Support\Facades\DB::table("users")->count();
} catch (Throwable $e) {
    echo 0;
}
')

if [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force --no-interaction
fi

# Build Vite assets if not already built
if [ ! -f public/build/manifest.json ]; then
    npm run build
fi

exec "$@"
