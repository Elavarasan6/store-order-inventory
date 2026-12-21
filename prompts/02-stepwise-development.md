# 02 - Stepwise Development Prompt Set

## Prompt 2.1 - Environment Inspection

**Role**

Act as a senior Laravel developer and local environment specialist.

**Task**

Inspect PHP, Composer, Node.js, npm, MySQL/MariaDB, and Git. Report the exact versions and identify missing prerequisites.

**Constraints**

- Do not begin implementation before the environment is verified.
- Do not assume that a failed or missing command is installed.
- Report exact terminal errors.

## Prompt 2.2 - Laravel Project Setup

**Role**

Act as a Laravel architect.

**Task**

Create the Laravel project, configure the database connection, generate the application key, run migrations, start the development server, and verify an HTTP 200 response.

**Constraints**

- Use Laravel 13 or another Laravel version compatible with the installed PHP version.
- Configure MariaDB/MySQL through environment variables.
- Do not proceed until database connectivity is verified.

## Prompt 2.3 - Database Schema

**Role**

Act as a database architect.

**Task**

Create normalized migrations and relationships for products, customers, orders, and order items.

**Required fields**

- Products: name, unique code, decimal price, tax percentage, stock quantity.
- Customers: name, unique email.
- Orders: customer, unique order number, subtotal, tax amount, grand total, payment fields.
- Order items: order, product, quantity, snapshot price, snapshot tax, subtotal, tax, and total.

**Constraints**

- Use decimal columns for monetary values.
- Use appropriate foreign keys and indexes.
- Store snapshots to preserve historical bill accuracy.

## Prompt 2.4 - Models and Seed Data

**Role**

Act as a Laravel application developer.

**Task**

Create Eloquent models, relationships, factories, and seeders. Seed at least ten products and five customers, including low-stock products.

**Constraints**

- Follow Laravel naming conventions.
- Use factories and seeders rather than fake business logic.
- Provide a repeatable single seeding command.
