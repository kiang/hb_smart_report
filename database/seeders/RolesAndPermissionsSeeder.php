<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Permissions
        $permissions = [
            'users.create' => 'Create Users',
            'users.read' => 'Read Users',
            'users.update' => 'Update Users',
            'users.delete' => 'Delete Users',
            'roles.create' => 'Create Roles',
            'roles.read' => 'Read Roles',
            'roles.update' => 'Update Roles',
            'roles.delete' => 'Delete Roles',
            'permissions.create' => 'Create Permissions',
            'permissions.read' => 'Read Permissions',
            'permissions.update' => 'Update Permissions',
            'permissions.delete' => 'Delete Permissions',
        ];

        foreach ($permissions as $name => $displayName) {
            Permission::create([
                'name' => $name,
                'display_name' => $displayName,
            ]);
        }

        // Create Roles
        $adminRole = Role::create([
            'name' => 'admin',
            'display_name' => 'Administrator',
            'description' => 'Full system access',
        ]);

        $managerRole = Role::create([
            'name' => 'manager',
            'display_name' => 'Manager',
            'description' => 'Limited administrative access',
        ]);

        $userRole = Role::create([
            'name' => 'user',
            'display_name' => 'User',
            'description' => 'Regular user access',
        ]);

        // Assign all permissions to admin role
        $allPermissions = Permission::all();
        $adminRole->permissions()->attach($allPermissions);

        // Assign some permissions to manager role
        $managerPermissions = Permission::whereIn('name', [
            'users.read',
            'users.update',
            'roles.read',
            'permissions.read',
        ])->get();
        $managerRole->permissions()->attach($managerPermissions);

        // Assign basic permissions to user role
        $userPermissions = Permission::whereIn('name', [
            'users.read',
        ])->get();
        $userRole->permissions()->attach($userPermissions);
    }
}
