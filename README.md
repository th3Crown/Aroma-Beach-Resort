# Aroma Beach Resort Web-Based Reservation System

Capstone project, Negros Oriental State University, Bais City Campus.

Custom PHP 8.1+ MVC application with MySQL. No Composer packages are needed.

## Roles
- Customer: browse, book, pay through GCash, request cancel or reschedule.
- Staff: review reservations, monitor payments, handle change requests and refunds, view guests and occupancy.
- Admin: everything staff can do, plus accommodations and rates, resort content, users and reports.

## Run on XAMPP
1. Install XAMPP with PHP 8.1 or newer. Copy this folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL.
3. In phpMyAdmin create a database named `aroma_beach_resort` (utf8mb4).
4. Import in this order: `database/migrations/001_create_tables.sql`, `database/migrations/002_indexes.sql`, `database/seeds/seed.sql`.
5. Copy `.env.example` to `.env` and set `APP_URL` to the address you open, for example `http://localhost/Aroma%20Beach%20Resort`.
6. Optional demo data with busy dates for the reports: `C:\xampp\php\php.exe database\seeds\demo.php`
7. Open the `APP_URL` address in a browser.

Keep `PAYMENT_ENABLED=false` for local testing. Payments are then marked paid instantly without the real gateway.

## Demo accounts (password `Admin12345!`)
- admin@aromabeach.test
- staff@aromabeach.test
- customer@aromabeach.test

Change these before any real deployment.

## Structure
- `public/` web root: front controller, CSS, JS, images
- `routes/` route definitions
- `app/` controllers, services, repositories, models, views
- `core/` framework core: router, database, validator, view
- `database/` schema, seeds, demo data
