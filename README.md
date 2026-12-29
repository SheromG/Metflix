# Metflix

A movie ticket booking website with a Netflix-inspired design. Customers pick a movie, choose their seats and pay at the counter. Administrators manage the movies and see every booking.

![The Metflix home page](docs/images/home.jpg)

## Features

- New movies imported daily from Cinemeta
- Seat map with protection against double booking
- Separate customer and administrator logins
- Prices, formats and visible movies managed by administrators
- Works on phones, tablets and computers

**Built with** Laravel 13, Blade, SQLite, Tailwind CSS and daisyUI.

## Getting started

You need PHP 8.3 or newer, Composer and Node.js 22.

```bash
git clone https://github.com/SheromG/Metflix.git
cd Metflix
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000.

## Test accounts

All accounts use the password `metflix123`. They are for local testing and the demo only.

| Role | Login page | Email |
| --- | --- | --- |
| Administrator | `/admin/login` | `admin@metflix.test` |
| Customer | `/login` | `sherom@metflix.test` |
| Customer | `/login` | `user@metflix.test` |

## Documentation

The [full documentation](docs/DOCUMENTATION.md) covers the user and administrator guides, database, security, testing, deployment and troubleshooting.

## Author

Sherom Granada. First made as a school project for ITEC 106. The original PHP and MySQL version is on the `old-design` branch.

Metflix is not affiliated with Netflix. Movie details and pictures come from Cinemeta and belong to their owners.
