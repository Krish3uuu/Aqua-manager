Below is a complete **master development prompt for your Google Antigravity Code Agent**, specifically designed for your customer's packaged drinking water manufacturing business.

I have structured it phase by phase so that the agent builds a stable foundation first, rather than generating the entire application at once and creating dependency, inventory or accounting issues.

The architecture prioritizes low-cost hosting, easy maintenance, accurate accounting and a simple user interface.

# **Master prompt — Packaged Drinking Water Management System**

Copy the entire prompt below into your Antigravity Code Agent.

# MASTER DEVELOPMENT PROMPT

## Packaged Drinking Water Manufacturing & Business Management System

### 1. Agent role and project objective

Act as a senior full-stack Laravel developer, software architect, UI/UX designer, database architect, security engineer and accounting software developer.

Build a complete, production-ready, responsive business management web application for a packaged drinking water manufacturing company, similar to a small-scale Bisleri manufacturing and distribution business.

The application must manage the entire business lifecycle, including raw material purchasing, suppliers, manufacturing, inventory, customers, sales, billing, payments, outstanding dues, expenses, profit and loss, GST reporting and Chartered Accountant access.

The application must be:

- Simple and user-friendly.
- Suitable for non-technical business owners.
- Mobile, tablet and desktop responsive.
- Fast and lightweight.
- Secure and scalable.
- Affordable to host.
- Easy to maintain.
- Suitable for Indian GST and accounting requirements.
- Deployable on standard PHP shared hosting with cPanel.
- Modular and extensible for future requirements.

Use "Aqua Manager" as a temporary application name. Make the application name, logo, favicon and branding configurable from settings.

---

# PHASE 00 — DEVELOPMENT RULES

Before writing any application code:

1. Inspect the existing project directory.
2. Identify existing dependencies and configurations.
3. Do not overwrite existing working functionality unnecessarily.
4. Create a complete implementation plan.
5. Create a database entity relationship diagram.
6. Create a module dependency diagram.
7. Create a project task checklist.
8. Identify accounting and inventory integrity requirements.
9. Identify security risks.
10. Document assumptions and unresolved business requirements.

Create the following documentation files:

- `README.md`
- `AGENTS.md`
- `docs/PROJECT_REQUIREMENTS.md`
- `docs/IMPLEMENTATION_PLAN.md`
- `docs/DATABASE_SCHEMA.md`
- `docs/ACCOUNTING_RULES.md`
- `docs/DEVELOPMENT_PROGRESS.md`
- `docs/DEPLOYMENT_GUIDE.md`
- `docs/TESTING_CHECKLIST.md`
- `docs/USER_GUIDE.md`

Maintain these documents throughout development.

Complete the project phase by phase.

At the end of every phase:

- Run database migrations where applicable.
- Run automated tests.
- Check for errors and warnings.
- Verify frontend functionality.
- Verify mobile responsiveness.
- Verify security and permissions.
- Update the development progress document.
- Report completed and pending tasks.

Do not proceed to the next phase if critical tests are failing.

Ask for clarification only when a business decision cannot safely be assumed.

Do not implement fake functionality, placeholder APIs, non-functional buttons or hardcoded dashboard statistics.

---

# PHASE 01 — TECHNOLOGY STACK & PROJECT SETUP

Use the following technology stack:

### Backend

- PHP 8.3 or newer, depending on hosting compatibility.
- A supported stable Laravel version compatible with the target hosting.
- Laravel Eloquent ORM.
- Laravel Form Requests.
- Laravel Policies and Gates.
- Laravel Events and Listeners where appropriate.
- Laravel Scheduler.

### Frontend

- Laravel Blade.
- Livewire.
- Alpine.js.
- Tailwind CSS.
- Chart.js.
- Lucide icons.

### Database

- MySQL 8 or a compatible MariaDB version.
- InnoDB storage engine.
- Proper foreign keys.
- Database transactions.
- Appropriate indexes.
- UTF-8 character support.

### Additional packages

Use maintained, compatible packages for:

- Role and permission management.
- PDF invoice generation.
- Excel and CSV exports.
- Audit logging.
- Barcode generation and scanning.
- QR code generation where required.

Prefer Laravel-native functionality over unnecessary third-party packages.

Do not introduce:

- Microservices.
- Separate Node.js production servers.
- Redis as a mandatory dependency.
- Docker as a mandatory production dependency.
- Paid APIs for essential functionality.
- Mandatory cloud services.
- Separate React or Vue applications.

Node.js may be used during frontend asset compilation, but must not be required on the production server.

### Application architecture

Use a modular Laravel monolith with:

- Controllers.
- Models.
- Services.
- Form Requests.
- Policies.
- Enums.
- Events.
- Listeners.
- Jobs.
- Actions.
- Livewire components.
- Reusable Blade components.

Separate business logic from presentation logic.

Keep accounting, inventory, production and payment posting logic in dedicated services.

---

# PHASE 02 — DATABASE ARCHITECTURE

Design a normalized relational database.

The application should initially support a single manufacturing business with multiple users and optional warehouses.

Keep the architecture extensible for multiple organizations in the future without introducing unnecessary multi-tenant complexity.

Create the required tables for the following domains.

### Organization and users

- organizations
- organization_settings
- users
- organization_users
- roles
- permissions
- invitations
- financial_years
- audit_logs

### Customers and suppliers

- customers
- suppliers
- customer_addresses
- supplier_addresses
- customer_product_prices

### Products and inventory

- categories
- units
- unit_conversions
- products
- tax_rates
- warehouses
- inventory_movements
- inventory_balances
- inventory_batches
- stock_adjustments
- stock_adjustment_items

### Purchases

- purchases
- purchase_items
- purchase_returns
- purchase_return_items

### Production

- bills_of_materials
- bill_of_material_items
- production_batches
- production_consumptions
- production_outputs
- production_wastages
- quality_checks

### Sales

- sales_invoices
- sales_invoice_items
- sales_returns
- sales_return_items
- delivery_challans
- delivery_challan_items

### Payments

- payment_accounts
- payments
- payment_allocations
- payment_refunds

### Expenses

- expense_categories
- expenses
- expense_items

### Returnable jars

- jar_movements
- jar_deposits
- jar_deposit_transactions

### Accounting

- chart_of_accounts
- journal_entries
- journal_entry_lines
- accounting_periods
- bank_reconciliations

### System

- document_sequences
- attachments
- notifications
- backup_logs
- application_settings

Adjust the schema where necessary to avoid redundant tables or duplicated data.

### Database requirements

