# Community Library

The starting project for the *Mastering Symfony* training of 30 November 2026: the Community Library app as it stands at the end of the Symfony Pack (book catalogue, authors, genres, members, loans, slug-based URLs).

Symfony 8.1, PHP 8.4. This guide runs it on SQLite, so no database server and no Docker are needed.

## Requirements

- PHP 8.4 or later, with the `pdo_sqlite` extension
- Composer
- The [Symfony CLI](https://symfony.com/download) (optional, for `symfony serve`)

Check your PHP setup with:

```bash
php -v
php -m | grep -i pdo_sqlite
```

## Installation

1. **Clone the project and install its dependencies.**

   ```bash
   git clone <this repository's URL> community-library
   cd community-library
   composer install
   ```

2. **Point Doctrine at SQLite.** The committed `.env` targets PostgreSQL; override it in a `.env.local` file, which Git ignores:

   ```bash
   echo 'DATABASE_URL="sqlite:///%kernel.project_dir%/var/data_%kernel.environment%.db"' > .env.local
   ```

3. **Create the schema.** The migrations create the database file (`var/data_dev.db`) themselves; skip `doctrine:database:create`, which SQLite does not support.

   ```bash
   php bin/console doctrine:migrations:migrate -n
   ```

4. **Load the fixtures:** 30 books, their authors and genres, and the accounts below.

   ```bash
   php bin/console foundry:load-fixtures catalog -n
   ```

5. **Start the server.**

   ```bash
   symfony serve
   # or, without the Symfony CLI:
   php -S 127.0.0.1:8000 -t public
   ```

   Then open the URL the command prints (http://127.0.0.1:8000 with `php -S`).

## Accounts

Every account's password is `password`.

| Email | Role |
|---|---|
| `admin@library.local` | `ROLE_ADMIN` |
| `manager@library.local` | `ROLE_MANAGER` |
| `librarian@library.local` | `ROLE_LIBRARIAN` |
| `webmaster@library.local` | `ROLE_WEBMASTER` |
| `reader@library.local` | `ROLE_USER` |

## Starting over

To reset the data, delete the database file and run steps 3 and 4 again:

```bash
rm var/data_dev.db
php bin/console doctrine:migrations:migrate -n
php bin/console foundry:load-fixtures catalog -n
```
