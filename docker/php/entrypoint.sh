#!/usr/bin/env bash
set -e

cd /var/www/html

# create project if not exists
if [ ! -f composer.json ]; then
  echo "[entrypoint] No composer.json -> creating new Laravel project..."
  composer create-project laravel/laravel .
fi

# install dependencies if vendor not exists
if [ ! -d vendor ]; then
  echo "[entrypoint] No vendor -> composer install"
  composer install
fi

# generate app key if .env not exists
if [ ! -f .env ]; then
  echo "[entrypoint] No .env -> copying .env.example and generating key"
  cp -n .env.example .env || true
  php artisan key:generate
fi

# install Filament if requested and not already present
if [ "${INSTALL_FILAMENT}" = "true" ]; then
  if ! grep -q '"filament/filament"' composer.json; then
    echo "[entrypoint] Installing Filament..."
    composer require filament/filament:"^3.2" --no-interaction
    php artisan filament:install --panels --no-interaction || true
  else
    echo "[entrypoint] Filament already present in composer.json — skipping"
  fi
fi

# wait for DB availability (up to 30 sec), then run migrations
php -r '
$h=getenv("DB_HOST")?: "db";
$p=(int)(getenv("DB_PORT")?: 3306);
$start=time();
do {
  $fp=@fsockopen($h,$p,$errno,$errstr,1);
  if($fp){fclose($fp); exit(0);}
  usleep(500000);
} while (time()-$start<30);
exit(1);
' || echo "[entrypoint] DB not reachable yet, continuing (dev)"

# run migrations
echo "[entrypoint] Running migrations (safe)"
php artisan migrate --force || true
php artisan db:seed --force || true

echo "[entrypoint] Starting PHP-FPM"
exec php-fpm
