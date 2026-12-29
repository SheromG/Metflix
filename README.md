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

They are for local testing and the demo. The password is public, so the seeder refuses to create them when `APP_ENV` is `production`.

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

## Demo on Vercel

Vercel builds the `Dockerfile` and runs the site as a container. The build creates a SQLite database with the current movies and the test accounts above, so no database setup is needed.

1. In Vercel, import this repository.
2. Add one environment variable, `APP_KEY`: the output of `php artisan key:generate --show`. Never commit it.
3. Deploy.

This setup is for a demo only:

- Vercel does not keep files that the site writes. New accounts, bookings and admin changes disappear when the container restarts, and a redeploy starts again.
- Under heavy traffic Vercel can run more than one container. Each has its own data, so a booking may not show up everywhere.
- The admin password is public. Anyone can change movies and see the names, emails and bookings of people who sign up.

For a real site, use a hosted Postgres or MySQL database and set `APP_ENV` to `production`, which also blocks the test accounts.

## Data

On your computer, all data is in `database/database.sqlite`, which Git ignores. The original PHP and MySQL version is on the `old-design` branch.
