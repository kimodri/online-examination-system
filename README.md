# Online Examination System

A Laravel-based online examination system for collaborative development.

This guide explains how to clone the project, configure the local environment, connect to the shared database, and start developing safely.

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

You also need the shared database credentials from the project owner or team lead. Do not commit database passwords, production secrets, or private credentials to Git.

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


## IVE ALREADY INCLUDED THE DB CREDENTIALS ON THE .ENV FILE
## IT CAN ALSO BE USED FOR LOCAL DEV


## Run the App Locally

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

List registered routes:

```bash
php artisan route:list
```

Run pending migrations only:

```bash
php artisan migrate
```

Only run migrations against the shared database after checking with the team.

## Troubleshooting

If the app cannot find the application key:

```bash
php artisan key:generate
```

If environment changes are not applying:

```bash
php artisan config:clear
```

If frontend changes are not showing:

```bash
npm run dev
```

If dependencies are missing:

```bash
composer install
npm install
