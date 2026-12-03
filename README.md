# Bloom Studio: Booking System

A booking system for beauty salons. Clients choose a service, pick an available time, and confirm their appointment in a few steps. The salon manages bookings from an admin panel.

## Features

**Client side**

- Choose from a list of services with prices and durations
- Pick a date and see only the free time slots
- Booked slots are disabled, so double bookings are not possible
- Closed days (Sunday) and past dates are blocked
- Responsive design, dark and light mode, and reduced-motion support

**Admin side** (in progress)

- View today's bookings and change their status (confirmed, completed, cancelled)
- Manage services and prices
- Set working hours and closed days

## Tech Stack

- **Backend:** Laravel 13, PHP 8.3
- **Database:** SQLite locally, PostgreSQL (Neon) in production
- **Frontend:** Blade, vanilla CSS and JavaScript, inline SVG graphics

## Double-booking Prevention

Each booking stores a `slot_key` such as `2026-12-05|10:00`, with a unique index in the database. If two clients try to book the same slot at the same moment, the database rejects the second one. Cancelled bookings clear their `slot_key`, so the slot becomes free again.

## Getting Started

Requirements: PHP 8.2+, Composer, and Node.js (optional, for assets).

```bash
git clone https://github.com/beydjamel/booking-system.git
cd booking-system

composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed

php artisan serve
```

Then open http://127.0.0.1:8000

## Project Structure

- `database/migrations`: services, availability, bookings, and user roles
- `app/Models`: `Service`, `Availability`, `Booking`
- `database/seeders`: demo services and working hours

## Roadmap

- Finish the admin dashboard
- Email or SMS confirmation
- Online payment option

## Author

Built by **Bey Djamel** as a portfolio project.
