<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\OrganizationUser;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_owner_can_create_customer(): void
    {
        $org = Organization::create(['name' => 'Aqua Test']);
        $ownerRole = Role::where('slug', 'owner')->firstOrFail();
        $owner = User::factory()->create();
        OrganizationUser::create(['organization_id' => $org->id, 'user_id' => $owner->id, 'role_id' => $ownerRole->id]);

        $this->actingAs($owner)->post('/customers', [
            'name' => 'Metro Distributors',
            'customer_type' => 'distributor',
            'gstin' => '27AABCU9603R1ZM',
            'state' => 'Maharashtra',
        ])->assertRedirect();

        $this->assertDatabaseHas('customers', ['organization_id' => $org->id, 'name' => 'Metro Distributors']);
    }
}
