# Blog Project

A Laravel 13 blog application built with Tailwind CSS and daisyUI.

## Requirements

Before setting up the project, make sure you have the following tools installed:

- [Visual Studio Code](https://code.visualstudio.com/)
- [Git](https://git-scm.com/)
- [PHP](https://www.php.net/) (8.3 or higher)
- [Composer](https://getcomposer.org/)
- [Bun](https://bun.sh/)
- [Docker](https://www.docker.com/) (recommended for running the MariaDB database)

### Installing the tools

#### Windows (using winget)

```powershell
winget install Microsoft.VisualStudioCode
winget install Git.Git
winget install PHP.PHP.8.4
winget install Composer.Composer
winget install Oven-sh.Bun
```

#### macOS (using Homebrew)

```bash
brew install --cask visual-studio-code
brew install git php composer oven-sh/bun/bun
```

Verify the installations:

```bash
git --version
php -v
composer -V
bun -v
```

## PHP Extensions (`php.ini`)

Laravel and Composer require several PHP extensions to be enabled.

1. Find your active `php.ini` file:

```bash
php --ini
```

2. Open the `php.ini` file shown under **Loaded Configuration File** (if none is loaded on Windows, copy `php.ini-development` to `php.ini` in your PHP folder).

3. Make sure the following extensions are enabled by removing the leading semicolon (`;`):

```ini
extension=curl
extension=fileinfo
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=pdo_sqlite
extension=zip
```

> On Windows, also ensure `extension_dir = "ext"` is uncommented in `php.ini`.

4. Verify the enabled extensions:

```bash
php -m
```

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/SimonIljasevits/blog-project.git
cd blog-project
```

### 2. Install dependencies

Install PHP and frontend dependencies:

```bash
composer install
bun install
```

### 3. Configure environment variables

Create a `.env` file from `.env.example`:

```bash
cp .env.example .env
```

> On Windows Command Prompt, use `copy .env.example .env`.

Generate the application key:

```bash
php artisan key:generate
```

### 4. Set up the database and run migrations

The default `.env.example` is configured for MariaDB via Docker (`docker-compose.yml`). Start the database container:

```bash
docker compose up -d
```

> **Alternative (without Docker):** If you prefer SQLite, update `DB_CONNECTION=sqlite` in `.env`, remove or comment out the other `DB_*` lines, and create an empty `database/database.sqlite` file.

Run the database migrations:

```bash
php artisan migrate
```

Optionally, seed the database with sample posts:

```bash
php artisan db:seed
```

## Running the Project

Start the development server (Laravel server and Vite):

```bash
composer run dev
```

Open the application in your browser at:

```text
http://localhost:8000
```
