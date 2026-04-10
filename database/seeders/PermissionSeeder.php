<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define roles
        $roles = ['Admin', 'User'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $permissions = [

            // Departments
            'departments.view',
            'departments.create',
            'departments.edit',
            'departments.delete',
            // Positions
            'positions.view',
            'positions.create',
            'positions.edit',
            'positions.delete',
            // Employees
            'employees.view',
            'employees.create',
            'employees.edit',
            'employees.delete',
            // Profile
            'profile.view',
            // Profile
            'role.view',
            'role.create',
            'role.edit',
            'role.delete'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign all permissions to Admin role
        $adminRole = Role::where('name', 'Admin')->first();
        $adminRole->syncPermissions(Permission::all());

        // Assign Admin role to specific user
        $adminUser = User::where('email', 'matao@admin.com')->first();
        if ($adminUser) {
            $adminUser->assignRole($adminRole);
        }

        $this->command->info('Roles, permissions, and admin user updated successfully!');
    }
}
