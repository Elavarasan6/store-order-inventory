# 04 - API, Queue, UI, Testing, and Submission Prompt Set

## Prompt 4.1 - REST APIs

**Role**

Act as a Laravel REST API developer.

**Task**

Create consistent JSON endpoints for order creation, customer order history, and low-stock products.

**Success criteria**

- Order creation returns HTTP 201.
- Validation and stock failures return HTTP 422.
- Missing customers return HTTP 404.
- Low-stock results use the configured environment threshold.

## Prompt 4.2 - Queued Confirmation

**Role**

Act as a Laravel queue developer.

**Task**

Create `SendOrderConfirmation`, dispatch it after a successful order transaction, configure the database queue, and log the order number, customer email, and grand total.

**Constraints**

- Do not dispatch confirmation after failed orders.
- Use Queue::fake or database queue workers for verification.

## Prompt 4.3 - Modern User Interface

**Role**

Act as a full-stack UI/UX developer.

**Task**

Redesign the application with a modern homepage/dashboard, professional fixed sidebar, responsive navigation, summary cards, recent orders, low-stock alerts, and improved billing controls.

**Constraints**

- Preserve Laravel Blade and Bootstrap 5.
- Keep the interface responsive and usable on mobile.
- Do not disturb the existing order business logic.

## Prompt 4.3.1 - Favicon and Final UI Polish

**Role**

Act as a frontend design developer.

**Task**

Add a branded favicon and improve the product, customer, order, and invoice screens with modern tables, search controls, action icons, status badges, consistent spacing, and polished bill presentation.

**Constraints**

- Preserve Laravel Blade and Bootstrap 5.
- Keep all existing routes and CRUD behavior unchanged.
- Compile and verify every main UI route.

## Prompt 4.3.2 - Invoice and Payment Behavior

**Role**

Act as a billing and print-layout developer.

**Task**

Improve the generated invoice and payment fields. Provide a print-friendly professional invoice with invoice number, date, customer, itemized product lines, subtotal, tax, grand total, amount paid, and change to return.

Make amount paid optional. When entered, require it to be at least the grand total. Display payment shortages in the billing screen and reject underpayment through the server.

## Prompt 4.3.3 - Wireframe Matching

**Role**

Act as a frontend layout developer.

**Task**

Match the provided Store Billing — New Order wireframe: compact customer fields, product table with Product, Qty, Price, and Line Total columns, a low-stock alert panel, a payment summary, amount given by customer, change to return, and a prominent Generate Bill button.

**Constraints**

- Preserve modern application navigation.
- Keep tax and totals calculated by the Laravel backend.

## Prompt 4.3.4 - Customer and Product Search Controls

**Role**

Act as a billing form UX developer.

**Task**

Add an existing-customer dropdown to the billing customer section. Selecting a customer must populate email and name fields, while manually entered customer details must remain available for new customers.

Convert product rows to type-and-select controls. Users should be able to type a product name or choose it from a datalist, while the submitted form continues to send the real product ID and quantity.

**Constraints**

- Preserve server-side product lookup and stock validation.
- Do not trust displayed product names or browser totals.
- Keep old and new customer flows functional.

## Prompt 4.6 - Authentication and Concurrency

**Role**

Act as a Laravel security and concurrency engineer.

**Task**

Add session authentication with Admin and Counter roles. Protect web routes, provide login/logout UI, seed demo accounts, and keep operational actions available to both roles.

Add concurrency coverage proving competing orders against one inventory unit cannot oversell. Continue using database transactions and `lockForUpdate()` for all stock deductions.

## Prompt 4.8 - Owner and Counter Operational Access

**Role**

Act as a Laravel role and portal developer.

**Task**

Allow both Owner/Admin and Counter users to access billing, products, customers, orders, stock ledger, profit dashboards, PDF invoices, CSV exports, and cancellation.

Restrict employee account creation and employee management to Owner/Admin only.

## Prompt 4.10 - Counter Privacy and Login Loading

**Role**

Act as a frontend and role-visibility developer.

**Task**

Remove gross revenue, gross profit, and profit margin cards from the Counter dashboard. Add a sign-in loading state with disabled submit button and spinner. Make success and error alerts automatically dismiss after six seconds.

## Prompt 4.9 - Paid Payment Shortcut

**Role**

Act as a billing UX developer.

**Task**

Add a `Paid` button beside the amount-paid input. Selecting it must fill the exact current grand total, update change to return, and mark the payment input as sufficient.

Keep manual amount entry available for partial or overpaid transactions. Add a clear warning when no product total exists or when the entered amount is below the grand total.

## Prompt 4.5 - Payment, Stock Ledger, PDF, CSV, and Cancellation

**Role**

Act as a senior Laravel operations developer.

**Task**

Add payment status, stock movement history, invoice PDF download, CSV order export, and order cancellation with automatic stock restoration.

**Constraints**

- Use database transactions for cancellation.
- Restore every cancelled order item through locked product records.
- Record sale and cancellation stock movements.
- Prevent repeated cancellation.
- Generate PDFs and CSV exports with clear file names.

## Prompt 4.4 - Testing and Submission

**Role**

Act as a Laravel QA engineer and release manager.

**Task**

Write and run PHPUnit feature/unit tests covering successful orders, calculations, stock deduction, insufficient stock, failed transaction rollback, missing customer data, invalid quantities, history, low-stock APIs, and queue dispatch.

Prepare a complete README, `.env.example`, prompt folder, public GitHub repository, and submission checklist.
