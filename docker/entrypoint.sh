#!/usr/bin/env sh
set -eu

cd /var/www/html

if [ ! -f .env ] && [ -f .env.example ]; then
  cp .env.example .env
fi

if [ "${GENERATE_APP_KEY:-true}" = "true" ] && [ -f .env ]; then
  if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
  fi
fi

wait_for_mysql() {
  if [ "${DB_CONNECTION:-mysql}" != "mysql" ]; then
    return
  fi

  echo "Waiting for MySQL at ${DB_HOST:-mysql}:${DB_PORT:-3306}..."
  ATTEMPT=1
  MAX_ATTEMPTS=${DB_WAIT_MAX_ATTEMPTS:-30}

  while [ "$ATTEMPT" -le "$MAX_ATTEMPTS" ]; do
    if php -r '
      $host = getenv("DB_HOST") ?: "mysql";
      $port = getenv("DB_PORT") ?: "3306";
      $db   = getenv("DB_DATABASE") ?: "laravel";
      $user = getenv("DB_USERNAME") ?: "root";
      $pass = getenv("DB_PASSWORD") ?: "";
      try {
        new PDO("mysql:host={$host};port={$port};dbname={$db}", $user, $pass, [PDO::ATTR_TIMEOUT => 3]);
        exit(0);
      } catch (Throwable $e) {
        exit(1);
      }
    '; then
      echo "MySQL is reachable."
      return
    fi

    echo "MySQL not ready yet (attempt ${ATTEMPT}/${MAX_ATTEMPTS})"
    ATTEMPT=$((ATTEMPT + 1))
    sleep 2
  done

  echo "MySQL did not become ready in time."
  exit 1
}

if [ "${1:-app}" = "app" ]; then
  wait_for_mysql

  php artisan storage:link || true
  php artisan config:clear
  php artisan migrate --force

  if [ "${RUN_SEEDER:-false}" = "true" ]; then
    php artisan db:seed --force
  fi

  php artisan optimize
  exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
fi

if [ "${1:-}" = "queue" ]; then
  wait_for_mysql
  exec php artisan queue:work --verbose --tries=3 --timeout=90
fi

if [ "${1:-}" = "scheduler" ]; then
  wait_for_mysql
  while true; do
    php artisan schedule:run --verbose --no-interaction
    sleep 60
  done
fi

exec "$@"
