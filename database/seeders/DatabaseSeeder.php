<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'email_verified_at' => now(),
            ]
        );

        // Create sample companies
        $companies = [
            ['name' => 'KRAVE MART', 'code' => 'KM'],
            ['name' => 'Makeup City', 'code' => 'MC'],
            ['name' => 'PRIMA AGENCIES PVT DALDA', 'code' => 'PAPD'],
            ['name' => 'Jazz Cash', 'code' => 'JC'],
            ['name' => 'Easy Paisa', 'code' => 'EP'],
            ['name' => "Domino's Bahadurabad", 'code' => 'DB'],
            ['name' => "Domino's Saddar", 'code' => 'DS'],
            ['name' => 'KE NEW CONNECTION', 'code' => 'KNC'],
            ['name' => 'FMFB', 'code' => 'FMFB'],
            ['name' => 'PTCL', 'code' => 'PTCL'],
        ];

        foreach ($companies as $company) {
            Company::firstOrCreate(
                ['code' => $company['code']],
                $company
            );
        }

        // Create sample admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'created_by' => $superAdmin->id,
                'email_verified_at' => now(),
            ]
        );

        // Create sample regular user
        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'created_by' => $admin->id,
                'email_verified_at' => now(),
            ]
        );

        // Create sample viewer user with permissions
       
    }
}