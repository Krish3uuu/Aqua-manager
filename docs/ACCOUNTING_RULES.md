# Accounting & Inventory Integrity Rules

## 1. Core Principles
- **Accrual-Based Double-Entry**: Every posted financial event generates an immutable, balanced `journal_entries` record (`SUM(debit) == SUM(credit)`).
- **Precision**: Monetary columns use `DECIMAL(15, 2)`. Quantities and unit costs use `DECIMAL(15, 4)`.
- **Idempotency**: Posting services check `source_type` + `source_id` uniqueness to prevent duplicate journal postings.
- **Period Locking**: Transactions dated within a locked `accounting_periods` record are rejected unless posted via CA-authorized adjustment.

## 2. Standard Posting Rules
| Transaction | Debit Account(s) | Credit Account(s) |
|---|---|---|
| **Credit Purchase** | Raw Material Inventory, Input GST (if eligible) | Accounts Payable |
| **Supplier Payment** | Accounts Payable | Cash / Bank |
| **Supplier Advance** | Supplier Advances | Cash / Bank |
| **Production Posting** | Finished Goods Inventory | Raw Material Inventory, Direct Labour / Overhead Applied |
| **Credit Sale** | Accounts Receivable | Product Sales, Output GST (CGST/SGST/IGST) |
| **Cost of Goods Sold** | Cost of Goods Sold | Finished Goods Inventory |
| **Customer Receipt** | Cash / Bank | Accounts Receivable |
| **Customer Advance** | Cash / Bank | Customer Advances (Liability) |
| **Advance Adjustment** | Customer Advances | Accounts Receivable |
| **Refundable Jar Deposit** | Cash / Bank | Refundable Jar Deposits (Liability) |
| **Operating Expense** | Expense Account, Input GST (if ITC eligible) | Cash / Bank / Outstanding Expenses |

## 3. Inventory Valuation
- **Method**: Weighted-Average Cost (WAC) per product per warehouse/organization.
- **Formula**: `New Avg Cost = (Existing Stock Value + Incoming Receipt Value) / (Existing Qty + Incoming Qty)`.
- **Concurrency**: `inventory_balances` rows are locked with `SELECT ... FOR UPDATE` during stock movements.
