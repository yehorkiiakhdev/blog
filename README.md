# Laravel Blog

A Laravel blog with Blade templates, Tailwind CSS, and a MariaDB database. Vite builds the frontend assets, and Docker Compose runs the local database.

## Requirements

- Git and VS Code
- PHP 8.4.1 or newer (PHP 8.x) and Composer
- Bun and Node.js 22.12 or newer
- Docker Desktop with Docker Compose

On Windows, run the commands below in Git Bash.

## 1. Configure PHP

Check which `php.ini` the command-line version of PHP loads.

```bash
php -v
php --ini
php -m
```

If `fileinfo` or `pdo_mysql` is missing from `php -m`, open the `php.ini` shown under **Loaded Configuration File** and uncomment the corresponding line. Keep one active entry per extension.

```ini
extension=fileinfo
extension=pdo_mysql
```

If Composer reports any other missing extensions, enable them in the same file and run `php -m` again.

## 2. Clone the repository and install dependencies

```bash
git clone https://github.com/yehorkiiakhdev/blog.git
cd blog
code .
composer install
bun install
```

## 3. Create the local environment

```bash
cp .env.example .env
php artisan key:generate
```

`.env.example` contains the local MariaDB settings used by Docker Compose. Laravel connects to the database on `127.0.0.1:33062`. Keep `.env` local because it contains the generated application key.

## 4. Start MariaDB and run migrations

Start Docker Desktop, then run the following commands from the project directory.

```bash
docker compose up -d
docker compose ps
php artisan migrate
```

If Laravel reports a connection error on the first run, check the database logs with `docker compose logs db`. Once MariaDB is ready for connections, run `php artisan migrate` again.

## 5. Run the application

```bash
composer run dev
```

Open [http://localhost:8000](http://localhost:8000) to view the application. Vite uses port `5173` to serve CSS and JavaScript during development.

To start Laravel and Vite separately, run `php artisan serve` in one terminal and `bun run dev` in another. Run both commands from the project directory.