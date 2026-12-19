# bin/worktree-setup.sh
#!/usr/bin/env bash
set -e
composer install
npm install
[ -f .env ] || cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed --force
