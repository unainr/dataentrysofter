<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Hash;

class CreditTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a test user with credits for testing the credit system
        $testUser = User::firstOrCreate(
            ['email' => 'testuser@example.com'],
            [
                'name' => 'Test User (With Credits)',
                'password' => Hash::make('password'),
                'role' => 'user',
                'created_by' => 1, // Super admin ID
                'email_verified_at' => now(),
            ]
        );

        // Create wallet with credits for the test user
        $wallet = Wallet::firstOrCreate(
            ['user_id' => $testUser->id],
            [
                'assigned_amount' => 1000.00,
                'spent_amount' => 0.00,
                'remaining_amount' => 1000.00,
                'is_active' => true,
                'assigned_by' => 1, // Super admin ID
                'assigned_at' => now(),
            ]
        );

        $this->command->info('✅ Test user created with PKR 1000 credits:');
        $this->command->info('   Email: testuser@example.com');
        $this->command->info('   Password: password');
        $this->command->info('   Credits: PKR 1000');
        $this->command->info('');
        $this->command->info('🎯 Use this account to test credit deductions for:');
        $this->command->info('   - Form entries (PKR 10 each)');
        $this->command->info('   - HBL transactions (1% of amount)');
    }
}