Project name: Shop Manager

Project owner: Congo Empire

Author: Baron T.

URL: congoempire.org/myShop

Product: Multi-business sales, inventory and financial management application.

1. Project vision
Shop Manager is a simple, professional and accessible web application designed to help small businesses manage their daily operations and understand their financial performance.

The application will allow independent shop owners to:
- Create an account and register their businesses.
- Manage products and inventory.
- Record daily sales.
- Automatically deduct sold quantities from stock.
- Record purchases and business expenses.
- Monitor revenue, costs and profitability.
- Generate and print basic financial statements.

The application will serve multiple independent businesses through one shared platform. Each business will have its own profile, products, sales, inventory and financial records.

Primary objective: Deliver a functional MVP within five working days, prioritizing essential business operations over advanced accounting and unnecessary features.

2. Technical architecture
The project must work with the existing Bluehost hosting plan and MySQL database. No Node.js server, MongoDB, external backend hosting or additional hosting subscription will be required.
Frontend

HTML5 · CSS3 · Bootstrap 5 · Vanilla JavaScript ES6+

Responsive interface, interactive components and charts.

HTTPS · JSON REST API
Backend

PHP 8+ · PDO · Session authentication

Minimal server-side endpoints for database access and security.

Database

MySQL · InnoDB

Relational database with transaction support.

All hosted on the existing Bluehost account.
Technology selection
Component	Technology
Structure	HTML5
Styling	CSS3 + Bootstrap 5
Frontend logic	Vanilla JavaScript
Backend	PHP 8+
Database	MySQL
Database access	PHP PDO
Charts	Chart.js
Notifications	SweetAlert2
Icons	Bootstrap Icons
Authentication	PHP sessions + Google OAuth
PDF reports	Browser print / Save as PDF
No React, Angular, Vue, Node.js or frontend build system is required.

3. Functional requirements

# Module 1 — User authentication and business configuration
Essential
dribbble.com


Objective: Allow a business owner to create an account and configure their shop.

## Features:
1. User registration and login.
2. Google account sign-in.
3. Business creation.
4. Business name and logo upload.
5. Business address and telephone.
6. Currency selection (USD or CDF).
7. Business profile editing.
8. Secure logout.

## Rules:
- A user must have at least one business.
- One user can own multiple businesses, even if the initial interface focuses on one active business.
- Each business has its own unique identifier.
- Users can only access businesses for which they have permission.
- The active business name and logo appear throughout the application.

## Deliverable: 
A user can register, log in, create a shop and access its dashboard.

# Module 2 — Dashboard
Essential
behance.net

Objective: Give the owner a quick overview of business performance.

Display:
- Today's sales.
- Today's expenses.
- Gross profit estimate.
- Current inventory value.
- Number of transactions.
- Products running low on stock.
- Recent sales.
Include:
- Daily and monthly filters.
- Sales performance chart.
- Quick-action buttons for recording sales, adding products and recording expenses.
Deliverable: A working dashboard showing real figures retrieved from MySQL.

# Module 3 — Product and category management
Essential
cybrosys.com


Objective: Create and maintain the shop's product catalog.

Product fields:
Field	Description
Product name	Required
SKU	Optional product reference
Category	Product classification
Purchase price	Unit acquisition cost
Selling price	Unit selling price
Current quantity	Available stock
Minimum quantity	Low-stock threshold
Description	Optional
Features:
- Add products.
- Edit products.
- Deactivate products.
- Search products.
- Filter by category.
- View current stock.
- Identify low-stock products.
Deliverable: The owner can manage a complete product catalog.

# Module 4 — Sales and point of sale
Highest priority
codecanyon.net


Objective: Make recording a sale quick and straightforward, especially on mobile phones.

Features:
1. Search and select products.
2. Add products to a sales cart.
3. Specify quantities.
4. Calculate line totals automatically.
5. Calculate the total sale amount.
6. Select payment method.
7. Confirm and save the sale.
8. Generate a printable receipt.
9. View sales history.
Supported payment methods:
- Cash.
- Mobile Money.
- Bank transfer.
- Other.
Critical business rule:

When a sale is confirmed:
- The sale is saved.
- The inventory is automatically reduced.
- The stock movement is recorded.
- The transaction is committed atomically.
A sale must not be recorded if sufficient stock is unavailable.

