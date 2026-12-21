# 03 - Application Implementation Prompt Set

## Prompt 3.1 - Product Management

**Role**

Act as a senior full-stack Laravel developer.

**Task**

Implement product CRUD, pagination, name/code search, unique code validation, non-negative stock validation, and responsive Blade views.

**Output**

Provide complete controller, form-request, route, and Blade changes.

## Prompt 3.2 - Customer Management

**Role**

Act as a Laravel API and Blade developer.

**Task**

Implement customer CRUD, email uniqueness, customer search, customer details, order history, and email lookup for billing.

**Validation**

Return clear validation messages and HTTP 404 for a missing customer lookup.

## Prompt 3.3 - Order and Billing Engine

**Role**

Act as a Laravel software architect responsible for transactional business logic.

**Task**

Implement dynamic billing, customer find/create behavior, server-side tax calculations, order items, stock deduction, and a printable generated bill.

**Constraints**

- Never trust browser totals or prices.
- Use integer cents or an equally reliable decimal rounding strategy.
- Use database transactions and `lockForUpdate()`.
- Reject zero, negative, duplicate, missing, or insufficient quantities.
