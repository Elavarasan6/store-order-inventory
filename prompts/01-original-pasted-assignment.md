# Mallow Technologies – Laravel Developer Take-Home Assignment

> **Prompt type:** Original pasted assignment brief  
> **Purpose:** Establish the complete project scope, technical requirements, workflow, and submission constraints.  
> **Source:** Mallow Technologies assignment text provided by the candidate.

## Project: Store Order & Inventory Management System
Act as a Senior Laravel Full-Stack Developer and Software Architect.

Build a complete, professional, production-quality Store Order & Inventory Management System based on the requirements below.

This project is a technical assessment for a Laravel Developer position at Mallow Technologies. Follow the assignment requirements carefully. Do not skip any mandatory functionality.

The application must be fully functional, properly structured, easy to understand, and suitable for technical interview evaluation.

---

# 1. Technology Stack
Use the following technologies:

- Backend: PHP and Laravel
- Frontend: Laravel Blade Templates
- Database: MySQL
- UI Framework: Bootstrap 5
- Styling: Custom CSS
- JavaScript: Vanilla JavaScript
- Database Management: Laravel Migrations
- ORM: Eloquent ORM
- Background Processing: Laravel Queue
- Testing: PHPUnit
- Version Control: Git and GitHub
Do not use React, Vue, Angular, or a separate frontend application.

Use Laravel Blade for all frontend screens.

Choose a Laravel version compatible with the installed PHP version and explain the version selected.

# 2. Project Objective
Build a Store Billing and Inventory Management System that allows retail counter staff to:

1. Manage products.
2. Manage customers.
3. Create customer orders.
4. Add multiple products to one order.
5. Calculate subtotal, tax, and grand total automatically.
6. Deduct stock after successful order creation.
7. View customer order history.
8. Monitor low-stock products.
9. Process order confirmation through a queued job.
10. Generate and display a professional bill.
Multiple billing counters must share the same product inventory.

# 3. Database Design
Create a properly normalized database schema using Laravel migrations.

## Products Table
Fields:

- id
- name
- code (unique)
- price
- tax_percentage
- stock_quantity
- timestamps
Validation:

- Product name is required.
- Product code must be unique.
- Price must be greater than or equal to zero.
- Tax percentage must be valid.
- Stock quantity cannot be negative.

## Customers Table
Fields:

- id
- name
- email (unique)
- timestamps
Validation:

- Name is required.
- Email must be valid.
- Email must be unique.

## Orders Table
Fields:

- id
- customer_id (foreign key)
- order_number (unique)
- subtotal
- tax_amount
- grand_total
- amount_paid (optional UI enhancement)
- balance (optional UI enhancement)
- timestamps

## Order Items Table
Fields:

- id
- order_id (foreign key)
- product_id (foreign key)
- quantity
- unit_price
- tax_percentage
- subtotal
- tax_amount
- total
- timestamps
Store product price and tax percentage snapshots in order items so historical bills remain accurate even if product prices change later.

Define appropriate foreign keys, indexes, constraints, and Eloquent relationships.

Use decimal database columns for monetary values, not floating-point columns.

# 4. Product Management
Create a product management interface.

Features:

- Add product.
- Edit product.
- View product list.
- Search products.
- Update stock.
- Display product code.
- Display price.
- Display tax percentage.
- Display available stock.
- Validate duplicate product codes.
- Prevent negative stock.
Create proper controllers, models, validation requests, and Blade views.

# 5. Customer Management
Create a customer management interface.

Features:

- Add customers.
- Edit customer information.
- Search customers.
- Display customer details.
- Validate unique email addresses.
In the billing screen:

- Enter customer email.
- If the customer already exists, automatically populate their name.
- If the customer is new, allow entering their name.
- Create a new customer when placing an order if the email does not exist.
- Prevent duplicate customer emails.

# 6. Billing and Order Creation
This is the most important module.

Create a professional billing screen using Laravel Blade.

The billing page must include:

