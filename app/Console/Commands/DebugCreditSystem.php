<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class DebugCreditSystem extends Command
{
    protected $signature = 'debug:credits {email?}';
    protected $description = 'Debug credit system for a user';

    public function handle()
    {
        $email = $this->argument('email') ?? 'testuser@example.com';
        
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User with email {$email} not found");
            return;
        }
        
        $this->info("=== Credit System Debug ===");
        $this->info("User: {$user->name} ({$user->email})");
        $this->info("Role: {$user->role}");
        $this->info("Is Admin: " . ($user->isAdmin() ? 'YES' : 'NO'));
        $this->info("Is Super Admin: " . ($user->isSuperAdmin() ? 'YES' : 'NO'));
        
        $wallet = $user->wallet;
        if ($wallet) {
            $this->info("=== Wallet Info ===");
            $this->info("Assigned: PKR " . number_format($wallet->assigned_amount, 2));
            $this->info("Spent: PKR " . number_format($wallet->spent_amount, 2));
            $this->info("Remaining: PKR " . number_format($wallet->remaining_amount, 2));
            $this->info("Active: " . ($wallet->is_active ? 'YES' : 'NO'));
        } else {
            $this->error("No wallet found for this user");
        }
        
        $this->info("=== Credit Costs ===");
        $middleware = new \App\Http\Middleware\GlobalCreditRestriction();
        $reflection = new \ReflectionClass($middleware);
        $property = $reflection->getProperty('operationCosts');
        $property->setAccessible(true);
        $costs = $property->getValue($middleware);
        
        $this->info("Form Entry (entries.store): PKR " . ($costs['entries.store'] ?? 'Not defined'));
        $this->info("HBL Transaction (hbl-konnect.deduct-amount): PKR " . ($costs['hbl-konnect.deduct-amount'] ?? 'Not defined'));
        
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            $this->warn("⚠️  WARNING: This user is an admin and will bypass ALL credit restrictions!");
            $this->warn("   Use a regular user (role = 'user') to test credit deductions.");
        }
    }
}