- Use decimal data types for monetary values and quantities.
- Never use floating-point values for financial calculations.
- Store sufficient precision for unit costs and fractional quantities.
- Use explicit currency and rounding rules.
- Add organization ownership to business records.
- Enforce organization isolation in every relevant query.
- Use database transactions for financial and inventory operations.
- Use row-level locking where concurrent stock or payment updates can occur.
- Prevent duplicate financial posting.
- Add unique constraints for document numbering.
- Do not allow destructive deletion of posted financial transactions.
- Maintain audit trails.
- Store timestamps and user references.
- Support opening balances and opening inventory.
- Support financial-year-based document numbering.

Create an ER diagram using Mermaid and save it in the database documentation.

---

# PHASE 03 — AUTHENTICATION & USER PERMISSIONS

Implement secure authentication.

### Authentication features

- Login.
- Logout.
- Forgot password.
- Reset password.
- Change password.
- Profile management.
- Session management.
- Login rate limiting.
- Optional two-factor authentication.
- Secure invitation links.

Disable public registration by default.

### User roles

#### Business Owner / Admin

Full access to:

- Dashboard.
- Customers.
- Suppliers.
- Purchases.
- Sales.
- Billing.
- Production.
- Inventory.
- Payments.
- Expenses.
- Accounting.
- Profit and loss.
- GST reports.
- CA management.
- User management.
- Settings.
- Backup and restore.

#### Staff

Configurable permissions for:

- Creating invoices.
- Adding customers.
- Recording purchases.
- Recording production.
- Managing inventory.
- Recording payments.
- Viewing operational reports.

Financial reports and sensitive profit information must be restricted unless explicitly permitted.

#### Chartered Accountant

Provide a dedicated CA role with access to:

- Sales registers.
- Purchase registers.
- Expenses.
- Customer ledgers.
- Supplier ledgers.
- Journal entries.
- Trial balance.
- Balance sheet.
- Profit and loss.
- GST reports.
- Input tax credit records.
- Cash book.
- Bank book.
- Stock valuation.
- Financial exports.

CA access must be read-only by default.

Allow the owner to grant additional accounting adjustment permissions if necessary.

### CA invitation workflow

1. Owner opens Users and Accountant settings.
2. Owner clicks Invite Accountant.
3. Owner enters name and email address.
4. System generates a secure, expiring invitation.
5. Accountant accepts the invitation.
6. Accountant creates an account or uses an existing account.
7. Accountant receives access only to the authorized organization.
8. Owner can modify permissions or revoke access at any time.

Enforce all permissions on the server side, not only by hiding frontend elements.

---

# PHASE 04 — GLOBAL UI/UX DESIGN SYSTEM

Create a modern, professional and minimal business dashboard.

The interface should be suitable for users who have limited technical knowledge.

### Design direction

- Clean white and light-gray backgrounds.
- Primary color: professional blue or teal.
- Green for positive values and successful actions.
- Red for overdue payments, errors and losses.
- Amber for warnings and low-stock alerts.
- Consistent spacing.
- Subtle borders and shadows.
- Readable typography.
- Clear labels.
- Minimal decorative elements.
- Avoid unnecessary gradients and animations.

### Desktop layout

Create:

- Collapsible left sidebar.
- Top navigation bar.
- Breadcrumb navigation.
- Global search.
- Notification dropdown.
- User profile dropdown.
- Financial year selector.
- Main content area.

### Mobile layout

Create:

- Compact mobile header.
- Sidebar drawer.
- Mobile-friendly bottom navigation.
- Responsive cards.
- Touch-friendly buttons.
- Responsive forms.
- Mobile-friendly tables or card-based records.

Suggested mobile bottom navigation:

- Home.
- Sales.
- Add action.
- Inventory.
- More.

The central Add action should open a quick-action menu containing:

- New invoice.
- Record payment.
- Add purchase.
- Add production.
- Add expense.

### Desktop sidebar navigation

1. Dashboard
2. Sales
   - Customers
   - Sales Invoices
   - Sales Returns
   - Delivery Challans
3. Purchases
   - Suppliers
   - Purchase Bills
   - Purchase Returns
4. Production
   - Production Entry
   - Product Recipes
   - Production History
   - Wastage
5. Inventory
   - Products
   - Raw Materials
   - Finished Products
   - Stock Movements
   - Stock Adjustments
   - Warehouses
6. Payments
   - Customer Receipts
   - Supplier Payments
   - Outstanding Receivables
   - Outstanding Payables
   - Advances
7. Jar Management
8. Expenses
9. Accounts & Reports
   - Profit & Loss
   - Balance Sheet
   - Trial Balance
   - GST Reports
   - Ledgers
   - Cash & Bank
   - Data Exports
10. Users & Accountant
11. Settings

### Reusable UI components

Create reusable components for:

- Buttons.
- Inputs.
- Select dropdowns.
- Searchable dropdowns.
- Date pickers.
- Date-range filters.
- Data tables.
- Pagination.
- Status badges.
- Confirmation dialogs.
- Modals.
- Toast notifications.
- Empty states.
- Loading skeletons.
- Dashboard statistic cards.
- Charts.
- File uploads.
- Export dropdowns.
- Invoice item rows.

All list pages must support relevant search, sorting, filtering and pagination.

Use server-side pagination for large datasets.

---

# PHASE 05 — BUSINESS SETTINGS & INITIAL ONBOARDING

Create an initial setup wizard.

### Step 1: Business information

- Business name.
- Logo.
- Owner name.
- Phone number.
- Email.
- Registered address.
- State.
- PIN code.
- GSTIN.
- PAN.
- FSSAI license details.
- Other applicable registration and license details.

### Step 2: Financial settings

- Currency: INR.
- Indian currency formatting.
- Timezone: Asia/Kolkata.
- Financial year.
- Accounting start date.
- GST registration status.
- GST calculation preferences.
- Invoice numbering format.
- Payment terms.

Default Indian financial year: April 1 to March 31.

### Step 3: Warehouse setup

- Factory warehouse.
- Raw material warehouse.
- Finished product warehouse.

Allow the owner to use a single warehouse if preferred.

### Step 4: Payment accounts

- Cash.
- Bank accounts.
- UPI clearing account.
- Other payment accounts.

### Step 5: Opening balances

Allow entry or import of:

- Opening raw material stock.
- Opening finished product stock.
- Customer outstanding balances.
- Supplier outstanding balances.
- Customer advances.
- Supplier advances.
- Cash balance.
- Bank balance.
- Jar balances.
- Refundable deposits.
- Other opening ledger balances.

