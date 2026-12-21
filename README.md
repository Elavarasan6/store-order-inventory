# Store Order & Inventory Management System

A production-oriented retail store billing and inventory application built with Laravel 13, Blade, Bootstrap 5, MariaDB/MySQL, Eloquent, database queues, and PHPUnit.

## Features

- Product CRUD, code uniqueness, search, stock updates, and low-stock warnings
- Customer CRUD, search, details, order history, and email lookup
- Dynamic multi-product billing screen with live client calculations
- Server-side tax and total calculations using integer cents
- Atomic order creation with database transactions and `lockForUpdate()`
- Stock deduction only after successful order creation
- Generated printable bills and order history
- Database queued `SendOrderConfirmation` logging job
- REST APIs for orders, customer history, and low-stock products
- Seeded products and customers
- PHPUnit unit and feature tests

## Technology

- PHP 8.4
- Laravel 13.48
- MariaDB 13.1 / MySQL-compatible database
- Laravel Blade
- Bootstrap 5
- Vanilla JavaScript
- Eloquent ORM
- Laravel database queue
- PHPUnit 12

## Prerequisites

- PHP 8.3 or newer with `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `zip`, and `bcmath`
- Composer
- MariaDB or MySQL
- Node.js and npm
- Git

## Installation

```powershell
git clone <repository-url>
cd store-order-inventory
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Configure `.env`:

```dotenv
APP_NAME="Store Billing"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=store_inventory
DB_USERNAME=store_app
DB_PASSWORD=<database-password>

QUEUE_CONNECTION=database
LOW_STOCK_THRESHOLD=10
```

Create the database and application account in MariaDB/MySQL, then run:

```powershell
php artisan migrate --seed
```

For migrations and seeding separately:

```powershell
php artisan migrate
php artisan db:seed
```

## Running the Application

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Open `http://127.0.0.1:8000`.

## Authentication

The web application requires login. Demo accounts created by `php artisan db:seed`:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@retailpro.local` | `Admin@123` |
| Counter | `counter@retailpro.local` | `Counter@123` |

Administrators and counters can operate all retail, inventory, order, customer, profit, export, and cancellation features. Employee account creation is restricted to administrators.

The queue worker is required to process confirmation jobs:

```powershell
php artisan queue:work
```

To process one job:

```powershell
php artisan queue:work --once --stop-when-empty
```

## API Endpoints

### Create Order

`POST /api/orders`

```json
{
  "customer": {
    "name": "John",
    "email": "john@example.com"
  },
  "items": [
    {"product_id": 1, "quantity": 2},
    {"product_id": 2, "quantity": 5}
  ],
  "amount_paid": 200
}
```

Returns HTTP `201` on success or `422` for validation, quantity, or stock errors.

### Customer Order History

`GET /api/customers/orders?email=john@example.com`

Returns HTTP `200` with customer and order details, or `404` when the customer does not exist.

### Low-Stock Products

`GET /api/products/low-stock`

Returns products whose stock is lower than `LOW_STOCK_THRESHOLD`.

## Testing

Create a separate MariaDB test database and grant the application account access:

```sql
CREATE DATABASE store_inventory_test;
GRANT ALL PRIVILEGES ON store_inventory_test.* TO 'store_app'@'localhost';
GRANT ALL PRIVILEGES ON store_inventory_test.* TO 'store_app'@'127.0.0.1';
FLUSH PRIVILEGES;
```

Run the suite:

```powershell
php artisan test
```

Format PHP:

```powershell
vendor\bin\pint
```

## Key Implementation Decisions

- Product prices and tax percentages are stored as snapshots on order items.
- Monetary values use `decimal(12,2)` columns.
- Calculations use integer cents and half-up rounding to avoid floating-point inaccuracies.
- Relevant product rows are locked with `lockForUpdate()` inside a database transaction.
- Stock and order items are committed atomically.
- Confirmation emails are simulated by logging order details to Laravel's log.
- Bootstrap and Blade keep the interface framework-independent and easy to demonstrate.
- `amount_paid` is optional. When supplied, it must cover the grand total.
- `balance` represents change to return and is zero when no overpayment exists.
- Generated bills show invoice number, date, customer, itemized lines, totals, payment, and change in print-friendly format.

## AI Prompt Log

The professional, chronological AI development prompts are retained in the numbered files under [`prompts/`](prompts/). Routine confirmations and tool output are excluded.

## Submission Checklist

- [x] Public GitHub repository
- [x] Laravel application and README
- [x] Product, customer, order, API, queue, and low-stock functionality
- [x] PHPUnit unit and feature tests
- [x] Prompt log in `prompts/`
- [x] Payment status and order status badges
- [x] Printable/PDF invoice download
- [x] CSV order export
- [x] Stock movement ledger
- [x] Cancelled-order stock restoration
- [ ] 5-10 minute narrated application walkthrough recording
- [ ] Public recording link submitted to the HR email

Repository visibility should follow the HR email instruction: public access. The earlier PDF wording about private/shared access is superseded for submission by the explicit public-access requirement in the email.
