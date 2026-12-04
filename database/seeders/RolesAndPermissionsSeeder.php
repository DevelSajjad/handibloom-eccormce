<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Permissions grouped by their domain prefix.
     */
    public const PERMISSIONS = [
        'dashboard.view',
        'orders.view', 'orders.update', 'orders.delete',
        'products.view', 'products.create', 'products.update', 'products.delete',
        'customers.view', 'customers.update',
        'sliders.view', 'sliders.create', 'sliders.update', 'sliders.delete',
        'users.view', 'users.create', 'users.update', 'users.delete',
        'roles.view', 'roles.create', 'roles.update', 'roles.delete',
        'settings.view', 'settings.update',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(self::PERMISSIONS);

        $manager = Role::firstOrCreate(['name' => 'Store Manager', 'guard_name' => 'web']);
        $manager->syncPermissions([
            'dashboard.view', 'orders.view', 'orders.update', 'orders.delete',
            'products.view', 'products.create', 'products.update', 'products.delete',
            'customers.view', 'customers.update', 'users.view',
            'sliders.view', 'sliders.create', 'sliders.update', 'sliders.delete',
        ]);

        $editor = Role::firstOrCreate(['name' => 'Content Editor', 'guard_name' => 'web']);
        $editor->syncPermissions([
            'dashboard.view', 'products.view', 'products.create', 'products.update',
            'orders.view', 'settings.view', 'sliders.view', 'sliders.create', 'sliders.update',
        ]);

        $support = Role::firstOrCreate(['name' => 'Support Agent', 'guard_name' => 'web']);
        $support->syncPermissions([
            'dashboard.view', 'orders.view', 'orders.update', 'customers.view',
        ]);

        $people = [
            ['name' => 'Ayesha Rahman', 'email' => 'admin@handibloom.test', 'role' => 'Super Admin'],
            ['name' => 'Rhea Menon', 'email' => 'manager@handibloom.test', 'role' => 'Store Manager'],
            ['name' => 'Julian Beck', 'email' => 'editor@handibloom.test', 'role' => 'Content Editor'],
            ['name' => 'Noor Haddad', 'email' => 'support@handibloom.test', 'role' => 'Support Agent'],
        ];

        foreach ($people as $person) {
            $user = User::firstOrCreate(
                ['email' => $person['email']],
                [
                    'name' => $person['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$person['role']]);
        }
    }
}
