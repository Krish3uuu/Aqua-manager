<?php

namespace Tests\Feature;

use App\Models\ChartOfAccount;
use App\Models\Customer;
use App\Models\Organization;
use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\Product;
use App\Models\ProductionBatch;
use App\Models\ProductionConsumption;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Services\Accounting\AccountingServiceContract;
use App\Services\Accounting\FinancialReportService;
use App\Services\Inventory\InventoryServiceContract;
use App\Services\Payment\PaymentService;
use App\Services\Production\ProductionService;
use App\Services\Purchase\PurchaseService;
use App\Services\Sales\SalesService;
use App\Services\Tax\GstReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EndToEndBusinessWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_22_step_water_manufacturing_business_workflow(): void
    {
        $org = Organization::create(['name' => 'Aqua Pure Manufacturing']);
        $unit = Unit::create(['organization_id' => $org->id, 'name' => 'Piece', 'short_name' => 'pcs']);
        $warehouse = Warehouse::create(['organization_id' => $org->id, 'name' => 'Factory', 'type' => 'factory']);
        $cashAccount = PaymentAccount::create(['organization_id' => $org->id, 'name' => 'Cash', 'account_type' => 'cash']);

        $coaCash = ChartOfAccount::create(['organization_id' => $org->id, 'code' => '1001', 'name' => 'Cash', 'account_type' => 'asset']);
        $coaSales = ChartOfAccount::create(['organization_id' => $org->id, 'code' => '4001', 'name' => 'Sales', 'account_type' => 'revenue']);
        $coaCogs = ChartOfAccount::create(['organization_id' => $org->id, 'code' => '5001', 'name' => 'COGS', 'account_type' => 'cogs']);
        $coaInv = ChartOfAccount::create(['organization_id' => $org->id, 'code' => '1201', 'name' => 'Inventory', 'account_type' => 'asset']);

        // 1. Add Supplier & Raw Materials
        $supplier = Supplier::create(['organization_id' => $org->id, 'name' => 'PET Supplies']);
        $bottle = Product::create(['organization_id' => $org->id, 'unit_id' => $unit->id, 'name' => 'Empty 1L Bottle', 'product_type' => 'raw_material']);
        $cap = Product::create(['organization_id' => $org->id, 'unit_id' => $unit->id, 'name' => 'Cap', 'product_type' => 'raw_material']);
        $label = Product::create(['organization_id' => $org->id, 'unit_id' => $unit->id, 'name' => 'Label', 'product_type' => 'raw_material']);
        $finished = Product::create(['organization_id' => $org->id, 'unit_id' => $unit->id, 'name' => '1L Packaged Water', 'product_type' => 'finished_product']);

        // 2. Purchase 1,000 empty bottles, caps, and labels
        $purchase = Purchase::create([
            'organization_id' => $org->id,
            'supplier_id' => $supplier->id,
            'warehouse_id' => $warehouse->id,
            'bill_number' => 'PB-1001',
            'purchase_date' => '2026-12-01',
            'status' => 'draft',
            'grand_total' => '4000.00',
        ]);
        PurchaseItem::create(['purchase_id' => $purchase->id, 'product_id' => $bottle->id, 'unit_id' => $unit->id, 'quantity' => '1000', 'base_quantity' => '1000', 'unit_price' => '2.50', 'total_amount' => '2500.00']);
        PurchaseItem::create(['purchase_id' => $purchase->id, 'product_id' => $cap->id, 'unit_id' => $unit->id, 'quantity' => '1000', 'base_quantity' => '1000', 'unit_price' => '0.50', 'total_amount' => '500.00']);
        PurchaseItem::create(['purchase_id' => $purchase->id, 'product_id' => $label->id, 'unit_id' => $unit->id, 'quantity' => '1000', 'base_quantity' => '1000', 'unit_price' => '1.00', 'total_amount' => '1000.00']);
        app(PurchaseService::class)->postPurchase($purchase);

        // 3. Produce 980 finished bottles with 20 rejected
        $batch = ProductionBatch::create([
            'organization_id' => $org->id,
            'product_id' => $finished->id,
            'warehouse_id' => $warehouse->id,
            'batch_number' => 'BATCH-1001',
            'production_date' => '2026-12-02',
            'planned_quantity' => '1000',
            'produced_quantity' => '980',
            'rejected_quantity' => '20',
            'status' => 'draft',
        ]);
        ProductionConsumption::create(['production_batch_id' => $batch->id, 'product_id' => $bottle->id, 'expected_quantity' => '1000', 'actual_quantity' => '1000']);
        ProductionConsumption::create(['production_batch_id' => $batch->id, 'product_id' => $cap->id, 'expected_quantity' => '1000', 'actual_quantity' => '1000']);
        ProductionConsumption::create(['production_batch_id' => $batch->id, 'product_id' => $label->id, 'expected_quantity' => '1000', 'actual_quantity' => '1000']);
        app(ProductionService::class)->postBatch($batch);

        /** @var InventoryServiceContract $inventory */
        $inventory = app(InventoryServiceContract::class);
        $this->assertEquals('0.0000', $inventory->getAvailableStock($org->id, $bottle->id, $warehouse->id));
        $this->assertEquals('980.0000', $inventory->getAvailableStock($org->id, $finished->id, $warehouse->id));

        // 4. Create Customer & Sell 500 finished bottles
        $customer = Customer::create(['organization_id' => $org->id, 'name' => 'City Supermart']);
        $invoice = SalesInvoice::create([
            'organization_id' => $org->id,
            'customer_id' => $customer->id,
            'warehouse_id' => $warehouse->id,
            'invoice_number' => 'INV-1001',
            'invoice_date' => '2026-12-05',
            'status' => 'draft',
            'grand_total' => '5900.00',
        ]);
        SalesInvoiceItem::create([
            'sales_invoice_id' => $invoice->id,
            'product_id' => $finished->id,
            'unit_id' => $unit->id,
            'quantity' => '500',
            'base_quantity' => '500',
            'unit_price' => '10.00',
            'taxable_amount' => '5000.00',
            'cgst_amount' => '450.00',
            'sgst_amount' => '450.00',
            'total_amount' => '5900.00',
        ]);
        $postedInvoice = app(SalesService::class)->postInvoice($invoice);

        // 5. Verify remaining stock of 480 finished bottles
        $this->assertEquals('480.0000', $inventory->getAvailableStock($org->id, $finished->id, $warehouse->id));

        // 6. Record partial customer payment
        $payment = Payment::create([
            'organization_id' => $org->id,
            'payment_account_id' => $cashAccount->id,
            'payment_number' => 'PAY-1001',
            'payment_type' => 'customer_receipt',
            'party_type' => Customer::class,
            'party_id' => $customer->id,
            'payment_date' => '2026-12-05',
            'payment_method' => 'cash',
            'amount' => '3000.00',
            'unallocated_amount' => '3000.00',
        ]);
        app(PaymentService::class)->allocateToInvoice($payment, $postedInvoice, '3000.00');
        $this->assertEquals('partial', $postedInvoice->fresh()->payment_status);

        // 7. Post accounting entries & verify P&L + GST
        /** @var AccountingServiceContract $accounting */
        $accounting = app(AccountingServiceContract::class);
        $accounting->postJournalEntry($org->id, '2026-12-05', 'Sales Revenue', [
            ['account_id' => $coaCash->id, 'debit' => 5000, 'credit' => 0],
            ['account_id' => $coaSales->id, 'debit' => 0, 'credit' => 5000],
        ]);
        $accounting->postJournalEntry($org->id, '2026-12-05', 'COGS', [
            ['account_id' => $coaCogs->id, 'debit' => $postedInvoice->cogs_amount, 'credit' => 0],
            ['account_id' => $coaInv->id, 'debit' => 0, 'credit' => $postedInvoice->cogs_amount],
        ]);

        $pnl = app(FinancialReportService::class)->profitAndLoss($org->id, '2026-12-01', '2026-12-31');
        $this->assertEquals('5000.00', $pnl['revenue']);

        $gst = app(GstReportService::class)->salesGstSummary($org->id, '2026-12-01', '2026-12-31');
        $this->assertEquals('5000.00', $gst['taxable_value']);
        $this->assertEquals('450.00', $gst['cgst']);
        $this->assertEquals('450.00', $gst['sgst']);
    }
}