## Customer Section

- Customer email input.
- Customer name input.
- Automatically retrieve customer information by email.

## Product Section
Allow the user to add multiple product rows dynamically.

Each row must contain:

- Product dropdown.
- Product name.
- Quantity input.
- Unit price.
- Tax percentage.
- Line subtotal.
- Line tax.
- Line total.
- Remove product button.
Allow users to add and remove product rows dynamically using JavaScript.

Product information should be loaded from the database.

Automatically update calculations when the product or quantity changes.

## Payment Section
Display:

- Subtotal.
- Total tax.
- Grand total.
- Amount given by customer.
- Balance to return.
The amount paid and balance are optional UI enhancements based on the provided wireframe.

## Generate Bill
When the user clicks Generate Bill:

1. Validate customer information.
2. Validate product selection.
3. Validate quantity.
4. Validate stock availability.
5. Calculate subtotal.
6. Calculate applicable product taxes.
7. Calculate grand total.
8. Create the order.
9. Create order items.
10. Deduct stock.
11. Dispatch the order confirmation queued job.
12. Display the generated bill.
All important calculations must be performed and verified on the Laravel backend.

Never trust totals or prices submitted by the browser.

# 7. Tax Calculation
Calculate tax separately for each product.

Formula:

Line Subtotal = Quantity × Unit Price

Line Tax = Line Subtotal × Tax Percentage / 100

Line Total = Line Subtotal + Line Tax

Order Subtotal = Sum of all line subtotals

Order Tax = Sum of all line taxes

Grand Total = Order Subtotal + Order Tax

Use appropriate decimal precision and consistent rounding rules.

Example:

Product A:

- Unit Price: ₹50
- Quantity: 2
- Tax: 8%
Subtotal = ₹100
Tax = ₹8
Total = ₹108

Product B:

- Unit Price: ₹10
- Quantity: 5
- Tax: 8%
Subtotal = ₹50
Tax = ₹4
Total = ₹54

Final Order:

Subtotal = ₹150
Tax = ₹12
Grand Total = ₹162

# 8. Inventory and Stock Management
Implement reliable inventory management.

Important requirements:

- Stock must decrease only after a successful order.
- Do not allow orders with insufficient stock.
- Do not allow zero or negative quantities.
- Do not allow negative inventory.
- If an order fails, stock must remain unchanged.
Because multiple billing counters share the same inventory, implement:

- Database transactions.
- Row-level locking using Laravel's lockForUpdate().
- Proper exception handling.
- Atomic order creation and stock deduction.
Lock the relevant product records within the transaction before validating and deducting stock.

If two billing counters attempt to purchase the same stock simultaneously, the system must prevent overselling.

# 9. Customer Order History
Create an endpoint to retrieve customer order history using email.

Example:

GET /api/customers/orders?email=[customer@example.com](mailto:customer@example.com)

Return:

- Customer details.
- Order number.
- Order date.
- Subtotal.
- Tax.
- Grand total.
- Ordered products.
- Product quantities.
- Unit prices.
Return proper JSON responses and HTTP status codes.

Also create a Blade interface to view customer order history.

# 10. Low Stock Alert
Create an API endpoint to retrieve products below a configurable stock threshold.

Example:

GET /api/products/low-stock

Requirements:

- Configure the threshold in a Laravel config file.
- Make the threshold adjustable using the .env file.
- Return products whose stock is below the configured threshold.
- Display low-stock products in the billing dashboard.
- Show product name and remaining quantity.
- Use a clear warning style.
Example:

Bread – 4 units left
Milk – 9 units left
Eggs – 2 units left

# 11. Queued Order Confirmation Job
Create a Laravel queued job:

SendOrderConfirmation

Requirements:

- Dispatch the job after successful order creation.
- Simulate an order confirmation email.
- A real SMTP server is not required.
- Use Laravel logging or a fake mailer.
- Include order number, customer email, and order total in the log.
- Configure a database queue.
- Include instructions for running the queue worker.
Use appropriate queue configuration and error handling.

