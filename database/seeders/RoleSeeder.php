<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // =====================================================
        // RESET CACHE SPATIE
        // =====================================================
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();





        // =====================================================
        // CREATE ROLE
        // =====================================================
        Role::firstOrCreate([
            'name' => 'admin'
        ]);

        Role::firstOrCreate([
            'name' => 'manager'
        ]);

        Role::firstOrCreate([
            'name' => 'pegawai'
        ]);






        // =====================================================
        // ADMIN
        // =====================================================
        $admin = User::firstOrCreate(

            [
                'email' => 'admin@gmail.com'
            ],

            [
                'name' => 'Administrator',

                'password' => Hash::make(
                    'password'
                )
            ]
        );



        if (!$admin->hasRole('admin')) {

            $admin->assignRole('admin');
        }






        // =====================================================
        // MANAGER
        // =====================================================
        $manager = User::firstOrCreate(

            [
                'email' => 'manager@gmail.com'
            ],

            [
                'name' => 'Manager',

                'password' => Hash::make(
                    'password'
                )
            ]
        );



        if (!$manager->hasRole('manager')) {

            $manager->assignRole('manager');
        }






        // =====================================================
        // PEGAWAI
        // =====================================================
        $pegawai = User::firstOrCreate(

            [
                'email' => 'pegawai@gmail.com'
            ],

            [
                'name' => 'Pegawai',

                'password' => Hash::make(
                    'password'
                )
            ]
        );



        if (!$pegawai->hasRole('pegawai')) {

            $pegawai->assignRole('pegawai');
        }






        // =====================================================
        // DATA KARYAWAN MANAGER
        // =====================================================
        Karyawan::firstOrCreate(

            [
                'user_id' => $manager->id
            ],

            [
                'jabatan' => 'Manager'
            ]
        );






        // =====================================================
        // DATA KARYAWAN PEGAWAI
        // =====================================================
        Karyawan::firstOrCreate(

            [
                'user_id' => $pegawai->id
            ],

            [
                'jabatan' => 'Pegawai'
            ]
        );
    }
}