Deliverable: A complete sale can be recorded and reflected immediately in inventory and financial reports.
Module 5 — Inventory and stock movements
Essential
dribbble.com


Objective: Maintain an accurate, permanent inventory.

Features:
- View current stock.
- Record new stock purchases.
- Record stock adjustments.
- Record damaged or lost products.
- View stock movement history.
- Display low-stock warnings.
Every movement must have:
- Product.
- Movement type.
- Quantity.
- Date.
- Reason or reference.
- Related transaction, when applicable.
Movement types:
Movement	Effect
Initial stock	Increase
Purchase	Increase
Sale	Decrease
Damage/loss	Decrease
Adjustment	Increase or decrease
Deliverable: The application always maintains an inventory balance based on recorded stock movements.
Module 6 — Purchases and business expenses
Essential
azets.com


Objective: Record money spent by the business.

A. Purchases
- Purchase date.
- Supplier name.
- Products purchased.
- Quantities.
- Unit purchase costs.
- Total purchase amount.
- Payment status.
Recording a purchase must increase stock automatically.

B. Expenses

Provide predefined categories:
- Rent.
- Electricity.
- Water.
- Salaries.
- Transportation.
- Internet and telephone.
- Maintenance.
- Other expenses.
Each expense includes:
- Description.
- Category.
- Amount.
- Date.
- Payment method.
Deliverable: The owner can monitor purchases and business operating expenses.

Module 7 — Financial reports
Essential
balaka.id


Objective: Help owners understand their financial performance.

The MVP should provide four main reports.

A. Income Statement (Compte de résultats / Profit and Loss Statement)
Item	Calculation
Revenue	Total sales
Cost of goods sold	Cost of products sold
Gross profit	Revenue − Cost of goods sold
Operating expenses	Rent, salaries, electricity, etc.
Net operating profit	Gross profit − Operating expenses
For the MVP, we can keep taxes, interest and depreciation outside the initial calculation, clearly indicating that this is a simplified management income statement.

B. Sales report
- Sales by day.
- Sales by month.
- Total sales.
- Sales by payment method.
- Number of transactions.
C. Inventory report
- Product quantities.
- Purchase costs.
- Current stock value.
- Low-stock products.
D. Expenses report
- Expenses by category.
- Expenses by date.
- Total expenses.
Reports must support date filtering and printing.

Deliverable: The business owner can generate and print financial statements.
Module 8 — Finalization, security and deployment
Essential
Tasks:
- Test authentication and authorization.
- Test separation between businesses.
- Validate sales and inventory calculations.
- Test database transactions.
- Validate form inputs on the server.
- Test responsive layouts.
- Configure HTTPS.
- Configure database backups.
- Test Google authentication.
- Deploy on app.congoempire.org.
Deliverable: A working and tested application ready for initial users.
4. Five-day implementation schedule
5 days total
 Not five days per module.

The eight functional modules above will be grouped into five development days. This is an aggressive MVP schedule, so we must avoid expanding requirements during implementation.
DAY 1 — Foundation
Deliverable 1

Tasks:
- Create project folder structure.
- Configure Bluehost and MySQL.
- Create database tables.
- Implement registration and login.
- Implement Google OAuth if credentials and configuration are available.
- Create shop configuration.
- Build responsive navigation and dashboard layout.
End-of-day result: Users can authenticate and access their shop.

DAY 2 — Products and Inventory
Deliverable 2

Tasks:
- Create product categories.
- Implement product registration and editing.
- Implement stock initialization.
- Implement stock movements.
- Implement stock adjustments.
- Display current inventory.
- Implement low-stock alerts.
End-of-day result: Shop owners can manage products and stock.

DAY 3 — Sales and Purchases
Deliverable 3

Tasks:
- Build mobile-friendly point of sale.
- Implement product selection and cart.
- Calculate totals.
- Save sales.
- Automatically deduct inventory.
- Generate printable receipts.
- Record purchases and increase inventory.
- Display sales history.
End-of-day result: The application can process real shop transactions.

DAY 4 — Expenses and Financial Reports
Deliverable 4

