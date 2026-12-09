<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Models\Organization;
use App\Services\Inventory\InventoryServiceContract;
use App\Services\Purchase\PurchaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class PurchasePostingTest extends TestCase
{
    use RefreshDatabase;

    public function test_posting_purchase_increases_inventory_and_prevents_double_posting(): void
    {
        $org = Organization::create(['name' => 'Aqua Test']);
        $unit = Unit::create(['organization_id' => $org->id, 'name' => 'Piece', 'short_name' => 'pcs']);
        $warehouse = Warehouse::create(['organization_id' => $org->id, 'name' => 'Main', 'type' => 'general']);
        $supplier = Supplier::create(['organization_id' => $org->id, 'name' => 'PET Preforms Co']);
        $product = Product::create([
            'organization_id' => $org->id,
            'unit_id' => $unit->id,
            'name' => 'Bottle Cap',
            'product_type' => 'raw_material',
        ]);

        $purchase = Purchase::create([
            'organization_id' => $org->id,
            'supplier_id' => $supplier->id,
            'warehouse_id' => $warehouse->id,
            'bill_number' => 'PB-0001',
            'purchase_date' => now()->toDateString(),
            'status' => 'draft',
            'grand_total' => 1000.00,
        ]);

        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'product_id' => $product->id,
            'unit_id' => $unit->id,
            'quantity' => '1000.0000',
            'base_quantity' => '1000.0000',
            'unit_price' => '1.0000',
            'total_amount' => '1000.00',
        ]);

        $service = app(PurchaseService::class);
        $posted = $service->postPurchase($purchase);

        $this->assertEquals('posted', $posted->status);
        $this->assertEquals(
            '1000.0000',
            app(InventoryServiceContract::class)->getAvailableStock($org->id, $product->id, $warehouse->id)
        );

        $this->expectException(RuntimeException::class);
        $service->postPurchase($purchase);
    }
}
