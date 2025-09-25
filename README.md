Booking App

A simple booking system built with Laravel 12 and Tailwind CSS (Breeze).
Allows users to register, login, and create bookings with full-day, half-day, or custom time slots.

---

Requirements

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL (database included)

---

Installation & Setup

1. Clone the repository
   git clone https://github.com/chintanundhad1718/booking-app.git
   cd booking-app

2. Install PHP dependencies
   composer install

3. Install frontend dependencies
   npm install
   npm run dev
   npm run build

4. Set up the environment file
   cp .env.example .env
   - Update `.env` with your database credentials.
   - If using SQLite, you can use the included database file.

5. Generate application key
   php artisan key:generate

6. Run migrations (if using fresh database)
   php artisan migrate

---

Common Issues

- Project not working / classes not found:
  composer dump-autoload
  npm install
  npm run dev

---

Running the App

Start the Laravel development server:
  php artisan serve

Visit: http://127.0.0.1:8000

- Register a new account
- Login
- Access the booking form

License

This project is open-source and free to use.