Tasks:
- Implement expense registration.
- Create expense categories.
- Calculate daily and monthly revenue.
- Calculate cost of goods sold.
- Calculate gross profit.
- Calculate net profit.
- Build income statement.
- Build sales and inventory reports.
- Add date filters and printing.
End-of-day result: Shop owners can understand their financial performance.

DAY 5 — Testing and Deployment
Final deliverable

Tasks:
- Test all modules.
- Test multiple business accounts and data isolation.
- Test stock calculations.
- Test financial calculations.
- Test invalid transactions.
- Fix critical bugs.
- Optimize mobile layouts.
- Configure production environment.
- Deploy to app.congoempire.org.
End-of-day result: A functional MVP ready for initial business users.


Important: Five days is achievable as a tightly scoped prototype/MVP with existing hosting, prepared code and focused development. It is not a realistic guarantee for a fully audited production accounting SaaS. Security testing, backups and broader operational hardening should continue after the initial launch.
5. Database architecture
I recommend starting with the following MySQL tables.
Table	Purpose
users	User accounts
shops	Business profiles
shop_users	User access to businesses
categories	Product categories
products	Product catalog
sales	Sales transactions
sale_items	Individual products sold
purchases	Purchase transactions
purchase_items	Products purchased
inventory_movements	Permanent stock history
expenses	Business expenses
Additional fields should include creation dates, transaction status and relevant ownership references.

Important database rules:
1. Every business transaction must contain a shop_id.
2. All financial tables must use appropriate decimal fields for monetary amounts.
3. MySQL tables must use InnoDB.
4. Sales, sale items, stock movements and stock balance updates must be handled in one database transaction.
5. Never delete completed financial transactions without a proper reversal process.
6. Inventory quantities must be traceable through stock movements.
For inventory costing, I recommend the moving weighted-average cost method. It is relatively straightforward to implement and provides a consistent cost of goods sold calculation.
6. Features deliberately excluded from the first version
To protect the five-day deadline, I would postpone:
- Full double-entry accounting.
- Balance sheet and general ledger.
- Payroll management.
- Customer relationship management.
- Barcode scanning.
- Multiple warehouses.
- Credit sales and customer debt management.
- Supplier debt and advanced payment reconciliation.
- Automatic tax declarations.
- Multi-currency conversion.
- Native Android and iOS applications.
- Offline transaction synchronization.
These can become future development modules.
7. Design requirements
The application should look modern, friendly and professional, without becoming visually complicated.


Mobile interface
Bottom navigation, large buttons, simple forms and easy product selection.


Desktop interface
Sidebar navigation, dashboard cards, tables and detailed reports.

Recommended design principles:
- Primary color: dark navy blue.
- Secondary color: green.
- Background: light grey or white.
- Rounded cards and buttons.
- Subtle animations and transitions.
- Clear typography.
- Consistent icons.
- Responsive tables and forms.
- Shop logo and name visible in the navigation.
The application must remain fast on ordinary smartphones and slower internet connections.
8. Definition of completion
The MVP will be considered complete when the following workflow works from beginning to end:
1. Register a shop owner
   
   The user creates an account and configures a business.
2. Register products
   
   The owner adds products, prices and opening stock.
3. Record a purchase
   
   The owner buys additional products and inventory increases.
4. Record a sale
   
   The owner sells products and inventory decreases automatically.
5. Record expenses
   
   The owner records rent, electricity and other operating costs.
6. View financial performance
   
   The dashboard calculates revenue, cost of goods sold and profit.
7. Print financial statements
   
   The owner generates an income statement and other reports.

9. Final project rules
I recommend adopting these development rules:
- Build one module at a time.
- Complete and test each module before moving forward.
- Use Vanilla JavaScript and PHP only; avoid unnecessary frameworks.
- Keep PHP endpoints small and reusable.
- Use prepared SQL statements.
- Never expose database credentials in JavaScript.
- Keep all financial calculations on the server.
- Use a consistent API response format.
- Do not introduce new features during the five-day sprint unless they are essential.
- Prioritize working functionality over visual perfection.
My final recommendation
Build Shop Manager MVP 1.0 with the following scope:
5 days
Initial development target
8
Functional modules

11
Core database tables

2
Primary platforms: mobile and desktop

1
Shared multi-business application