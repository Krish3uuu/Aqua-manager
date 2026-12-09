<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\OrganizationUser;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        if (app()->environment('local')) {
            $org = Organization::firstOrCreate(
                ['name' => 'Aqua Pure Drinking Water'],
                ['owner_name' => 'Business Owner', 'currency' => 'INR', 'timezone' => 'Asia/Kolkata']
            );

            $ownerRole = Role::where('slug', 'owner')->firstOrFail();

            $user = User::firstOrCreate(
                ['email' => 'owner@aquamanager.local'],
                ['name' => 'Business Owner', 'password' => Hash::make('password')]
            );

            OrganizationUser::firstOrCreate(
                ['organization_id' => $org->id, 'user_id' => $user->id],
                ['role_id' => $ownerRole->id, 'is_active' => true]
            );
        }
    }
}