Validate opening accounting balances before posting them.

### Step 6: Invoice customization

Allow configuration of:

- Business logo.
- Invoice header.
- Invoice footer.
- Terms and conditions.
- Bank details.
- UPI payment QR code.
- Signature.
- Invoice prefix.
- Paper size.

---

# PHASE 06 — PRODUCT & RAW MATERIAL MANAGEMENT

Create a centralized product and material catalog.

### Product types

- Raw material.
- Finished product.
- Packaging material.
- Returnable container.
- Consumable.
- Trading product.

### Product fields

- Product name.
- SKU.
- Barcode.
- Category.
- Product type.
- Description.
- Unit of measurement.
- Purchase price.
- Selling price.
- Wholesale price.
- HSN code.
- GST rate.
- Opening stock.
- Minimum stock level.
- Reorder level.
- Batch tracking enabled.
- Expiry tracking enabled.
- Product image.
- Active or inactive status.

### Example raw materials

- Empty 250 ml bottles.
- Empty 500 ml bottles.
- Empty 1 litre bottles.
- Empty 2 litre bottles.
- PET preforms.
- Bottle caps.
- Empty 20 litre jars.
- Labels.
- Shrink films.
- Packaging boxes.
- Water treatment consumables.

### Example finished products

- 250 ml packaged water.
- 500 ml packaged water.
- 1 litre packaged water.
- 2 litre packaged water.
- 20 litre water jar.
- Packaged water cartons.

### Unit conversion

Support:

- Pieces.
- Boxes.
- Cartons.
- Litres.
- Kilograms.
- Grams.
- Rolls.
- Packs.

Example:

- 1 carton = 12 bottles.
- 10 cartons = 120 bottles.

Unit conversions must be product-specific.

Maintain stock in a defined base unit and convert quantities during purchase and sales.

### Barcode functionality

- Generate internal product barcodes.
- Support existing product barcodes.
- Print barcode labels.
- Support USB barcode scanners.
- Support mobile camera barcode scanning where browser permissions allow.
- Search products by barcode.
- Add scanned products directly to invoices.

Barcode functionality must not be mandatory for normal billing.

---

# PHASE 07 — SUPPLIER & RAW MATERIAL PURCHASE MANAGEMENT

Create a complete supplier management module.

### Supplier profile

- Supplier name.
- Company name.
- Contact person.
- Phone.
- Email.
- Address.
- GSTIN.
- PAN.
- Payment terms.
- Credit limit.
- Opening balance.
- Notes.
- Status.

### Supplier detail page

Use tabs:

- Overview.
- Purchase Bills.
- Payments.
- Advances.
- Outstanding.
- Returns.
- Ledger.
- Documents.

### Purchase bill creation

Include:

- Supplier selection.
- Supplier invoice number.
- Purchase date.
- Due date.
- Warehouse.
- Product selection.
- Quantity.
- Unit.
- Unit price.
- Discount.
- GST.
- Transportation charges.
- Additional charges.
- Total amount.
- Payment method.
- Amount paid.
- Advance adjustment.
- Outstanding amount.
- Invoice attachment.
- Notes.

Support draft and posted purchase bills.

Only posted purchases should affect inventory and accounting.

### Purchase workflow

1. Select supplier.
2. Add purchased materials.
3. Calculate tax and total.
4. Record full payment, partial payment or credit purchase.
5. Save and post purchase bill.
6. Increase raw material stock.
7. Update supplier ledger.
8. Record supplier payable.
9. Create accounting journal entries.

### Purchase returns

Support:

- Full and partial purchase returns.
- Damaged material returns.
- Stock deduction.
- Supplier credit adjustment.
- Refund tracking.
- Appropriate tax and accounting reversal.

Prevent returning more than the eligible purchased quantity.

---

# PHASE 08 — INVENTORY & STOCK MANAGEMENT

Implement a centralized inventory movement service.

Never update stock independently from multiple controllers.

Every stock change must create a traceable inventory movement.

### Inventory movement types

- Opening stock.
- Purchase receipt.
- Purchase return.
- Production consumption.
- Production output.
- Sales dispatch.
- Sales return.
- Warehouse transfer.
- Stock adjustment.
- Damaged stock.
- Expired stock.
- Wastage.
- Jar return.

### Inventory requirements

- Real-time stock balance.
- Raw material stock.
- Finished product stock.
- Warehouse-wise stock.
- Batch-wise stock.
- Available stock.
- Reserved stock, if enabled.
- Damaged stock.
- Expired stock.
- Low-stock notifications.
- Stock movement history.
- Inventory valuation.
- Stock adjustment approval.
- Stock transfer between warehouses.

Use weighted-average inventory costing initially, subject to CA approval.

Ensure the valuation method is consistently applied to purchases, production, sales, returns and adjustments.

Prevent negative inventory by default.

Use database transactions and locking to prevent concurrent transactions from overselling stock.

### Stock reports

- Current stock.
- Stock movement report.
- Low-stock report.
- Out-of-stock report.
- Batch stock.
- Expiry report.
- Damaged stock.
- Inventory valuation.
- Opening and closing stock.
- Warehouse-wise inventory.

---

# PHASE 09 — MANUFACTURING & PRODUCTION MANAGEMENT

Implement a lightweight production management system.

Avoid complex industrial ERP features such as machine scheduling and advanced manufacturing resource planning.

### Bill of Materials (BOM)

Allow the owner to define the materials required to manufacture each finished product.

Example:

Product: 1 litre packaged drinking water.

Materials required per unit:

- Empty 1 litre bottle: 1 piece.
- Bottle cap: 1 piece.
- Label: 1 piece.
- Treated water: 1 litre, if tracked.
- Packaging material: configured quantity.

Support configurable recipes, unit conversions and recipe versions.

### Production entry form

Include:

- Production date.
- Finished product.
- Recipe.
- Batch number.
- Planned quantity.
- Actual produced quantity.
- Rejected quantity.
- Raw material consumption.
- Material wastage.
- Manufacturing date.
- Expiry or best-before date.
- Direct labour cost.
- Electricity cost allocation.
- Other direct production costs.
- Warehouse.
- Notes.

Allow the system to calculate expected material consumption automatically.

Allow authorized users to enter actual consumption.

### Production example

Available stock:

- Empty bottles: 5,000.
- Caps: 5,000.
- Labels: 5,000.

Production:

- Materials consumed: 1,000 sets.
- Good finished bottles: 980.
- Rejected bottles: 20.

After production:

