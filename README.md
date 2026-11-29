<<<<<<< HEAD
# Dormitory Management

A Laravel 12 web application for managing dormitory rooms, beds, residents, reservations, allocations, payments, expenses, maintenance, staff accounts, and financial reports.

## Requirements

- PHP 8.2+
- Composer
- MySQL/MariaDB or SQLite

## Setup

1. Install PHP dependencies:

   ```sh
   composer install
   ```

2. Configure `.env` and your database connection. Generate an application key if needed:

   ```sh
   php artisan key:generate
   ```

3. Run migrations and create the initial administrator:

   ```sh
   php artisan migrate --seed
   ```

4. Start Laravel:

   ```sh
   php artisan serve
   ```

Open the displayed local URL and sign in with one of the seeded accounts:

| Role | Email | Initial password |
|---|---|---|
| Administrator | `admin@dormitory.com` | `Admin123!` |
| Staff | `staff@dormitory.com` | `Staff123!` |
| Resident | `resident@dormitory.com` | `Resident123!` |

Change these initial passwords after setup. The seeder only creates accounts when their email is not already present, and does not reset existing passwords. The original `admin@example.com` account is also retained for existing installations.

## Modules

- Dashboard with room, bed, resident, allocation, reservation, maintenance, payment, and expense totals.
- Rooms and beds with room relationships.
- Resident records and emergency-contact details.
- Reservations and resident bed allocations.
- Payment and expense tracking.
- Maintenance requests and status tracking.
- Date-filtered financial reports.
- Sign-in/sign-out and administrator-managed staff accounts.

All management pages require authentication. Only administrator accounts can manage users; create staff accounts through **Users** after signing in as an administrator. Resident accounts are kept out of management pages and see a limited portal until an administrator links the login to a resident profile.

## Tests

```sh
php artisan test
```
=======
# Dormitory-Management
>>>>>>> 65c406b9bd11ae116891cea5713d40cf4ba06b28
