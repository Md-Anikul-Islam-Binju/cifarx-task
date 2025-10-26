# Project Setup
composer update
# Project Setup .env
cp .env.example .env
# Project Setup Key
php artisan key:generate
# Project Setup migrate
php artisan migrate
# Admin Create
php artisan db:seed

# Admin User & Password
# user: admin@cifarx.com
# pass: cifarx2025