- Empty bottles: 4,000.
- Caps: 4,000.
- Labels: 4,000.
- Finished bottles increased by 980.
- Rejected quantity recorded separately.

Do not deduct wastage twice when it is already included in actual material consumption.

### Production costing

Calculate:

- Material consumption cost.
- Direct labour cost.
- Allocated manufacturing overhead.
- Normal production wastage.
- Abnormal wastage where applicable.
- Total production cost.
- Cost per finished unit.

Avoid counting manufacturing expenses twice when they have already been allocated to production.

### Production posting workflow

1. Validate available raw materials.
2. Calculate actual consumption.
3. Deduct raw material inventory.
4. Record production wastage.
5. Create finished product stock.
6. Assign batch and expiry information.
7. Calculate inventory valuation.
8. Create corresponding accounting entries.
9. Commit all operations in one database transaction.

### Quality control

Provide a simple optional quality record module containing:

- Batch number.
- Test date.
- Test type.
- Result.
- Passed or failed status.
- Test report attachment.
- Verified by.
- Notes.

Allow failed batches to be blocked from sales.

Do not claim that this feature alone establishes regulatory compliance.

---

# PHASE 10 — CUSTOMER MANAGEMENT

Create a customer management module.

### Customer types

- Distributor.
- Wholesaler.
- Retailer.
- Hotel.
- Restaurant.
- Corporate customer.
- Individual customer.
- Other.

### Customer fields

- Customer name.
- Company name.
- Contact person.
- Mobile number.
- Email.
- Billing address.
- Shipping address.
- GSTIN.
- State.
- Payment terms.
- Credit limit.
- Opening outstanding.
- Opening advance.
- Customer-specific pricing.
- Notes.
- Status.

### Customer detail page

Display:

- Total billed amount.
- Total received amount.
- Outstanding amount.
- Available advance balance.
- Last purchase date.
- Pending jars, if applicable.

Provide tabs:

- Overview.
- Invoices.
- Payments.
- Advances.
- Outstanding.
- Sales Returns.
- Jar Records.
- Ledger.
- Documents.

Allow users to download or print customer account statements.

Support customer import and export through Excel or CSV with validation and import previews.

---

# PHASE 11 — SALES & GST BILLING

Create a fast, simple billing interface.

The owner or staff should be able to generate an invoice with minimum clicks.

### Invoice creation interface

Include:

- Customer selection.
- Quick customer creation.
- Invoice date.
- Due date.
- Place of supply.
- Warehouse.
- Product search.
- Barcode scanning.
- Quantity.
- Unit.
- Available stock.
- Selling price.
- Discount.
- GST rate.
- Taxable amount.
- Line total.
- Additional charges.
- Round-off.
- Grand total.
- Amount received.
- Advance adjustment.
- Outstanding amount.
- Payment method.
- Notes.

### GST requirements

Support:

- GST-inclusive pricing.
- GST-exclusive pricing.
- CGST.
- SGST.
- IGST.
- Applicable UTGST.
- HSN codes.
- Taxable supplies.
- Exempt and nil-rated supplies.
- B2B invoices.
- B2C invoices.
- Credit notes.
- Debit notes.
- Place-of-supply rules.
- Configurable tax rates.

Do not hardcode a single GST rate for all packaged water products.

GST rates, classifications and applicable invoicing requirements must be configurable and verified with the business's CA.

### Invoice statuses

Document status:

- Draft.
- Posted.
- Cancelled.

Payment status:

- Unpaid.
- Partially paid.
- Paid.
- Overdue.

Derive payment status from allocations and outstanding balances.

### Invoice functionality

- Preview invoice.
- Download PDF.
- Print A4 invoice.
- Print thermal invoice.
- Share invoice.
- WhatsApp sharing using supported browser or application sharing mechanisms.
- Duplicate invoice into a new draft.
- Generate delivery challan.
- Record payment.
- Create credit note.
- View invoice history.

Do not require paid WhatsApp API integration for the initial version.

### Sales posting workflow

1. Validate customer and invoice details.
2. Validate stock availability.
3. Validate credit limit.
4. Calculate invoice totals on the server.
5. Allocate unique invoice number.
6. Deduct finished product stock.
7. Record cost of goods sold.
8. Update customer receivable.
9. Create sales and GST journal entries.
10. Record payment or advance allocation if provided.
11. Commit all operations atomically.

Ensure delivery challans and invoices do not deduct the same stock twice.

---

# PHASE 12 — PAYMENTS, ADVANCES & OUTSTANDING DUES

Create a centralized payment management module.

### Payment types

- Customer receipt.
- Customer advance.
- Supplier payment.
- Supplier advance.
- Customer refund.
- Supplier refund.
- Deposit receipt.
- Deposit refund.

### Payment methods

- Cash.
- UPI.
- Bank transfer.
- Cheque.
- Other.

### Payment fields

- Transaction date.
- Customer or supplier.
- Amount.
- Payment account.
- Payment method.
- Reference number.
- Related invoices.
- Notes.
- Attachment.
- Recorded by.

### Payment allocation

Support:

- Full invoice payment.
- Partial invoice payment.
- One payment against multiple invoices.
- Multiple payments against one invoice.
- Unallocated advances.
- Advance adjustment.
- Manual allocation.
- Oldest-invoice-first allocation.
- Refunds.
- Reversal of incorrect payments.

Prevent over-allocation.

### Customer advance example

Customer pays ₹10,000 in advance.

Invoice amount: ₹15,000.

Advance applied: ₹10,000.

Outstanding invoice amount: ₹5,000.

Available advance balance: ₹0.

### Supplier advance example

Business pays supplier ₹20,000 in advance.

Purchase bill amount: ₹50,000.

Advance applied: ₹20,000.

Remaining payable: ₹30,000.

### Outstanding dashboard

Display:

- Total customer receivables.
- Total supplier payables.
- Total customer advances.
- Total supplier advances.
- Overdue customer payments.
- Overdue supplier payments.
- Upcoming payments.
- Net outstanding position.

### Ageing report

Provide ageing buckets:

- Not yet due.
- 1–30 days overdue.
- 31–60 days overdue.
- 61–90 days overdue.
- More than 90 days overdue.

Allow customer-wise and supplier-wise filtering.

Generate printable payment receipts.

---

# PHASE 13 — RETURNABLE WATER JAR MANAGEMENT

Create a dedicated module for reusable 20 litre jars and other returnable containers.

Make this module optional through settings.

### Jar movements

- Filled jar delivered.
- Empty jar returned.
- Jar transferred.
- Jar damaged.
- Jar lost.
- Jar replaced.
- Jar retired.

