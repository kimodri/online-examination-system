# Online Examination System: EXAMORA

A Laravel-based online examination system for collaborative development.

Examora puts educators in full control — from question banks to real-time results while giving students a clean, focused space to perform at their best.



## Tech Stack

- PHP 8.3+
- Laravel 13
- Composer
- Node.js and npm
- Vite
- Bootstrap 5
- Shared team database

## Before You Start

Install these tools first:

- Git
- PHP 8.3 or newer
- Composer
- Node.js and npm
- A database client, such as MySQL Workbench

## Clone the Project

```bash
git clone <repository-url>
cd online-examination-system
```

Replace `<repository-url>` with the actual GitHub repository URL.

## Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install

Start the Laravel development server:

```bash
php artisan serve
```

In another terminal, start Vite:

```bash
npm run dev
```

Open the app at:

```text
http://localhost:8000
```

## Build Frontend Assets

For production-style compiled assets:

```bash
npm run build
```

## Run Tests

```bash
php artisan test
```

Run tests before pushing changes when possible.

## Useful Laravel Commands

Clear cached config:

```bash
php artisan config:clear
```

Clear app cache:

```bash
php artisan cache:clear
```
If dependencies are missing:

```bash
composer install
npm install
