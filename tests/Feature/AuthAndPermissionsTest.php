<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Organization;
use App\Models\OrganizationUser;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_user_can_login_and_access_dashboard(): void
    {
        $org = Organization::create(['name' => 'Aqua Pure Pvt Ltd']);
        $ownerRole = Role::where('slug', 'owner')->firstOrFail();
        $user = User::factory()->create(['password' => Hash::make('secret123')]);
        OrganizationUser::create(['organization_id' => $org->id, 'user_id' => $user->id, 'role_id' => $ownerRole->id]);

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'secret123']);
        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_ca_cannot_access_owner_settings(): void
    {
        $org = Organization::create(['name' => 'Aqua Pure Pvt Ltd']);
        $caRole = Role::where('slug', 'ca')->firstOrFail();
        $ca = User::factory()->create();
        OrganizationUser::create(['organization_id' => $org->id, 'user_id' => $ca->id, 'role_id' => $caRole->id]);

        $this->actingAs($ca)->get('/onboarding')->assertStatus(403);
    }

    public function test_owner_can_invite_ca_and_ca_can_accept(): void
    {
        $org = Organization::create(['name' => 'Aqua Pure Pvt Ltd']);
        $ownerRole = Role::where('slug', 'owner')->firstOrFail();
        $owner = User::factory()->create();
        OrganizationUser::create(['organization_id' => $org->id, 'user_id' => $owner->id, 'role_id' => $ownerRole->id]);

        $this->actingAs($owner)->post('/invitations', [
            'name' => 'CA Sharma',
            'email' => 'ca@example.com',
            'role_slug' => 'ca',
        ])->assertRedirect();

        $invitation = Invitation::where('email', 'ca@example.com')->firstOrFail();
        auth()->logout();
        $this->post("/invitations/{$invitation->token}", [
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', ['email' => 'ca@example.com']);
    }
}
