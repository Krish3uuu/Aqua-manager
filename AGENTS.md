# AGENTS.md — Permanent Development Rules for Aqua Manager

## 1. Project Identity
- **Application Name**: Aqua Manager (configurable via `application_settings` / `organization_settings`)
- **Domain**: Packaged Drinking Water Manufacturing & Business Management System (Indian GST & Accounting)
- **Target Hosting**: Standard PHP 8.3+ shared hosting with cPanel, MySQL 8 / MariaDB, no mandatory Node.js/Redis/Docker in production.

## 2. Technology Stack
- **Backend**: Laravel 13, PHP 8.3+, Eloquent ORM, Form Requests, Policies & Gates, Events & Listeners, Scheduler.
- **Frontend**: Laravel Blade, Livewire, Alpine.js, Tailwind CSS, Chart.js, Lucide icons.
- **Database**: MySQL 8 / MariaDB (InnoDB, UTF-8mb4, foreign keys, transactions, row-level locking).

## 3. Non-Negotiable Business & Engineering Rules
1. **Inventory Integrity**: Every posted inventory change MUST create a traceable `inventory_movements` record through `InventoryService`. Never update `inventory_balances` directly from controllers.
2. **Double-Entry Accounting**: Every posted financial transaction MUST have balanced `journal_entries` (total debit == total credit) via `AccountingService`.
3. **Atomicity**: Financial and inventory operations MUST execute inside `DB::transaction()` with row-level locking (`lockForUpdate()`) where concurrent stock or payment updates can occur.
4. **Decimal Precision**: Never use `float` for monetary values or quantities. Use `DECIMAL(15,2)` for money and `DECIMAL(15,4)` for quantities/unit costs.
5. **No Negative Inventory**: Prevent negative stock by default.
6. **Advances & Deposits**: Never count customer advances or refundable jar deposits as sales revenue. Both are liabilities.
7. **Inventory Valuation**: Never count purchased inventory as an immediate expense; unsold inventory is an asset until consumed or sold (weighted-average costing).
8. **No Double Deduction**: Delivery challans and sales invoices must never deduct the same stock twice. Production wastage already included in actual consumption must not be deducted twice.
9. **Payment Allocation**: Never allocate more payment than the available balance.
10. **Immutability**: Never permanently delete posted financial records or journal entries. Corrections must use reversal or adjustment entries.
11. **Server-Side Authority**: Never trust financial totals, tax amounts, or permissions submitted by the frontend.
12. **Organization Isolation**: Every business table has `organization_id` and every query must enforce organization isolation.
13. **No Fake Data**: Never display hardcoded dashboard statistics or placeholder APIs.
14. **Configurable GST**: Never hardcode GST rates; use configurable `tax_rates` and HSN codes.
15. **Security**: Enforce CSRF, XSS, SQLi prevention, rate limiting, authorization policies, and audit logging. Never expose `.env`, `vendor/`, or private backups/invoices publicly.
