# Metflix

A movie booking site with a Netflix look, first made as a school project for ITEC 106. Pick a movie, choose a day, a showtime and your seats, then pay at the counter.

Built with Laravel 13, Blade, SQLite, Tailwind CSS and daisyUI.

## Getting started

You need PHP 8.3 or newer (with the curl, fileinfo, mbstring, openssl, pdo_sqlite and zip extensions), Composer and Node 22.

```powershell
composer install
npm install
npm run build
if (-not (Test-Path .env)) { Copy-Item .env.example .env; php artisan key:generate }
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000. `migrate` asks to create the database the first time.

## Accounts

`migrate --seed` creates these test accounts:

| Account | Log in at | Email | Password |
| --- | --- | --- | --- |
| Admin | `/admin/login` | `admin@metflix.test` | `metflix123` |
| User 1 | `/login` | `sherom@metflix.test` | `metflix123` |
| User 2 | `/login` | `user@metflix.test` | `metflix123` |

They are for local testing only. The password is public, so the seeder refuses to create them when `APP_ENV` is `production`.

To make your own accounts:

| Who | Log in at | How to get an account |
| --- | --- | --- |
| Customers | `/login` | Sign up on the site |
| Admins | `/admin/login` | Run `php artisan metflix:admin` |

Each login refuses the other kind of account. Admins set prices and formats, hide movies and see every booking. They cannot book seats.

## Movies

Movies come from [Cinemeta](https://v3-cinemeta.strem.io/manifest.json), a free API that needs no account or key. Metflix keeps movies released in the last 60 days, up to 24. Customers see the IMetflix movie and the newest others, 10 in total; hiding one on the admin page brings in the next. It checks for new ones on the first visit after 24 hours, when an admin presses **Refresh movies**, or when you run `php artisan metflix:sync`. If the API is down, the last movies stay.

Showtimes, the number of seats and the booking limits are in `app/Models/Booking.php`. The API does not give real cinema schedules.

## Commands

| Command | What it does |
| --- | --- |
| `php artisan serve` | Runs the site on your computer |
| `npm run dev` | Updates styles and scripts while you edit |
| `npm run build` | Builds the styles and scripts |
| `php artisan test` | Runs the tests |
| `php vendor/bin/pint` | Formats the PHP code |

## Deploying to Vercel

Vercel builds the `Dockerfile` and runs the site as a container. Your computer uses SQLite, but the live site needs a Postgres database, because Vercel does not keep files that the site writes.

1. In Vercel, import this repository, then create a Postgres database (such as Neon) from the Storage tab.
2. Add two environment variables to the project:
   - `APP_KEY`: the output of `php artisan key:generate --show`
   - `DB_URL`: the database's connection link, which starts with `postgresql://`
3. Set up the live database from Git Bash on your computer. The first line waits for you to paste the connection link and press Enter. It stays hidden.

   ```bash
   read -rs DB_URL && export DB_URL DB_CONNECTION=pgsql
   php -d extension=pdo_pgsql artisan migrate --force
   php -d extension=pdo_pgsql artisan metflix:sync
   php -d extension=pdo_pgsql artisan metflix:admin
   unset DB_URL DB_CONNECTION
   ```

4. Redeploy the project so it uses the new variables.

Run the `migrate` step again whenever a new version adds a migration. Never commit the two values.

## Data

On your computer, all data is in `database/database.sqlite`, which Git ignores. The original PHP and MySQL version is on the `old-design` branch.
