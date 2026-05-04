<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Permission (Izin)
        Permission::firstOrCreate(['name' => 'view electronics']);
        Permission::firstOrCreate(['name' => 'create electronics']);
        Permission::firstOrCreate(['name' => 'edit electronics']);
        Permission::firstOrCreate(['name' => 'delete electronics']);

        // 2. Buat Role dan Berikan Permission

        // Manager: Bisa melakukan CRUD (Create, Read, Update, Delete)
        $managerRole = Role::firstOrCreate(['name' => 'Manager']);
        $managerRole->givePermissionTo(Permission::all());

        // Staff: Hanya bisa Read (melihat list) dan Update (ubah stok saja)
        $staffRole = Role::firstOrCreate(['name' => 'Staff']);
        $staffRole->givePermissionTo(['view electronics', 'edit electronics']);

        // 3. Buat User dan Hubungkan dengan Role

        // User Manager
        $manager = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name'     => 'Manager User',
                'password' => Hash::make('password'),
            ]
        );
        $manager->assignRole($managerRole);

        // User Staff
        $staff = User::firstOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name'     => 'Staff User',
                'password' => Hash::make('password'),
            ]
        );
        $staff->assignRole($staffRole);
    }
}