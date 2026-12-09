<?php

namespace Tests\Unit;

use App\Models\InventoryBalance;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Services\Inventory\InventoryServiceContract;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class InventoryServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_weighted_average_cost_and_negative_stock_prevention(): void
    {
        $org = Organization::create(['name' => 'Aqua Test']);
        $unit = Unit::create(['organization_id' => $org->id, 'name' => 'Piece', 'short_name' => 'pcs']);
        $warehouse = Warehouse::create(['organization_id' => $org->id, 'name' => 'Main', 'type' => 'general']);
        $product = Product::create([
            'organization_id' => $org->id,
            'unit_id' => $unit->id,
            'name' => 'Empty 1L Bottle',
            'product_type' => 'raw_material',
        ]);

        /** @var InventoryServiceContract $inventory */
        $inventory = app(InventoryServiceContract::class);

        // Receipt 1: 100 @ 5.00
        $inventory->recordMovement($org->id, $product->id, $warehouse->id, 'purchase_receipt', '100.0000', '5.0000');
        // Receipt 2: 100 @ 7.00 -> WAC should be 6.0000
        $inventory->recordMovement($org->id, $product->id, $warehouse->id, 'purchase_receipt', '100.0000', '7.0000');

        $balance = InventoryBalance::where('product_id', $product->id)->firstOrFail();
        $this->assertEquals('200.0000', $balance->quantity_on_hand);
        $this->assertEquals('6.0000', $balance->weighted_avg_cost);
        $this->assertEquals('1200.00', $balance->total_value);

        // Issue 50 -> remaining 150 @ 6.0000 = 900.00
        $inventory->recordMovement($org->id, $product->id, $warehouse->id, 'production_consumption', '-50.0000', '0.0000');
        $this->assertEquals('150.0000', $inventory->getAvailableStock($org->id, $product->id, $warehouse->id));

        // Attempt to issue 200 -> should throw RuntimeException
        $this->expectException(RuntimeException::class);
        $inventory->recordMovement($org->id, $product->id, $warehouse->id, 'sales_dispatch', '-200.0000', '0.0000');
    }
}
