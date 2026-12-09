<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Organization;
use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\Product;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Services\Inventory\InventoryServiceContract;
use App\Services\Payment\PaymentService;
use App\Services\Sales\SalesService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class SalesAndPaymentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_posting_deducts_stock_and_payment_allocation_prevents_over_allocation(): void
    {
        $org = Organization::create(['name' => 'Aqua Test']);
        $unit = Unit::create(['organization_id' => $org->id, 'name' => 'Piece', 'short_name' => 'pcs']);
        $warehouse = Warehouse::create(['organization_id' => $org->id, 'name' => 'Main', 'type' => 'general']);
        $customer = Customer::create(['organization_id' => $org->id, 'name' => 'Retailer A']);
        $product = Product::create(['organization_id' => $org->id, 'unit_id' => $unit->id, 'name' => '1L Water', 'product_type' => 'finished_product']);
        $account = PaymentAccount::create(['organization_id' => $org->id, 'name' => 'Cash', 'account_type' => 'cash']);

        /** @var InventoryServiceContract $inventory */
        $inventory = app(InventoryServiceContract::class);
        $inventory->recordMovement($org->id, $product->id, $warehouse->id, 'production_output', '1000.0000', '5.0000');

        $invoice = SalesInvoice::create([
            'organization_id' => $org->id,
            'customer_id' => $customer->id,
            'warehouse_id' => $warehouse->id,
            'invoice_number' => 'INV-0001',
            'invoice_date' => now()->toDateString(),
            'status' => 'draft',
            'grand_total' => '5900.00',
        ]);

        SalesInvoiceItem::create([
            'sales_invoice_id' => $invoice->id,
            'product_id' => $product->id,
            'unit_id' => $unit->id,
            'quantity' => '500.0000',
            'base_quantity' => '500.0000',
            'unit_price' => '10.0000',
            'taxable_amount' => '5000.00',
            'cgst_amount' => '450.00',
            'sgst_amount' => '450.00',
            'total_amount' => '5900.00',
        ]);

        $posted = app(SalesService::class)->postInvoice($invoice);
        $this->assertEquals('posted', $posted->status);
        $this->assertEquals('2500.00', $posted->cogs_amount);
        $this->assertEquals('500.0000', $inventory->getAvailableStock($org->id, $product->id, $warehouse->id));

        $payment = Payment::create([
            'organization_id' => $org->id,
            'payment_account_id' => $account->id,
            'payment_number' => 'PAY-0001',
            'payment_type' => 'customer_receipt',
            'party_type' => Customer::class,
            'party_id' => $customer->id,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'upi',
            'amount' => '3000.00',
            'unallocated_amount' => '3000.00',
        ]);

        app(PaymentService::class)->allocateToInvoice($payment, $posted, '3000.00');
        $this->assertEquals('partial', $posted->fresh()->payment_status);
        $this->assertEquals('3000.00', $posted->fresh()->paid_amount);

        $this->expectException(RuntimeException::class);
        app(PaymentService::class)->allocateToInvoice($payment->fresh(), $posted->fresh(), '100.00');
    }
}
