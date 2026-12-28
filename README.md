# Activity Report System

A Laravel web app for recording college activities. Lecturers submit activity reports, and everyone who is signed in can search and read them.

Built with Laravel 10, Blade, Tailwind CSS and MySQL.

## Features

- Sign up as a student or lecturer, with one admin account
- Submit an activity with its date, time, location, participants and an optional JPG, PNG or PDF attachment
- Search activities by title or lecturer, and filter by date
- Edit or delete your own activities (admins can manage all of them)
- Send feedback, which only the admin can read

## Run it

You need PHP 8.1 or newer, Composer, Node.js and MySQL (XAMPP works).

```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

Create a MySQL database called `ActivityReportSystem`, then:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://localhost:8000.

The seeder makes a demo admin: `admin@example.com` with password `admin123`. It is for local use only, so change it before putting the app online.

## Tests

```bash
php artisan test
```

The tests use an in-memory SQLite database, so they don't touch your real data.
