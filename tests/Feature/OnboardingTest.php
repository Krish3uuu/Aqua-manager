<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\OrganizationUser;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_owner_can_update_business_info_and_add_warehouse(): void
    {
        $org = Organization::create(['name' => 'Initial Water Co']);
        $ownerRole = Role::where('slug', 'owner')->firstOrFail();
        $owner = User::factory()->create();
        OrganizationUser::create(['organization_id' => $org->id, 'user_id' => $owner->id, 'role_id' => $ownerRole->id]);

        $this->actingAs($owner)->post('/onboarding/business', [
            'name' => 'Himalaya Aqua Pvt Ltd',
            'gstin' => '27AABCU9603R1ZM',
        ])->assertRedirect();

        $this->assertDatabaseHas('organizations', ['id' => $org->id, 'name' => 'Himalaya Aqua Pvt Ltd']);

        $this->actingAs($owner)->post('/onboarding/warehouses', [
            'name' => 'Main Factory Warehouse',
            'type' => 'factory',
        ])->assertRedirect();

        $this->assertDatabaseHas('warehouses', ['organization_id' => $org->id, 'name' => 'Main Factory Warehouse']);
    }
}
