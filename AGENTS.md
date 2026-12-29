# AGENTS.md

- Laravel 13 needs PHP 8.3 or newer. Do not use the PHP 8.2 in `C:\xampp`.
- Dark theme only. Keep the Netflix look and the animated logo intro.
- Movies come from Cinemeta through `app/Actions/ImportMovies.php`. Tests must fake it; `tests/TestCase.php` blocks real requests.
- The unique index on `booking_seats` prevents double booking. Keep it.
- Customers and admins share the `users` table, separated by `is_admin`. Never make `is_admin` fillable.
- Before finishing, run `php artisan test`, `npm run build` and `php vendor/bin/pint --test`.
- The Vercel site is a throwaway demo on SQLite with `APP_ENV=demo`, built by the `Dockerfile`. Its data resets.
