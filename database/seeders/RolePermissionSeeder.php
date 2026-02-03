<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Leads
            'leads.view', 'leads.create', 'leads.edit', 'leads.delete', 'leads.assign',
            // Contacts
            'contacts.view', 'contacts.create', 'contacts.edit', 'contacts.delete',
            // Companies
            'companies.view', 'companies.create', 'companies.edit', 'companies.delete',
            // Deals
            'deals.view', 'deals.create', 'deals.edit', 'deals.delete',
            // Tasks
            'tasks.view', 'tasks.create', 'tasks.edit', 'tasks.delete', 'tasks.assign',
            // Dashboard
            'dashboard.view', 'dashboard.analytics',
            // Users
            'users.view', 'users.create', 'users.edit', 'users.delete',
            // Settings
            'settings.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        $manager = Role::create(['name' => 'manager']);
        $manager->givePermissionTo([
            'leads.view', 'leads.create', 'leads.edit', 'leads.assign',
            'contacts.view', 'contacts.create', 'contacts.edit',
            'companies.view', 'companies.create', 'companies.edit',
            'deals.view', 'deals.create', 'deals.edit',
            'tasks.view', 'tasks.create', 'tasks.edit', 'tasks.assign',
            'dashboard.view', 'dashboard.analytics',
            'users.view',
        ]);

        $sales = Role::create(['name' => 'sales']);
        $sales->givePermissionTo([
            'leads.view', 'leads.create', 'leads.edit',
            'contacts.view', 'contacts.create', 'contacts.edit',
            'companies.view',
            'deals.view', 'deals.create', 'deals.edit',
            'tasks.view', 'tasks.create', 'tasks.edit',
            'dashboard.view',
        ]);
    }
}
