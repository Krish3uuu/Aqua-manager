<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Services\Inventory\InventoryServiceContract;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            return;
        }

        $org = Organization::firstOrCreate(['name' => 'Aqua Pure Drinking Water']);
        $pcs = Unit::firstOrCreate(['organization_id' => $org->id, 'short_name' => 'pcs'], ['name' => 'Piece']);
        $warehouse = Warehouse::firstOrCreate(['organization_id' => $org->id, 'name' => 'Main Factory'], ['type' => 'factory', 'is_default' => true]);

        Supplier::firstOrCreate(['organization_id' => $org->id, 'name' => 'Shree PET Preforms']);
        Customer::firstOrCreate(['organization_id' => $org->id, 'name' => 'Metro Distributors'], ['customer_type' => 'distributor']);

        $bottle = Product::firstOrCreate(
            ['organization_id' => $org->id, 'name' => 'Empty 1L Bottle'],
            ['unit_id' => $pcs->id, 'product_type' => 'raw_material', 'purchase_price' => 2.50]
        );

        app(InventoryServiceContract::class)->recordMovement(
            $org->id, $bottle->id, $warehouse->id, 'opening_stock', '1000.0000', '2.5000'
        );
    }
}
