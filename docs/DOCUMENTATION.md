# Metflix Documentation

| | |
| --- | --- |
| **Application** | Metflix, a movie ticket booking website |
| **Author** | Sherom Granada |
| **Built with** | Laravel 13, PHP 8.4, SQLite, Blade, Tailwind CSS 4, daisyUI 5 |
| **Source code** | https://github.com/SheromG/Metflix |
| **Last updated** | December 29, 2026 |

## Contents

1. [Overview](#1-overview)
2. [Features](#2-features)
3. [User guide](#3-user-guide)
4. [Administrator guide](#4-administrator-guide)
5. [Installation](#5-installation)
6. [How the system works](#6-how-the-system-works)
7. [Database](#7-database)
8. [Pages and routes](#8-pages-and-routes)
9. [Security](#9-security)
10. [Testing](#10-testing)
11. [Deployment](#11-deployment)
12. [Troubleshooting](#12-troubleshooting)
13. [Known limitations](#13-known-limitations)

## 1. Overview

Metflix lets customers see recently released movies, choose a day and a showtime, pick their seats and reserve them online. Payment is made at the cinema counter. Administrators control which movies are shown, their format and their price, and can see every booking.

The movie list is not typed in by hand. Metflix imports it from Cinemeta, a free online movie catalog, and checks for new releases once a day.

![The Metflix home page](images/home.jpg)

### Who uses it

| Role | What they can do |
| --- | --- |
| Visitor | Browse movies and see which seats are open |
| Customer | Everything a visitor can do, plus book seats, see their tickets and cancel bookings |
| Administrator | Manage movies and prices, refresh the movie list and see all bookings |

Customers and administrators have separate login pages. An administrator account cannot book seats, and a customer account cannot open the administrator pages.

## 2. Features

- Movies released in the last 60 days, imported automatically
- Five showtimes a day, open for booking up to seven days ahead, counting today
- A seat map with 80 seats, which marks the seats already taken
- Up to 10 seats in one booking
- Protection against two people booking the same seat
- Cancellation until the movie starts, which opens the seats again
- Two formats: standard **2D** and the premium **IMetflix** screen, which shows one movie at a time
- A layout that works on phones, tablets and computers

## 3. User guide

### Create an account

1. Select **Get started** on the home page, or open `/register`.
2. Enter your name, your email and a password of at least 8 characters.
3. Select **Create account**. You are logged in automatically.

If you already have an account, use **Log in** at the top of the page.

### Book seats

1. Open **Movies** and select a movie.
2. Choose a day, then a showtime.
3. Select your seats on the seat map. Striped seats are taken.
4. Check the seats and the total below the map, then select **Book seats**.

Your ticket appears in **My tickets**, with the amount to pay at the counter.

![Choosing seats on the seat map](images/seats.jpg)

### Cancel a booking

1. Open **My tickets**.
2. Select **Cancel booking** on the ticket, then confirm.

A booking cannot be cancelled after the movie has started.

![The My tickets page](images/tickets.jpg)

## 4. Administrator guide

Log in at `/admin/login`. The link is also at the bottom of every page while you are logged out.

### Manage movies

The **Movies** page lists every current movie, including hidden ones. Change a movie, then select **Save** under it.

| Setting | Effect |
| --- | --- |
| Price in pesos | The price of one seat, from 1 to 100,000. Existing bookings keep their total. |
| Format | 2D or IMetflix. Choosing IMetflix returns the previous IMetflix movie to 2D at ₱300. It does not change this movie's price, so set that too. |
| Show to customers | Turn this off to hide the movie and stop new bookings. Existing tickets stay valid. |

Customers see up to 10 movies: the IMetflix movie first, then the newest releases. When you hide one of them, the next newest takes its place.

Select **Refresh movies** to import new releases immediately. Your prices, formats and hidden movies are kept.

![The Manage movies page](images/admin-movies.jpg)

### See bookings

The **Bookings** page lists all bookings, newest first, with the customer, movie, showtime, seats and amount to pay. Cancelled bookings are deleted, so they do not appear.

### Add an administrator

Administrators cannot sign up on the website. Someone with access to the server creates the account with this command:

```bash
php artisan metflix:admin
```

## 5. Installation

### Requirements

- PHP 8.3 or newer with the `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite` and `zip` extensions
- Composer
- Node.js 22 with npm

### Steps (Windows PowerShell)

```powershell
git clone https://github.com/SheromG/Metflix.git
cd Metflix
composer install
npm install
npm run build
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000. If `migrate` asks to create the database, answer yes. The first visit imports the movies, so it needs an internet connection.

### Test accounts

`php artisan migrate --seed` creates three accounts. All use the password `metflix123`.

| Role | Login page | Email |
| --- | --- | --- |
| Administrator | `/admin/login` | `admin@metflix.test` |
| Customer | `/login` | `sherom@metflix.test` |
| Customer | `/login` | `user@metflix.test` |

This password is public. The accounts are for local testing and the demo only, and are never created when `APP_ENV` is `production`.

### Useful commands

| Command | Purpose |
| --- | --- |
| `php artisan serve` | Run the website locally |
| `npm run dev` | Rebuild styles and scripts while editing |
| `npm run build` | Build styles and scripts once |
| `php artisan metflix:sync` | Import movies now |
| `php artisan metflix:admin` | Create an administrator |
| `php artisan test` | Run the automated tests |
| `php vendor/bin/pint` | Format the PHP code |

## 6. How the system works

### Structure

Metflix is a standard Laravel application. The server builds each page with Blade templates, and a small script adds the live seat total, the row arrows and the intro animation.

| Location | Responsibility |
| --- | --- |
| `routes/web.php` | Web addresses and who may use them |
| `app/Http/Controllers` | Handles each request |
| `app/Http/Middleware/EnsureRole.php` | Keeps customers and administrators apart |
| `app/Models` | Movies, bookings, seats and users, with their rules |
| `app/Actions/ImportMovies.php` | Imports movies from Cinemeta |
| `app/Console/Commands` | The `metflix:sync` and `metflix:admin` commands |
| `resources/views` | Page templates |
| `resources/css`, `resources/js` | Styles and scripts |
| `database` | Table definitions and test accounts |
| `tests/Feature` | Automated tests |

### Booking a seat

1. The server checks that the movie is showing, the showtime is still open, and there are 1 to 10 different, valid seats.
2. It calculates the total from the current price. The browser never sends a price.
3. It saves the booking and its seats together. If any part fails, nothing is saved.
4. The database refuses a seat that is already booked for the same movie and time. The customer is then asked to pick again.

Step 4 matters when two customers submit at the same moment: only one booking can succeed.

### Importing movies

An import runs in any of these cases:

- Someone opens the home or Movies page more than 24 hours after the last import
- An administrator selects **Refresh movies**
- Someone runs `php artisan metflix:sync`

Metflix keeps up to 24 movies that have a title, a description and a release date within the last 60 days. Movies that are no longer on the list stop showing, but stay in the database so old tickets still work. If no visible movie uses IMetflix, the first movie on the imported list gets that format at ₱750.

If Cinemeta cannot be reached, the current movies stay as they are, and an automatic import is tried again on a visit at least 10 minutes later.

### Settings

These values are in the code:

| Setting | Value | Location |
| --- | --- | --- |
| Showtimes | 10:00 AM, 12:30 PM, 3:00 PM, 5:30 PM, 8:00 PM | `SHOWTIMES` in `app/Models/Booking.php` |
| Days open for booking | 7 | `DAYS` in `app/Models/Booking.php` |
| Seats per booking | 10 | `MAX_SEATS` in `app/Models/Booking.php` |
| Seat map | Rows A to H, 10 seats each | `ROWS` and `SEATS_PER_ROW` in `app/Models/Booking.php` |
| Movies shown to customers | 10 | `MAX_LISTED` in `app/Models/Movie.php` |
| Standard prices | ₱300 for 2D, ₱750 for IMetflix | `app/Models/Movie.php` |
| Time zone | Asia/Manila | `config/app.php` |

## 7. Database

The main tables are listed below. Laravel also creates supporting tables for sessions, cache and password resets.

### `users`

| Column | Description |
| --- | --- |
| `id` | Primary key |
| `name` | Full name |
| `email` | Unique, used to log in |
| `password` | Hashed password |
| `is_admin` | Whether the account is an administrator |

### `movies`

| Column | Description |
| --- | --- |
| `id` | Primary key |
| `imdb_id` | Unique movie number from Cinemeta, also used to load the picture |
| `name`, `description` | Movie details |
| `released_on` | Release date |
| `format` | `2D` or `IMetflix` |
| `price` | Price of one seat in whole pesos |
| `is_current` | Whether the movie was in the latest import |
| `is_hidden` | Whether an administrator has hidden it |

### `bookings`

| Column | Description |
| --- | --- |
| `id` | Primary key, shown as the ticket number |
| `user_id` | The customer, from `users` |
| `movie_id` | The movie, from `movies` |
| `starts_at` | Date and time of the showing |
| `format` | Format when the booking was made |
| `total` | Amount to pay in whole pesos, set when the booking was made |

### `booking_seats`

| Column | Description |
| --- | --- |
| `id` | Primary key |
| `booking_id` | The booking, from `bookings` |
| `movie_id`, `starts_at` | The showing, repeated here for the rule below |
| `seat` | Seat name, such as `D5` |

The combination of `movie_id`, `starts_at` and `seat` must be unique. This rule prevents double booking.

### Relationships

- One user has many bookings.
- One movie has many bookings.
- One booking has 1 to 10 seats. Deleting a booking also deletes its seats.

## 8. Pages and routes

| Method | Address | Purpose | Access |
| --- | --- | --- | --- |
| GET | `/` | Home page | Everyone |
| GET | `/movies` | Movie list | Everyone |
| GET | `/movies/{movie}` | Movie details and seat map | Everyone |
| GET, POST | `/register` | Create a customer account | Logged out |
| GET, POST | `/login` | Customer login | Logged out |
| GET, POST | `/admin/login` | Administrator login | Logged out |
| POST | `/logout` | Log out | Logged in |
| GET | `/tickets` | The customer's tickets | Customers |
| POST | `/movies/{movie}/bookings` | Book seats | Customers |
| DELETE | `/bookings/{booking}` | Cancel a booking | The customer who made it |
| GET | `/admin/movies` | Manage movies | Administrators |
| PUT | `/admin/movies/{movie}` | Change a movie | Administrators |
| POST | `/admin/movies/refresh` | Import movies now | Administrators |
| GET | `/admin/bookings` | All bookings | Administrators |

## 9. Security

- **Passwords** are stored as hashes and never as plain text.
- **Separate logins:** each login page accepts only its own type of account. A wrong login always gives the same message, so it does not reveal which part was wrong.
- **Login limit:** after 5 wrong attempts for the same email and network address, logging in is blocked for up to a minute.
- **Sign-up limit:** sign-ups are limited to 10 a minute for each network address.
- **Administrator access** cannot be requested through the sign-up form.
- **Private tickets:** customers can see and cancel only their own bookings.
- **Form protection:** Laravel's CSRF protection stops other websites from submitting forms for a logged-in user.
- **Checked input:** the server checks every form, even if someone bypasses the page's own checks.
- **Secrets** such as `APP_KEY` stay in `.env` or the host's settings, and are not stored in Git.

## 10. Testing

Run the 22 automated tests with:

```bash
php artisan test
```

They use a temporary database and a simulated movie catalog, so they change no real data and need no internet connection.

| Test file | What it covers |
| --- | --- |
| `BookingTest` | Booking, taken seats, invalid input, cancelling, started movies |
| `LoginTest` | Sign-up, separate logins, page access, login limits, test accounts, the demo notice |
| `MovieTest` | Importing, keeping administrator choices, API failure, the 10-movie limit, movie settings |

## 11. Deployment

The public demo runs on Vercel as a container built from the `Dockerfile`. The build creates a SQLite database with the current movies and the test accounts.

1. Import the GitHub repository in Vercel.
2. Add an environment variable named `APP_KEY`, with the output of `php artisan key:generate --show`.
3. Deploy.

**The demo does not keep data permanently.** Vercel does not save files that the website writes, so new accounts, bookings and changes can disappear at any time. The administrator password is public, so visitors should not use a real email or password. The login and sign-up pages show this warning.

For a real cinema website, use a hosted Postgres or MySQL database, set `APP_ENV` to `production`, and create a private administrator account. Metflix has not been tested with those databases.

## 12. Troubleshooting

| Problem | Solution |
| --- | --- |
| `php: command not found` | Install PHP 8.3 or newer, then restart the terminal and the code editor. |
| Pages show a 500 error | Make sure `APP_KEY` is set. Locally, run `php artisan key:generate`. |
| "Vite manifest not found" | Run `npm install`, then `npm run build`. |
| "No such table" | Run `php artisan migrate`. |
| No movies are showing | Check the internet connection, then run `php artisan metflix:sync`. It shows the reason if it fails. |
| "The email or password is wrong" with correct details | Use the right login page: `/login` for customers, `/admin/login` for administrators. |
| A 403 page | The account does not have access to that page. Log out and use the other type of account. |

## 13. Known limitations

- Payment is made at the counter. There is no online payment.
- There is no password reset, email verification or email notification.
- Every movie uses the same daily showtimes and seat map. Cinemeta does not provide cinema schedules.
- The movie list shows recent releases worldwide, not what is playing in a specific country.
- Movies and pictures depend on Cinemeta, a free service with no uptime guarantee.
- There is one cinema location.

---

Metflix is not affiliated with Netflix. Movie details and pictures come from Cinemeta and belong to their owners.