### Customer jar ledger

Display:

- Opening jar balance.
- Total jars delivered.
- Total empty jars returned.
- Lost jars.
- Damaged jars.
- Pending jars.
- Refundable deposit balance.

### Example

Customer receives 100 jars.

Customer returns 75 empty jars.

Pending jars: 25.

Track the physical container separately from the water sold inside it.

A refill sale must not permanently consume a reusable jar as if it were disposable packaging.

### Deposit management

Support:

- Security deposit collection.
- Partial deposit.
- Deposit adjustment.
- Deposit refund.
- Lost jar charges.
- Damaged jar charges.

Refundable customer deposits must be treated as liabilities, not sales revenue.

Any forfeiture or adjustment must follow approved accounting and tax rules.

---

# PHASE 14 — EXPENSE MANAGEMENT

Create a simple daily expense entry system.

### Expense categories

- Electricity.
- Water treatment.
- Employee salary.
- Labour charges.
- Transportation.
- Fuel.
- Factory rent.
- Warehouse rent.
- Machinery maintenance.
- Office expenses.
- Internet.
- Telephone.
- Bank charges.
- Professional fees.
- Marketing.
- Miscellaneous expenses.

### Expense fields

- Expense date.
- Category.
- Description.
- Vendor.
- Amount.
- GST amount.
- ITC eligibility.
- Payment method.
- Payment account.
- Paid or unpaid status.
- Bill attachment.
- Notes.

Allow classification into:

- Direct manufacturing expense.
- Indirect operating expense.
- Capital expenditure.
- Other expense.

Do not automatically classify machinery purchases as ordinary operating expenses.

Support unpaid expenses and subsequent payment.

All posted expenses must generate accounting entries.

---

# PHASE 15 — DOUBLE-ENTRY ACCOUNTING ENGINE

This is a critical phase.

Implement a reliable double-entry accounting engine internally while keeping the owner-facing interface simple.

The owner must not need to understand debit and credit to perform daily operations.

### Chart of accounts

Create configurable default accounts.

#### Assets

- Cash.
- Bank.
- Accounts receivable.
- Supplier advances.
- Raw material inventory.
- Finished goods inventory.
- Work in progress, if enabled.
- Input GST.
- Machinery and equipment.
- Other assets.

#### Liabilities

- Accounts payable.
- Customer advances.
- Output GST.
- Refundable jar deposits.
- Outstanding expenses.
- Loans.
- Other liabilities.

#### Equity

- Owner capital.
- Drawings.
- Retained earnings.
- Opening balance equity, where applicable.

#### Revenue

- Product sales.
- Other operating revenue.
- Other income.

#### Cost of goods sold

- Finished product cost.
- Abnormal production wastage.
- Other direct costs as approved.

#### Expenses

- Salary.
- Rent.
- Transportation.
- Electricity.
- Maintenance.
- Administrative expenses.
- Depreciation.
- Other operating expenses.

### Journal entry requirements

Each journal entry must contain:

- Entry number.
- Transaction date.
- Financial year.
- Source transaction type.
- Source transaction ID.
- Description.
- Debit lines.
- Credit lines.
- Posted by.
- Posting timestamp.
- Reversal reference, where applicable.

Total debit must always equal total credit.

Reject unbalanced journal entries.

### Accounting examples

Credit purchase:

- Debit raw material inventory.
- Debit eligible input GST.
- Credit accounts payable.

Supplier payment:

- Debit accounts payable.
- Credit cash or bank.

Production:

- Debit finished goods inventory or work in progress.
- Credit raw material inventory.
- Allocate direct manufacturing costs correctly.

Credit sale:

- Debit accounts receivable.
- Credit sales revenue.
- Credit applicable output GST.

Cost of goods sold:

- Debit cost of goods sold.
- Credit finished goods inventory.

Customer payment:

- Debit cash or bank.
- Credit accounts receivable.

Customer advance:

- Debit cash or bank.
- Credit customer advances.

Customer advance adjustment:

- Debit customer advances.
- Credit accounts receivable.

Supplier advance:

- Debit supplier advances.
- Credit cash or bank.

Refundable jar deposit:

- Debit cash or bank.
- Credit refundable deposit liability.

These examples are starting rules. Extend them for discounts, returns, ineligible GST, rounding, tax adjustments and other applicable transactions.

### Accounting integrity

- Every financial transaction must have a traceable journal entry.
- Prevent duplicate journal posting.
- Posted entries must be immutable.
- Corrections must use reversal or adjustment entries.
- Support financial period locking.
- Prevent unauthorized backdated posting.
- Support CA-authorized journal adjustments.
- Maintain complete audit history.
- Reconcile inventory valuation with inventory ledger accounts.
- Reconcile customer and supplier subledgers with control accounts.

Use idempotent posting services and database transactions.

Do not allow the frontend to calculate or determine final accounting balances independently.

---

# PHASE 16 — PROFIT & LOSS DASHBOARD

Build an accurate accrual-based profit and loss reporting system.

### Financial dashboard cards

- Gross sales.
- Sales returns.
- Net sales revenue.
- Cost of goods sold.
- Gross profit.
- Gross profit margin.
- Operating expenses.
- Operating profit.
- Other income.
- Other expenses.
- Net profit or loss.
- Net profit margin.

### Profit calculation

Net revenue = Sales revenue minus sales returns and applicable discounts.

Gross profit = Net revenue minus cost of goods sold.

Net profit = Gross profit plus other income minus operating expenses and other applicable expenses.

Use posted accounting journal entries as the financial source of truth.

Do not calculate profit by subtracting all purchases from total sales.

Unsold inventory remains an asset until consumed or sold.

Recoverable GST must not be treated as ordinary revenue or expense.

Customer advances and refundable jar deposits must not be treated as sales revenue.

### Date filters

- Today.
- Yesterday.
- This week.
- This month.
- Last month.
- This quarter.
- Current financial year.
- Previous financial year.
- Custom date range.

### Charts

- Monthly sales vs expenses.
- Monthly profit and loss.
- Revenue trend.
- Expense breakdown.
- Gross profit margin trend.
- Product-wise profitability.
- Customer-wise profitability where costs can be allocated reliably.

Allow users to click dashboard values and view the underlying transactions.

Clearly distinguish profit from cash flow.

---

# PHASE 17 — GST REPORTING & CA EXPORTS

Build a dedicated accounting and GST reporting center.

### GST reports

