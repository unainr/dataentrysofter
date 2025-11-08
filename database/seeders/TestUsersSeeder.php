<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create SuperAdmin if doesn't exist
        if (!User::where('role', 'superadmin')->exists()) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'superadmin@example.com',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
                'created_by' => null,
                'is_logged_in' => false,
                'session_id' => null,
            ]);
        }

        // Create Admin 1 if doesn't exist
        $superadmin = User::where('role', 'superadmin')->first();
        if (!User::where('email', 'admin1@example.com')->exists()) {
            $admin1 = User::create([
                'name' => 'Admin One',
                'email' => 'admin1@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'created_by' => $superadmin->id,
                'is_logged_in' => false,
                'session_id' => null,
            ]);

            // Create users for Admin 1
            User::create([
                'name' => 'User One',
                'email' => 'user1@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'created_by' => $admin1->id,
                'is_logged_in' => false,
                'session_id' => null,
            ]);

            User::create([
                'name' => 'User Two',
                'email' => 'user2@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'created_by' => $admin1->id,
                'is_logged_in' => false,
                'session_id' => null,
            ]);
        }

        // Create Admin 2 if doesn't exist
        if (!User::where('email', 'admin2@example.com')->exists()) {
            $admin2 = User::create([
                'name' => 'Admin Two',
                'email' => 'admin2@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'created_by' => $superadmin->id,
                'is_logged_in' => false,
                'session_id' => null,
            ]);

            // Create users for Admin 2
            User::create([
                'name' => 'User Three',
                'email' => 'user3@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'created_by' => $admin2->id,
                'is_logged_in' => true, // This user is online
                'session_id' => 'test_session_123',
            ]);

            User::create([
                'name' => 'User Four',
                'email' => 'user4@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'created_by' => $admin2->id,
                'is_logged_in' => false,
                'session_id' => null,
            ]);
        }
    }
}