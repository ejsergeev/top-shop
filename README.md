# Top Shop

A small online shop written in plain PHP on top of a lightweight self-made MVC core:
a DI container, front controller with routing, repositories over PDO and Twig templates.

## Features

- Goods catalogue with pagination and item pages
- Basket stored in the session (add, remove, delete, totals)
- Checkout for guests and registered users
- Login / logout, passwords hashed with `password_hash`
- Order history for users, all orders and status management for admins
- Admin pages: users list and adding new goods
- Unit tests for the container and services (PHPUnit)

## Requirements

- PHP 7.4 with `pdo_mysql`
- MySQL 5.7+ / MariaDB 10.2+
- Composer

## Installation

```bash
git clone git@github.com:ejsergeev/top-shop.git
cd top-shop
composer install

mysql -u root -p < db/schema.sql
mysql -u root -p < db/seed.sql

cp config/local.php.dist config/local.php   # set your DB credentials here
```

### Running

With the PHP built-in server:

```bash
php -S localhost:8080 -t public public/index.php
```

Or with Apache: point a virtual host (for example `top-shop.local`) to the `public/` directory,
`mod_rewrite` must be enabled — routing rules are in `public/.htaccess`.

Seed users (password `123456` for both):

| Login | Role  |
|-------|-------|
| admin | admin |
| john  | user  |

## Tests

```bash
vendor/bin/phpunit
```

## Project structure

```
config/        application config, components of the container
controllers/   controllers, URL /{controller}/{action}
core/          App (front controller) and Container
db/            database schema and seed data
entities/      plain entity classes
public/        web root: index.php, css, .htaccess
repositories/  data access, one repository per table
services/      DB, Request, renderer and business logic services
tests/         PHPUnit tests
views/         Twig templates
```
