# Database Schema & ER Diagram — Aqua Manager

## Design Principles
- **Engine**: InnoDB (MySQL 8 / MariaDB) with `utf8mb4_unicode_ci`
- **Precision**: `DECIMAL(15, 2)` for monetary amounts, `DECIMAL(15, 4)` for quantities and unit costs
- **Isolation**: Every business table includes `organization_id` foreign key
- **Immutability**: Posted financial transactions (`journal_entries`, `sales_invoices`, `purchases`, `payments`) are never hard-deleted

## Entity Relationship Diagram

```mermaid
erDiagram
    organizations ||--o{ organization_settings : has
    organizations ||--o{ organization_users : has
    users ||--o{ organization_users : belongs_to
    roles ||--o{ organization_users : assigned
    organizations ||--o{ financial_years : has
    organizations ||--o{ warehouses : has
    organizations ||--o{ products : owns
    categories ||--o{ products : categorizes
    units ||--o{ products : base_unit
    tax_rates ||--o{ products : taxes
    products ||--o{ inventory_balances : tracked_in
    warehouses ||--o{ inventory_balances : stores
    products ||--o{ inventory_movements : moves
    suppliers ||--o{ purchases : supplies
    purchases ||--o{ purchase_items : contains
    products ||--o{ bills_of_materials : recipe_for
    bills_of_materials ||--o{ bill_of_material_items : requires
    production_batches ||--o{ production_consumptions : consumes
    production_batches ||--o{ production_outputs : produces
    customers ||--o{ sales_invoices : billed_to
    sales_invoices ||--o{ sales_invoice_items : contains
    payment_accounts ||--o{ payments : processes
    payments ||--o{ payment_allocations : allocates
    customers ||--o{ jar_movements : tracks
    customers ||--o{ jar_deposits : deposits
    expense_categories ||--o{ expenses : categorizes
    chart_of_accounts ||--o{ journal_entry_lines : posts_to
    journal_entries ||--o{ journal_entry_lines : contains
```