Do not send a confirmation for a failed order.

# 12. API Development
Create the required API endpoints.

POST /api/orders

Purpose:
Create a new customer order.

Input:

{
"customer": {
"name": "John",
"email": "[john@example.com](mailto:john@example.com)"
},
"items": [
{
"product_id": 1,
"quantity": 2
},
{
"product_id": 2,
"quantity": 5
}
]
}

The API must:

- Validate input.
- Find or create customer.
- Validate products.
- Check stock.
- Calculate subtotal and tax.
- Create order.
- Create order items.
- Deduct stock.
- Dispatch queued job.
- Return created order details.
GET /api/customers/orders?email=[john@example.com](mailto:john@example.com)

Purpose:
Retrieve customer order history.

GET /api/products/low-stock

Purpose:
Retrieve products below configured stock threshold.

Use consistent JSON response structures and suitable status codes.

# 13. Dashboard and User Interface
Create a clean, professional retail billing interface.

Use the supplied assignment PDF wireframe as the main visual reference.

Dashboard should contain:

- Application header: Store Billing.
- New Order section.
- Customer information.
- Dynamic product table.
- Product quantity and pricing.
- Low Stock Alert panel.
- Payment summary.
- Generate Bill button.
Design requirements:

- Clean professional appearance.
- Responsive Bootstrap 5 layout.
- Clear typography.
- Consistent spacing.
- Proper form validation messages.
- Loading states where necessary.
- Success and error notifications.
- Mobile-friendly layout.
Create additional pages for:

- Dashboard.
- Products.
- Add/Edit Product.
- Customers.
- Order History.
- Order Details.
- Generated Bill.
Do not overcomplicate the UI. Prioritize functionality and usability.

# 14. Factories and Seeders
Create Laravel factories and seeders.

Seed sample:

- At least 10 products.
- At least 5 customers.
- Different product prices.
- Different tax percentages.
- Different stock quantities.
Include products with low stock so the alert feature can be demonstrated immediately.

Provide a single command to seed the database.

# 15. Testing
Write meaningful PHPUnit feature and unit tests.

Mandatory test cases:

1. Successfully create an order.
2. Calculate subtotal correctly.
3. Calculate tax correctly.
4. Calculate grand total correctly.
5. Deduct stock after successful order.
6. Reject insufficient stock.
7. Confirm stock remains unchanged after failed order.
8. Validate missing customer information.
9. Validate invalid quantities.
10. Retrieve customer order history.
11. Retrieve low-stock products.
12. Verify order confirmation job dispatch.
Use database refresh mechanisms and test factories.

Use queue fakes where appropriate.

Run the full test suite and fix failures.

# 16. Code Quality and Architecture
Follow Laravel best practices.

Requirements:

- Use resourceful controllers where appropriate.
- Use Form Request validation for complex requests.
- Use Eloquent relationships.
- Use service classes for complex order business logic.
- Keep controllers clean.
- Use database transactions.
- Handle exceptions properly.
- Avoid duplicated code.
- Use meaningful variable and method names.
- Follow PSR-12 coding standards.
- Never hardcode sensitive credentials.
- Use environment variables.
- Add CSRF protection to web forms.
Do not place all business logic inside controllers.

# 17. Recommended Project Structure
Organize the application clearly.

app/
Models/
Product.php
Customer.php
Order.php
OrderItem.php

Http/
Controllers/
ProductController.php
CustomerController.php
OrderController.php
Api/

```
Requests/
```
Services/
OrderService.php

Jobs/
SendOrderConfirmation.php

resources/
views/
layouts/
dashboard/
products/
customers/
orders/
billing/

routes/
web.php
api.php

database/
migrations/
factories/
seeders/

tests/
Feature/
Unit/

prompts/

# 18. README Documentation
Create a complete README.md containing:

