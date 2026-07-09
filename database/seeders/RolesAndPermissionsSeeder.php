<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        // Admin
        Permission::firstOrCreate(['name' => 'view dashboard']);
        Permission::firstOrCreate(['name' => 'manage users']);
        // Gudang
        Permission::firstOrCreate(['name' => 'manage inventory']);
        Permission::firstOrCreate(['name' => 'manage supplier']);
        // Kasir
        Permission::firstOrCreate(['name' => 'manage pos']);

        // Create Roles and Assign Permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $gudangRole = Role::firstOrCreate(['name' => 'gudang']);
        $gudangRole->givePermissionTo(['manage inventory', 'manage supplier']);

        $kasirRole = Role::firstOrCreate(['name' => 'kasir']);
        $kasirRole->givePermissionTo(['manage pos']);

        // Create Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@apotek.com'],
            ['name' => 'Admin Apotek', 'password' => Hash::make('password')]
        );
        $admin->syncRoles(['admin']);

        $gudang = User::firstOrCreate(
            ['email' => 'gudang@apotek.com'],
            ['name' => 'Staf Gudang', 'password' => Hash::make('password')]
        );
        $gudang->syncRoles(['gudang']);

        $kasir = User::firstOrCreate(
            ['email' => 'kasir@apotek.com'],
            ['name' => 'Staf Kasir', 'password' => Hash::make('password')]
        );
        $kasir->syncRoles(['kasir']);
    }
}