- Sales GST register.
- Purchase GST register.
- Output GST summary.
- Input GST summary.
- ITC register.
- HSN-wise summary.
- B2B sales.
- B2C sales.
- Credit note register.
- Debit note register.
- GST rate-wise summary.
- GSTR-1 supporting data.
- GSTR-3B supporting summary.
- GST reconciliation worksheet.

Support monthly, quarterly and financial-year reporting.

Input GST must not automatically be treated as eligible ITC.

Provide fields and reconciliation workflows for CA verification.

### Financial reports

- Profit and loss statement.
- Balance sheet.
- Trial balance.
- General ledger.
- Customer ledger.
- Supplier ledger.
- Cash book.
- Bank book.
- Sales register.
- Purchase register.
- Expense register.
- Accounts receivable.
- Accounts payable.
- Customer advances.
- Supplier advances.
- Stock valuation.
- Production cost report.
- Cash flow report.

### Export formats

Support relevant exports in:

- Excel (.xlsx).
- CSV.
- PDF.
- Print-friendly HTML.

Provide an optional Tally-compatible XML export after verifying the target Tally version and import format.

### CA export center

Allow the CA to select:

- Financial year.
- Date range.
- Report type.
- Export format.

Provide a bulk download option containing selected reports in a ZIP archive.

Each exported report must include:

- Business name.
- GSTIN where relevant.
- Reporting period.
- Generated date.
- Column headings.
- Totals.
- Applicable filters.

GST reports must be designed for filing preparation and accountant review.

Do not claim official GST filing compatibility unless validated against current official schemas and requirements.

Direct GST filing, e-invoicing and e-way bill integration should be separate optional features based on business applicability.

---

# PHASE 18 — MAIN BUSINESS DASHBOARD

Create a simple and informative dashboard for the business owner.

### Primary dashboard cards

- Today's sales.
- Monthly sales.
- Monthly purchases.
- Customer outstanding.
- Supplier outstanding.
- Monthly expenses.
- Monthly net profit or loss.
- Current stock valuation.

### Dashboard charts

- Sales trend.
- Purchases vs sales.
- Income vs expenses.
- Profit trend.
- Top-selling products.
- Expense distribution.

### Dashboard widgets

- Recent invoices.
- Recent purchases.
- Recent payments.
- Today's production.
- Low-stock materials.
- Low-stock finished products.
- Overdue customer payments.
- Upcoming supplier payments.
- Pending jar returns.
- Expiring product batches.

### Quick actions

- Create invoice.
- Add purchase.
- Add customer.
- Record customer payment.
- Record supplier payment.
- Add production.
- Add expense.
- View profit and loss.

Every dashboard statistic must be calculated from actual database records.

Optimize queries to avoid loading all transactions into memory.

---

# PHASE 19 — REPORTING, SEARCH & NOTIFICATIONS

Implement global search for:

- Customers.
- Suppliers.
- Products.
- Invoice numbers.
- Purchase bill numbers.
- Payment references.
- Production batches.

### Notifications

Provide in-app notifications for:

- Low stock.
- Out-of-stock products.
- Overdue customer payments.
- Upcoming supplier payments.
- Expiring batches.
- Pending jar returns.
- Failed backups.
- Failed financial posting.
- Accountant invitations.

Use Laravel Scheduler and cPanel cron jobs.

Avoid requiring a continuously running queue worker for essential operations.

Optional email notifications should use configurable SMTP.

### Reports

All report pages must support:

- Relevant date-range filters.
- Search.
- Sorting.
- Pagination.
- Export.
- Print.
- Drill-down to source transactions.

---

# PHASE 20 — SECURITY & AUDIT LOGGING

Implement production-grade security.

### Security requirements

- CSRF protection.
- XSS protection.
- SQL injection prevention.
- Secure password hashing.
- Server-side validation.
- Authorization policies.
- Organization-level access isolation.
- Secure file uploads.
- File type and size validation.
- Login rate limiting.
- Secure session cookies.
- HTTPS support.
- Protection against mass assignment.
- Protection against insecure direct object references.
- Protection against duplicate form submissions.
- Environment-based secret management.

Never expose:

- Database credentials.
- API keys.
- Environment files.
- Debug information.
- Private invoices or documents through unrestricted URLs.

### Audit logs

Record:

- Login events.
- Record creation.
- Record modification.
- Invoice cancellation.
- Payment reversal.
- Stock adjustment.
- Accounting adjustment.
- Permission changes.
- CA access changes.
- Report exports.
- Backup operations.

Include:

- User.
- Action.
- Record type.
- Record ID.
- Previous values.
- Updated values.
- Timestamp.

Restrict access to audit logs.

Do not store passwords or sensitive authentication secrets in logs.

---

# PHASE 21 — BACKUP & RESTORE

Implement a low-cost backup system compatible with shared hosting.

### Backup features

- Automated daily database backup.
- Manual backup.
- Document and attachment backup.
- Backup download.
- Backup history.
- Configurable retention period.
- Backup failure notification.
- Optional off-site backup destination.

Store backups outside the public web directory.

Protect sensitive backup files.

Provide a documented and tested restore procedure.

Restore operations must require explicit owner authorization and must not overwrite production data without a verified recovery backup.

---

# PHASE 22 — AUTOMATED TESTING

Create unit, feature and integration tests.

### Authentication tests

- Successful login.
- Invalid login.
- Password reset.
- Unauthorized access.
- Staff permission restrictions.
- CA read-only restrictions.
- Organization data isolation.

### Purchase tests

- Purchase posting.
- Stock increase.
- Supplier payable calculation.
- Partial payment.
- Supplier advance.
- Purchase return.

### Inventory tests

- Stock movements.
- Unit conversions.
- Warehouse transfers.
- Negative stock prevention.
- Concurrent stock updates.
- Weighted-average costing.
- Stock valuation.

### Production tests

- Material consumption.
- Finished goods creation.
- Wastage recording.
- Insufficient material validation.
- Production costing.
- Duplicate posting prevention.

### Sales tests

- Invoice generation.
- GST calculations.
- Inclusive and exclusive pricing.
- Discounts.
- Stock deduction.
- Sales returns.
- Partial payment.
- Advance adjustment.
- Invoice cancellation and reversal.
- Concurrent invoice creation.

### Accounting tests

- Balanced journal entries.
- Customer ledger reconciliation.
- Supplier ledger reconciliation.
- Inventory ledger reconciliation.
- Profit and loss calculation.
- Trial balance.
- Balance sheet.
- Financial period locking.
- Refundable deposit liability.
- Duplicate posting prevention.