- Project title and description.
- Features.
- Technology stack.
- Prerequisites.
- Installation instructions.
- Environment configuration.
- Database setup.
- Migration commands.
- Seeder commands.
- Queue configuration.
- Queue worker command.
- Application startup commands.
- API endpoint documentation.
- Example API requests and responses.
- Testing instructions.
- Assumptions and design decisions.
A developer should be able to clone the repository and run the project by following the README.

# 19. AI Prompt Log – Mandatory
Create a /prompts folder.

Save the exact prompts actually used during development, word for word, in chronological order.

Use numbered files such as:

prompts/
01-project-setup.md
02-database-design.md
03-models-and-relationships.md
04-product-management.md
05-customer-management.md
06-order-management.md
07-stock-management.md
08-api-development.md
09-queue-jobs.md
10-blade-ui.md
11-testing.md
12-bug-fixes.md

Do not fabricate or claim that an unused prompt was used. Keep the actual prompts submitted to AI tools.

# 20. GitHub Submission
Prepare the project for GitHub.

Requirements:

- Create a proper .gitignore.
- Never commit .env.
- Include .env.example.
- Include migrations, seeders, factories, tests, and prompts.
- Write clear commit messages.
- Ensure the application can be installed from a fresh clone.
Do not push to GitHub or change repository visibility without my explicit approval.

Note: The HR email requests public access, while the assignment PDF mentions a private repository shared with the evaluation team. Flag this conflict and ask me to confirm the submission visibility before publishing.

# 21. Development Workflow – Very Important
Work step by step.

Do not generate the entire application in one response.

Follow this sequence:

STEP 1: Check the local environment and installed PHP, Composer, Node.js, NPM, MySQL, and Git versions.

STEP 2: Create the Laravel project and configure the database.

STEP 3: Design database migrations and relationships.

STEP 4: Create models, factories, and seeders.

STEP 5: Implement product management.

STEP 6: Implement customer management.

STEP 7: Implement order creation and calculations.

STEP 8: Implement transaction-based stock deduction and concurrency protection.

STEP 9: Implement the required APIs.

STEP 10: Implement queued jobs.

STEP 11: Build Blade billing and dashboard interfaces.

STEP 12: Write and run PHPUnit tests.

STEP 13: Fix bugs and verify all requirements.

STEP 14: Prepare README and prompt logs.

STEP 15: Prepare the application for GitHub and demo recording.

At each step:

1. Explain what we are implementing.
2. List the files that need to be created or modified.
3. Provide complete working code for each file.
4. Explain important code sections.
5. Provide terminal commands.
6. Explain how to test the functionality.
7. Wait for my confirmation before moving to the next step.
Do not assume a command succeeded. Ask me to share terminal errors when something fails.

Do not overwrite existing files without checking their contents first.

Do not skip tests.

Do not use fake or hardcoded data in actual business operations.

Do not leave TODO comments or incomplete mandatory functionality.

# 22. Final Acceptance Checklist
Before declaring the project complete, verify:

- Laravel application starts successfully.
- MySQL connection works.
- All migrations run successfully.
- Seeders work.
- Product CRUD works.
- Customer CRUD works.
- Existing customer lookup works.
- Multiple products can be added to an order.
- Tax calculations are correct.
- Grand total is correct.
- Stock decreases after successful orders.
- Insufficient stock is rejected.
- Concurrent orders cannot oversell inventory.
- Customer order history API works.
- Low-stock API works.
- Queue job dispatch works.
- All required PHPUnit tests pass.
- Billing interface works.
- Generated bill displays correct information.
- README is complete.
- Actual AI prompts are saved in /prompts.
- GitHub repository is ready.
- Demo walkthrough can be recorded.

## Final Instruction
Start with STEP 1 only.

First inspect my development environment. Do not start generating database migrations or application modules until the Laravel project has been successfully created and the database connection is verified.

Your goal is to help me build a complete, reliable, maintainable Laravel application that I can confidently demonstrate and explain during the Mallow Technologies technical interview.