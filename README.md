# Symfony 4 E-commerce

Simple e-commerce application built with Symfony 4, Doctrine and Stripe.

## Features
- Product catalog with categories
- Search functionality
- Shopping cart (session-based)
- Checkout with Stripe payment
- Admin dashboard (product CRUD, order list)
- Data fixtures for seeding

## Stack
- Symfony 4.1
- Doctrine ORM
- Twig 2.x
- Bootstrap 4.1
- Stripe PHP SDK
- Webpack Encore

## Setup
```bash
composer install
php bin/console doctrine:database:create
php bin/console doctrine:schema:update --force
php bin/console doctrine:fixtures:load
php bin/console server:run
```

Set Stripe keys in `.env.local`.
