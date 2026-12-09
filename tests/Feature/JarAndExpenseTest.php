<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Unit;
use App\Services\Jar\JarService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JarAndExpenseTest extends TestCase
{
    use RefreshDatabase;

    public function test_jar_movements_and_refundable_deposits_are_tracked(): void
    {
        $org = Organization::create(['name' => 'Aqua Test']);
        $unit = Unit::create(['organization_id' => $org->id, 'name' => 'Jar', 'short_name' => 'jar']);
        $customer = Customer::create(['organization_id' => $org->id, 'name' => 'Office Corp']);
        $jarProduct = Product::create(['organization_id' => $org->id, 'unit_id' => $unit->id, 'name' => '20L Jar', 'product_type' => 'returnable_container']);

        $jarService = app(JarService::class);
        $jarService->recordMovement($org->id, $customer->id, $jarProduct->id, 'delivered', 100, now()->toDateString());
        $jarService->recordMovement($org->id, $customer->id, $jarProduct->id, 'returned', 75, now()->toDateString());

        $this->assertEquals(25, $jarService->getPendingJars($org->id, $customer->id));

        $deposit = $jarService->recordDeposit($org->id, $customer->id, '15000.00', 'collection', now()->toDateString());
        $this->assertEquals('15000.00', $deposit->deposit_balance);
    }
}