### End-to-end business test

Create a complete scenario:

1. Add a supplier.
2. Purchase 1,000 empty bottles, caps and labels.
3. Record a partial supplier payment.
4. Produce 980 finished bottles with 20 rejected units.
5. Verify raw material stock deduction.
6. Verify finished stock.
7. Create a customer.
8. Record a customer advance.
9. Sell 500 finished bottles.
10. Adjust the advance against the invoice.
11. Record a partial customer payment.
12. Verify customer outstanding.
13. Verify supplier outstanding.
14. Record an operating expense.
15. Verify remaining stock of 480 finished bottles.
16. Verify inventory valuation.
17. Verify cost of goods sold.
18. Verify profit and loss.
19. Verify GST reports.
20. Verify trial balance.
21. Verify balance sheet.
22. Verify CA export functionality.

The system must pass this workflow before being considered production-ready.

---

# PHASE 23 — PERFORMANCE OPTIMIZATION

Optimize the application for affordable shared hosting.

Implement:

- Database indexes.
- Eager loading.
- Server-side pagination.
- Efficient aggregate queries.
- Query optimization.
- Configuration caching.
- Route caching where compatible.
- View caching.
- Compiled and minified frontend assets.
- Lazy loading.
- Image compression.
- Debounced search.
- Efficient report exports.
- Chunked processing for large exports.

Avoid:

- N+1 database queries.
- Loading entire datasets.
- Unnecessary background processes.
- Excessive polling.
- Large frontend JavaScript bundles.
- Unnecessary dependencies.

Use caching carefully and invalidate cached financial and inventory data after relevant transactions.

---

# PHASE 24 — SHARED HOSTING DEPLOYMENT

Prepare the application for standard cPanel PHP hosting.

### Hosting requirements

- Compatible PHP version.
- Required PHP extensions.
- MySQL or MariaDB.
- HTTPS.
- Cron job support.
- Sufficient storage.
- Suitable PHP memory and execution limits.

### Deployment requirements

- Production environment configuration.
- Secure application key.
- Database configuration.
- Production database migrations.
- Production asset build.
- Storage configuration.
- Correct file permissions.
- SMTP configuration.
- Scheduler configuration.
- Backup configuration.
- Error logging.

Configure the domain document root to point to Laravel's public directory.

Never expose the application root, environment file, vendor directory or private storage through the public web directory.

Do not require Node.js on the production server.

Provide deployment instructions for hosting environments with and without SSH access.

Document the required cron command.

Provide a safe application update and rollback procedure.

Set production debug mode to false.

---

# PHASE 25 — DEMO DATA & FINAL DELIVERY

Create optional development seeders containing realistic sample data.

### Demo data

- One manufacturing business.
- One business owner.
- One staff user.
- One accountant.
- Five suppliers.
- Ten customers.
- Raw materials.
- Finished water products.
- Product recipes.
- Sample purchase bills.
- Production batches.
- Sales invoices.
- Payments.
- Advances.
- Outstanding dues.
- Expenses.
- Journal entries.
- Jar transactions.

Demo data must be generated through the same business services used by real transactions.

Do not insert inconsistent financial or inventory balances.

Never enable demo credentials or demo data automatically in production.

### Final deliverables

- Complete source code.
- Database migrations.
- Seeders.
- Environment configuration example.
- Dependency installation instructions.
- Production deployment guide.
- Database ER diagram.
- User guide.
- Accountant guide.
- API documentation if applicable.
- Automated tests.
- Backup and restore guide.
- Feature checklist.
- Known limitations.
- Future enhancement recommendations.

---

# NON-NEGOTIABLE BUSINESS RULES

1. Every posted inventory change must have an inventory movement record.
2. Every posted financial transaction must have balanced accounting entries.
3. Financial and inventory operations must be atomic.
4. Never use floating-point calculations for monetary values.
5. Never allow unauthorized negative inventory.
6. Never count a customer advance as sales revenue.
7. Never count a refundable jar deposit as sales revenue.
8. Never count all purchased inventory as an immediate expense.
9. Never deduct the same stock twice.
10. Never allocate more payment than the available balance.
11. Never permanently delete posted financial records.
12. Never trust financial totals submitted by the frontend.
13. Never expose one organization's data to another organization.
14. Never display hardcoded dashboard statistics.
15. Never hardcode GST rates.
16. Never allow unbalanced journal entries.
17. Never expose private invoices or backups publicly.
18. Never claim tax compliance without validation.
19. Never hide errors by silently ignoring failed transactions.
20. Never deploy incomplete or failing critical functionality to production.

---

# FUTURE ENHANCEMENTS — DO NOT BUILD INITIALLY

Keep the architecture extensible for:

- Multiple manufacturing branches.
- Multi-organization SaaS.
- Subscription billing.
- Delivery vehicle management.
- Driver application.
- Distributor portal.
- Customer ordering portal.
- Online payment gateway.
- WhatsApp Business API automation.
- Automatic payment reminders.
- Tally integration.
- E-invoice integration.
- E-way bill integration.
- Advanced payroll.
- Machine maintenance scheduling.
- Demand forecasting.
- Native mobile applications.

Do not introduce these features into the initial release unless explicitly requested.

---

# FINAL EXECUTION INSTRUCTION

Start with Phase 00.

Inspect the current workspace, create the implementation plan, design the database schema, document the business rules and identify unresolved accounting decisions.

Then proceed with Phase 01 and continue sequentially.

For every phase:

1. Explain the implementation objective.
2. Identify the files to create or modify.
3. Implement the functionality.
4. Run migrations where required.
5. Run tests.
6. Verify the interface.
7. Verify permissions.
8. Fix identified issues.
9. Update the development progress checklist.
10. Provide a concise completion summary.

Do not simply generate a plan and stop. Implement the application using the available workspace and terminal tools.

Do not mark a phase as complete unless its functionality is implemented and verified.

Prioritize simplicity, accuracy, security, performance and low maintenance costs over unnecessary complexity.

The final application should allow a non-technical packaged drinking water business owner to manage daily operations independently while giving their Chartered Accountant reliable access to financial and GST data.

# **Recommended system architecture**

This is the architecture your Antigravity agent should follow.

Single Laravel application with centralized inventory and accounting engines.

# **How to execute the prompt in Antigravity**

Do not ask the agent to complete all 26 phases in a single execution. Use the master prompt as the permanent project specification and execute smaller groups of phases.

