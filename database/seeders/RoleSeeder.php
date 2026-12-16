<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'products.view', 'products.create', 'products.update', 'products.delete',
            'orders.view', 'orders.update', 'orders.export',
            'payments.view', 'payments.update',
            'content.view', 'content.create', 'content.update', 'content.delete',
            'settings.manage',
            'users.manage',
            'logs.view',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin = Role::findOrCreate('admin', 'web');
        $admin->syncPermissions($permissions);

        $editor = Role::findOrCreate('editor', 'web');
        $editor->syncPermissions([
            'products.view', 'products.create', 'products.update',
            'content.view', 'content.create', 'content.update', 'content.delete',
            'orders.view',
        ]);

        $orders = Role::findOrCreate('orders', 'web');
        $orders->syncPermissions([
            'orders.view', 'orders.update', 'orders.export',
            'payments.view', 'payments.update',
            'products.view',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
