<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'module' => 'dashboard'],
            ['name' => 'Manage Customers', 'slug' => 'customers.manage', 'module' => 'sales'],
            ['name' => 'Create Sales Invoices', 'slug' => 'sales.create', 'module' => 'sales'],
            ['name' => 'View Sales Registers', 'slug' => 'sales.view', 'module' => 'sales'],
            ['name' => 'Manage Suppliers', 'slug' => 'suppliers.manage', 'module' => 'purchases'],
            ['name' => 'Record Purchases', 'slug' => 'purchases.create', 'module' => 'purchases'],
            ['name' => 'View Purchase Registers', 'slug' => 'purchases.view', 'module' => 'purchases'],
            ['name' => 'Record Production', 'slug' => 'production.manage', 'module' => 'production'],
            ['name' => 'Manage Inventory', 'slug' => 'inventory.manage', 'module' => 'inventory'],
            ['name' => 'Record Payments', 'slug' => 'payments.manage', 'module' => 'payments'],
            ['name' => 'Manage Expenses', 'slug' => 'expenses.manage', 'module' => 'expenses'],
            ['name' => 'View Expenses', 'slug' => 'expenses.view', 'module' => 'expenses'],
            ['name' => 'View Accounting & Ledgers', 'slug' => 'accounting.view', 'module' => 'accounting'],
            ['name' => 'Post Accounting Adjustments', 'slug' => 'accounting.adjust', 'module' => 'accounting'],
            ['name' => 'View Profit & Loss', 'slug' => 'reports.pnl', 'module' => 'reports'],
            ['name' => 'View & Export GST Reports', 'slug' => 'reports.gst', 'module' => 'reports'],
            ['name' => 'Manage Users & CA', 'slug' => 'users.manage', 'module' => 'settings'],
            ['name' => 'Manage Settings & Backups', 'slug' => 'settings.manage', 'module' => 'settings'],
        ];

        $permModels = [];
        foreach ($permissions as $perm) {
            $permModels[$perm['slug']] = Permission::firstOrCreate(
                ['slug' => $perm['slug']],
                $perm
            );
        }

        // Owner / Admin (has all permissions implicitly via slug === 'owner', also synced)
        $owner = Role::firstOrCreate(
            ['organization_id' => null, 'slug' => 'owner'],
            ['name' => 'Business Owner / Admin', 'description' => 'Full system access', 'is_system' => true]
        );
        $owner->permissions()->sync(collect($permModels)->pluck('id'));

        // Staff (operational permissions, no sensitive P&L or settings by default)
        $staff = Role::firstOrCreate(
            ['organization_id' => null, 'slug' => 'staff'],
            ['name' => 'Staff', 'description' => 'Operational access', 'is_system' => true]
        );
        $staff->permissions()->sync(collect([
            'dashboard.view', 'customers.manage', 'sales.create', 'sales.view',
            'suppliers.manage', 'purchases.create', 'purchases.view',
            'production.manage', 'inventory.manage', 'payments.manage',
        ])->map(fn ($s) => $permModels[$s]->id));

        // Chartered Accountant (read-only financial, GST, and export access)
        $ca = Role::firstOrCreate(
            ['organization_id' => null, 'slug' => 'ca'],
            ['name' => 'Chartered Accountant', 'description' => 'Read-only financial & GST access', 'is_system' => true]
        );
        $ca->permissions()->sync(collect([
            'dashboard.view', 'sales.view', 'purchases.view', 'expenses.view',
            'accounting.view', 'reports.pnl', 'reports.gst',
        ])->map(fn ($s) => $permModels[$s]->id));
    }
}
