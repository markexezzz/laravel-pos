# Laravel POS – TFA5 (IT0049 Web System Technologies)

A Laravel rebuild of the TFA1 POS application. Four pages, using a static PHP array as a temporary data source for the account pages.

| URL          | Route name  | Controller@method            | View                          |
|--------------|-------------|------------------------------|-------------------------------|
| `/`          | `home`      | `PageController@home`        | `pages/home.blade.php`        |
| `/about`     | `about`     | `PageController@about`       | `pages/about.blade.php`       |
| `/customers` | `customers` | `CustomerController@index`   | `customers/index.blade.php`   |
| `/users`     | `users`     | `UserController@index`       | `users/index.blade.php`       |

Shared layout and navigation: `resources/views/layouts/app.blade.php`.
Static arrays (6 records each) live in `CustomerController` and `UserController`.

## Requirements
PHP 8.3+, Composer.

## Setup
```bash
git clone <your-repo-url> laravel-pos
cd laravel-pos
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # default DB is SQLite
php artisan migrate --seed          # optional: pages don't need the DB yet
php artisan serve
```
Open http://127.0.0.1:8000.

## Artisan commands used
```bash
php artisan route:list
php artisan make:controller PageController
php artisan make:controller CustomerController
php artisan make:controller UserController
```

## Deployment
Hosted link: _<paste your live URL here>_
