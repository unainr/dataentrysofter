<?php
// Simple debug script to check credit system
// Run this from browser: /debug_credit_system.php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

// Check if user is logged in
if (auth()->check()) {
    $user = auth()->user();
    $wallet = $user->wallet;
    
    echo "<h2>Credit System Debug</h2>";
    echo "<h3>User Information:</h3>";
    echo "ID: " . $user->id . "<br>";
    echo "Name: " . $user->name . "<br>";
    echo "Email: " . $user->email . "<br>";
    echo "Role: " . $user->role . "<br>";
    echo "Is Admin: " . ($user->isAdmin() ? 'YES' : 'NO') . "<br>";
    echo "Is Super Admin: " . ($user->isSuperAdmin() ? 'YES' : 'NO') . "<br>";
    
    echo "<h3>Wallet Information:</h3>";
    if ($wallet) {
        echo "Wallet ID: " . $wallet->id . "<br>";
        echo "Assigned Amount: PKR " . number_format($wallet->assigned_amount, 2) . "<br>";
        echo "Spent Amount: PKR " . number_format($wallet->spent_amount, 2) . "<br>";
        echo "Remaining Amount: PKR " . number_format($wallet->remaining_amount, 2) . "<br>";
        echo "Is Active: " . ($wallet->is_active ? 'YES' : 'NO') . "<br>";
    } else {
        echo "No wallet found<br>";
    }
    
    echo "<h3>Credit Costs:</h3>";
    $middleware = new \App\Http\Middleware\GlobalCreditRestriction();
    $reflection = new ReflectionClass($middleware);
    $property = $reflection->getProperty('operationCosts');
    $property->setAccessible(true);
    $costs = $property->getValue($middleware);
    
    echo "entries.store cost: PKR " . ($costs['entries.store'] ?? 'Not defined') . "<br>";
    echo "hbl-konnect.deduct-amount cost: PKR " . ($costs['hbl-konnect.deduct-amount'] ?? 'Not defined') . "<br>";
    
} else {
    echo "<h2>Not logged in</h2>";
    echo "<a href='/login'>Login</a>";
}
?>