| Execution | Phases | Development objective                    |
| --------- | ------ | ---------------------------------------- |
| 1         | 00–02  | Planning, architecture and database      |
| 2         | 03–05  | Authentication, UI and settings          |
| 3         | 06–08  | Products, purchases and inventory        |
| 4         | 09–10  | Production and customers                 |
| 5         | 11–14  | Billing, payments, jars and expenses     |
| 6         | 15–17  | Accounting, profit and loss, GST         |
| 7         | 18–21  | Dashboard, reports, security and backups |
| 8         | 22–25  | Testing, optimization and deployment     |

**Important architecture decision:** Although the full accounting module is listed in Phase 15, its core posting service, chart of accounts and transaction contracts must be established before implementing purchase, production, sales and payment posting. Otherwise, the agent will need to rewrite earlier modules.

## **Prompt to start development**

After providing the master prompt, send this:

Read the complete master development specification carefully.

Save the specification in docs/PROJECT_REQUIREMENTS.md and create AGENTS.md containing the permanent development rules.

Begin Execution 1, covering Phase 00 through Phase 02.

Inspect the current workspace, verify the development environment, initialize the Laravel project if necessary, design the database architecture and create the implementation plan.

Establish the core accounting and inventory service contracts before implementing business transaction modules.

Create all necessary documentation, database migrations, relationships, constraints and foundational tests.

Do not proceed to Execution 2 until Execution 1 has been implemented and verified.

At completion, provide a summary of created files, completed tasks, test results, architectural decisions and any unresolved issues.

## **Prompt to continue each execution**

Use this whenever the previous execution is completed.

Read AGENTS.md, docs/PROJECT_REQUIREMENTS.md, docs/IMPLEMENTATION_PLAN.md and docs/DEVELOPMENT_PROGRESS.md.

Inspect the current implementation and verify that the previous execution is complete and all critical tests are passing.

Continue with the next pending execution according to the master development specification.

Do not recreate existing working functionality.

Maintain compatibility with previously implemented modules, database structures, accounting rules, inventory services and UI components.

Implement all required functionality, run tests, fix errors and update the development progress documentation.

Stop after completing and verifying the current execution. Report completed tasks, test results and remaining issues.

# **Development progress tracker**

You can use this checklist alongside Antigravity to track your project.

Development progress

# **0%**

0 of 26 phases completed

00\. Project planning & documentation

01\. Laravel project setup

02\. Database architecture

03\. Authentication & permissions

04\. UI/UX design system

05\. Business onboarding

06\. Products & raw materials

07\. Supplier & purchase management

08\. Inventory management

09\. Production management

10\. Customer management

11\. Sales & GST billing

12\. Payments & outstanding dues

13\. Returnable jar management

14\. Expense management

15\. Double-entry accounting

16\. Profit & loss dashboard

17\. GST reports & CA exports

18\. Business dashboard

19\. Reports & notifications

20\. Security & audit logs

21\. Backup & restore

22\. Automated testing

23\. Performance optimization

24\. Shared hosting deployment

25\. Final delivery

&#x20;Copy progress

Reset

# **Suggested project folder structure**

```
aqua-manager/
├── app/
│   ├── Actions/
│   ├── Enums/
│   ├── Events/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Livewire/
│   │   ├── Dashboard/
│   │   ├── Customers/
│   │   ├── Suppliers/
│   │   ├── Purchases/
│   │   ├── Inventory/
│   │   ├── Production/
│   │   ├── Sales/
│   │   ├── Payments/
│   │   ├── Expenses/
│   │   ├── Jars/
│   │   ├── Accounting/
│   │   └── Reports/
│   ├── Models/
│   ├── Policies/
│   ├── Services/
│   │   ├── Accounting/
│   │   ├── Inventory/
│   │   ├── Production/
│   │   ├── Purchase/
│   │   ├── Sales/
│   │   ├── Payment/
│   │   ├── Tax/
│   │   ├── Export/
│   │   └── Backup/
│   └── Support/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── docs/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── components/
│       ├── layouts/
│       ├── livewire/
│       ├── invoices/
│       └── reports/
├── routes/
├── storage/
├── tests/
│   ├── Unit/
│   └── Feature/
├── AGENTS.md
├── README.md
├── .env.example
├── composer.json
└── package.json
```

# **Recommended dashboard design inspiration**

[MuneemJi — Lightweight ERP for Distributors & Retail](https://images.openai.com/static-rsc-4/UXmi5SJkZeWP051Vvzy-GP-_YRIYZpZ3-nijGRlqzDh_sevJOkCNBC0KazT8LjxoZPI1KsFZ-3T-jbawHLlfXfv3LnTewBSFt3_QTx9ulEzEpG98C62BL3iQ8QAT57fPsu05Znui-QorrqzMUaYnxKS4Eoc1J8weFB5YTXgMmxw?purpose=inline)

[Super Billing — Powerful Business Billing & Accounting](https://images.openai.com/static-rsc-4/UwdtjqO7ccLk9VWZ5Grm1kSBs_N1S7nYwYhb9IzjustP-KuV0b5Dfhd8WcFkf8HKA1nxmY0bhw8SN56o09EdCF7j5XA7yplyJYs6-FsomXKBuHfxJ9FHswlxHGFV82Njq4Ez5Wi-YmAOZN0Rx1l4CjNo6BzjygKH_hfiTb5PihE?purpose=inline)

[IT Company in Kuwait|Cocopalms Technology Partner](https://images.openai.com/static-rsc-4/ILiCQlw2jzm3aEd9Fe6bcHE5wUoyNHG-KdbkKOit9byfIOoQC_G5sfSxQvDrlrIk3TLp35tmXhwmbKUbX6xvtjYJINDa6Icx3B7wNS_B9VWg2A0Pg4H9p1DdXBfoYr8jVPACdfMjjLRdCRpY-E0yIVL8WJ7wzIg4RGOaq7XIyKA?purpose=inline)

16

Use a consistent design system throughout the application. Avoid making every page look like a different template.

# **Before starting production development**

I have made the following architectural assumptions, which you should verify with your customer:

- The business operates primarily from a single manufacturing facility.
- The business requires Indian GST accounting.
- The CA will have independent login access.
- The application will initially run on affordable shared hosting.
- The business may use returnable 20-litre water jars.
- Inventory will initially use weighted-average costing, subject to CA approval.
- The application will be a responsive website rather than a native mobile application.

**My recommendation is to build this as a single-business application initially, while keeping organization ownership in the database.** If you later receive similar requirements from other water manufacturing companies, you can extend this same application into a multi-tenant SaaS product and charge customers monthly or yearly subscriptions without rebuilding the entire system.