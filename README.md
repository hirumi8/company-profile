<p align="center">
    <img src="public/image/arkato-logo.png" alt="Uniteda Arkato" width="240">
</p>

<p align="center">
    <img src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white" alt="PHP 8.3">
    <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
    <img src="https://img.shields.io/badge/License-MIT-green" alt="MIT License">
</p>

# Uniteda Arkato Company Profile

A Laravel application for presenting company information and managing selected website content through a private administrator panel.

## About the project

The public website brings together the company profile, project portfolio, equipment catalogue, news, and contact information. Administrators can maintain news, equipment, and company details without editing source files.

The admin sign-in is implemented with Laravel sessions and hashed passwords. It does not use a third-party authentication starter kit.

## Features

- Session-based administrator login and logout.
- Dashboard with content summaries.
- News management with image upload and form validation.
- Equipment and service catalogue management with image upload and form validation.
- Company profile and contact information editor.
- PDF export for the equipment report.
- Public pages for projects, company information, news, equipment, and contact details.

## Getting started

### Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm

### Installation on Windows

Run these commands from the project directory in PowerShell:

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
if (!(Test-Path database\database.sqlite)) { New-Item -ItemType File -Path database\database.sqlite | Out-Null }
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
```

Create an administrator interactively. The password must contain at least 12 characters:

```powershell
php artisan admin:create
```

Start the local development server:

```powershell
php artisan serve
```

Open `http://127.0.0.1:8000` for the public website or `http://127.0.0.1:8000/admin/login` for the administrator panel.

## Tests

Run the application tests and build the frontend assets with:

```powershell
php artisan test
npm run build
```

## Database

The project uses SQLite and includes sample records for local development. Run `php artisan migrate --seed` to prepare the database. A SQL export for the assignment is available at [`database/companyprofile.sql`](database/companyprofile.sql). Administrator accounts are created separately with `php artisan admin:create`.

## Deploying on Wasmer

The `Anybuild` configuration prepares the public upload link, runs production migrations, uses MySQL and database-backed sessions, and stores uploaded images in a persistent Wasmer volume. Before the first deployment:

1. Add a managed **MySQL** database to the Wasmer application. Review Wasmer's current plan and database pricing before provisioning it.
2. Set `APP_KEY` in Wasmer's Environment Variables. Generate a key locally with `php artisan key:generate --show`; copy the value directly into Wasmer and never commit it.
3. Keep the database connection variables provided by Wasmer (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, and `DB_PASSWORD`). The application maps `DB_NAME` to Laravel's database name setting.
4. Deploy the `main` branch. The migration runs automatically; it does not seed demo content or create an admin account.
5. Once, using Wasmer SSH, run `php artisan db:seed --force` to add the initial public content, then run `php artisan admin:create` to create your production administrator.

The upload volume is named `company-profile-uploads`. Do not rename or remove it unless you intend to discard its stored images. See the [Wasmer database guide](https://docs.wasmer.io/edge/learn/databases) and [volume guide](https://docs.wasmer.io/edge/learn/volumes).

## Contributing

This repository is maintained as a web engineering course project. Changes should preserve the existing public pages and pass the project test suite.

## Security

Do not commit `.env`, passwords, or other credentials. The local `.env` file and SQLite database are excluded by `.gitignore`.

## License

This project declares the MIT License. Company materials and images remain subject to their respective sources and ownership.
