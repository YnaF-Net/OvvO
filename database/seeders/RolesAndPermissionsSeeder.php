<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $adminRole = Role::create(['name' => 'Administrator']);
        $foRole = Role::create(['name' => 'Front Office']);
        $hkRole = Role::create(['name' => 'Housekeeping']);
        $fnbRole = Role::create(['name' => 'FnB']);

        $admin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@OvvO.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole($adminRole);

        $fo = User::factory()->create([
            'name' => 'Front Office Staff',
            'email' => 'fo@OvvO.com',
            'password' => bcrypt('password'),
        ]);
        $fo->assignRole($foRole);

        $hk = User::factory()->create([
            'name' => 'Housekeeping Staff',
            'email' => 'hk@OvvO.com',
            'password' => bcrypt('password'),
        ]);
        $hk->assignRole($hkRole);

        $fnb = User::factory()->create([
            'name' => 'FnB Staff',
            'email' => 'fnb@OvvO.com',
            'password' => bcrypt('password'),
        ]);
        $fnb->assignRole($fnbRole);
    }
}
