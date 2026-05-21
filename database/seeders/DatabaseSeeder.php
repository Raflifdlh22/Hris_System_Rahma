<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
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
        // CREATE ADMIN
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





        // =====================================================
        // ASSIGN ROLE ADMIN
        // =====================================================
        if (!$admin->hasRole('admin')) {

            $admin->assignRole('admin');
        }






        // =====================================================
        // CREATE MANAGER DEMO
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
        // CREATE PEGAWAI DEMO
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
    }
}
