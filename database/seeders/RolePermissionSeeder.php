<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // reset cache permission
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ======================
        // PERMISSIONS
        // ======================
        $kelola = Permission::firstOrCreate(['name' => 'kelola karyawan']);
        $lihat = Permission::firstOrCreate(['name' => 'lihat cuti']);
        $approve = Permission::firstOrCreate(['name' => 'approve cuti']);
        $ajukan = Permission::firstOrCreate(['name' => 'ajukan cuti']);

        // ======================
        // ROLES
        // ======================
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $hrd = Role::firstOrCreate(['name' => 'hrd']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $pegawai = Role::firstOrCreate(['name' => 'pegawai']);

        // ======================
        // ASSIGN PERMISSION
        // ======================
        $admin->syncPermissions(Permission::all());

        $hrd->syncPermissions([$kelola, $lihat]);

        $manager->syncPermissions([$approve, $lihat]);

        $pegawai->syncPermissions([$ajukan]);
    }
}
