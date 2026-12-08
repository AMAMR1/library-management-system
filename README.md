# Library Management System

A Laravel 12 library application for managing a book catalog, member records, borrowing, returns, and loan history. The interface is built with Blade, plain CSS, and JavaScript, with Vite used to build frontend assets.

## Features

- Browse and search books, filter by availability, and navigate paginated results.
- Admin-only book creation, editing, and deletion.
- Admin-only access to member lists and details, plus member creation, editing, and deletion.
- Borrow available books, return borrowed books, and review borrowing history.
- Registration, login, logout, password reset, profile management, and email verification.
- Verified users can access the dashboard. Admin accounts are provisioned explicitly by an operator.

## Technology

- PHP 8.2 or later and Laravel 12
- Blade, plain CSS, JavaScript, and Vite
- SQLite by default; configure another Laravel-supported database through `.env` if needed
- Pest and Laravel's feature testing tools

## Local setup

Requirements: PHP with Laravel's required extensions and PDO SQLite, Composer, Node.js, and npm.

```sh
composer install
cp .env.example .env
php artisan key:generate
```

The example environment uses SQLite. Create its local database file if it does not exist, then migrate and build the frontend:

```sh
if [ ! -f database/database.sqlite ]; then touch database/database.sqlite; fi
php artisan migrate
npm ci
npm run build
php artisan serve
```

In PowerShell, copy the environment template and create the SQLite file if needed with:

```powershell
Copy-Item .env.example .env
if (-not (Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File | Out-Null }
```

Run `php artisan serve` after setup and open the URL it prints. For frontend development, run `npm run dev` in a second terminal. Keep your local `.env` and SQLite database out of version control.

## Email verification and mail setup

New registrations are unverified until the user follows the verification link. The example uses `MAIL_MAILER=log`, which writes verification and password reset messages to the application log instead of delivering them. For local manual verification, retrieve the link from `storage/logs/laravel.log`.

To send mail, configure a supported mail transport in the local or deployment `.env` (for example `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, and `MAIL_FROM_ADDRESS`). Use credentials provided by your mail service and never commit them. Configure and test delivery in the deployment environment; this repository does not include mail service credentials.

## Admin account provisioning

Public registration creates normal-user accounts. Register an account, verify its email, then promote it from a trusted machine using Tinker:

```sh
php artisan tinker
```

```php
$user = \App\Models\User::where('email', 'you@example.com')->firstOrFail();
$user->forceFill(['is_admin' => true])->save();
```

The database seeder creates a development test account using the user factory's default password. Do not run the development seeder against production data, and change credentials for any local demo account before sharing that environment.

## Database migrations

Apply schema migrations with:

```sh
php artisan migrate
```

The migrations include unique database indexes for member email and phone. Before applying them to an existing database, check that its member records contain no duplicate values. For production, take and verify a backup, then apply migrations during deployment with `php artisan migrate --force`. Do not use `migrate:fresh` or `db:wipe` against a database containing data.

The automated tests use the in-memory SQLite database configured in `phpunit.xml`; they do not require or modify the local application database.

## Tests

Run the full suite with:

```sh
php artisan test
```

## Screenshots

Add reviewed screenshots under `docs/screenshots/` and link them here before publication. Suggested captures: the dashboard, book catalog, book details, borrowing history, and admin member management. Do not include real member information or credentials in screenshots.

## Production deployment notes

- Set a unique `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, and the HTTPS `APP_URL` in the deployment environment.
- Enable secure session cookies when serving over HTTPS.
- Configure production mail delivery and database, cache, session, and queue services.
- Build assets with `npm ci && npm run build`; serve the application with the web server document root set to `public/`.
- Keep `.env`, database files, logs, credentials, and production data out of version control.

## License

This project is licensed under the MIT License; see [LICENSE](LICENSE).

Copyright (c) 2026 Syed Ammar Zubair.

The Composer package name is `amamr1/library-management-system`; its owner namespace is `amamr1`.
