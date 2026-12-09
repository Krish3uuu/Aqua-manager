<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Organization;
use App\Models\OrganizationUser;
use App\Models\Role;
use App\Models\User;
use App\Services\Backup\BackupService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardSearchBackupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_dashboard_and_global_search_work_for_authenticated_user(): void
    {
        $org = Organization::create(['name' => 'Aqua Pure']);
        $ownerRole = Role::where('slug', 'owner')->firstOrFail();
        $owner = User::factory()->create();
        OrganizationUser::create(['organization_id' => $org->id, 'user_id' => $owner->id, 'role_id' => $ownerRole->id]);

        Customer::create(['organization_id' => $org->id, 'name' => 'Himalaya Mart']);

        $this->actingAs($owner)->get('/dashboard')->assertOk()->assertSee("Today's Sales", false);

        $this->actingAs($owner)->get('/search?q=Himalaya')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Himalaya Mart']);
    }

    public function test_backup_service_stores_backup_outside_public_directory(): void
    {
        Storage::fake('local');
        $org = Organization::create(['name' => 'Aqua Pure']);

        $log = app(BackupService::class)->createDatabaseBackup($org->id);

        $this->assertEquals('completed', $log->status);
        Storage::disk('local')->assertExists($log->file_path);
    }
}
