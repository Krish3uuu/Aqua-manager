<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Product;
use App\Models\ProductionBatch;
use App\Models\ProductionConsumption;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Services\Inventory\InventoryServiceContract;
use App\Services\Production\ProductionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionPostingTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_batch_consumes_raw_materials_and_creates_finished_goods(): void
    {
        $org = Organization::create(['name' => 'Aqua Test']);
        $unit = Unit::create(['organization_id' => $org->id, 'name' => 'Piece', 'short_name' => 'pcs']);
        $warehouse = Warehouse::create(['organization_id' => $org->id, 'name' => 'Factory', 'type' => 'factory']);

        $emptyBottle = Product::create(['organization_id' => $org->id, 'unit_id' => $unit->id, 'name' => 'Empty 1L Bottle', 'product_type' => 'raw_material']);
        $cap = Product::create(['organization_id' => $org->id, 'unit_id' => $unit->id, 'name' => 'Cap', 'product_type' => 'raw_material']);
        $finishedWater = Product::create(['organization_id' => $org->id, 'unit_id' => $unit->id, 'name' => '1L Packaged Water', 'product_type' => 'finished_product']);

        /** @var InventoryServiceContract $inventory */
        $inventory = app(InventoryServiceContract::class);
        $inventory->recordMovement($org->id, $emptyBottle->id, $warehouse->id, 'purchase_receipt', '5000.0000', '3.0000');
        $inventory->recordMovement($org->id, $cap->id, $warehouse->id, 'purchase_receipt', '5000.0000', '0.5000');

        $batch = ProductionBatch::create([
            'organization_id' => $org->id,
            'product_id' => $finishedWater->id,
            'warehouse_id' => $warehouse->id,
            'batch_number' => 'BATCH-001',
            'production_date' => now()->toDateString(),
            'planned_quantity' => '1000.0000',
            'produced_quantity' => '980.0000',
            'rejected_quantity' => '20.0000',
            'labour_cost' => '500.00',
            'overhead_cost' => '200.00',
            'status' => 'draft',
        ]);

        ProductionConsumption::create([
            'production_batch_id' => $batch->id,
            'product_id' => $emptyBottle->id,
            'expected_quantity' => '1000.0000',
            'actual_quantity' => '1000.0000',
        ]);
        ProductionConsumption::create([
            'production_batch_id' => $batch->id,
            'product_id' => $cap->id,
            'expected_quantity' => '1000.0000',
            'actual_quantity' => '1000.0000',
        ]);

        $posted = app(ProductionService::class)->postBatch($batch);

        $this->assertEquals('posted', $posted->status);
        $this->assertEquals('3500.00', $posted->material_cost);
        $this->assertEquals('4200.00', $posted->total_cost);
        $this->assertEquals('4000.0000', $inventory->getAvailableStock($org->id, $emptyBottle->id, $warehouse->id));
        $this->assertEquals('4000.0000', $inventory->getAvailableStock($org->id, $cap->id, $warehouse->id));
        $this->assertEquals('980.0000', $inventory->getAvailableStock($org->id, $finishedWater->id, $warehouse->id));
    }
}
