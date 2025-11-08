<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CompanyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HBLKonnectController;

use App\Http\Controllers\WalletController;

use App\Http\Controllers\DepositRequestController;
use App\Models\DepositRequest;

Route::get('/middleware-test', function () {
    return 'Middleware exists and autoloading works.';
})->middleware(['auth', 'check.role:admin']);

Route::get('/credit-test', function () {
    return 'Credit middleware is working! User: ' . auth()->user()->name;
})->middleware(['auth', \App\Http\Middleware\GlobalCreditRestriction::class]);

Route::get('/', function () {
    return redirect('/summary');
});

Route::get('/debug', function () {
    return view('debug');
})->middleware('auth');

Route::get('/test-users', [App\Http\Controllers\TestController::class, 'testUsers'])->middleware('auth');

Route::get('/test-sessions', function() {
    $user = Auth::user();
    $users = \App\Models\User::with('creator')->orderBy('role', 'desc')->orderBy('name')->get();
    $stats = [
        'total_users' => \App\Models\User::count(),
        'online_users' => \App\Models\User::where('is_logged_in', true)->count(),
        'admins' => \App\Models\User::where('role', 'admin')->count(),
        'regular_users' => \App\Models\User::where('role', 'user')->count(),
    ];
    
    return view('users.sessions', compact('users', 'stats'));
})->middleware('auth');


Route::middleware(['auth', \App\Http\Middleware\GlobalCreditRestriction::class])->get('/summary', [App\Http\Controllers\SummaryController::class, 'index'])->name('summary');

Route::middleware(['auth', 'session.validity.simple'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Your custom routes with global credit restriction using SIMPLE session validation
Route::middleware(['auth', 'verified', 'session.validity.simple', \App\Http\Middleware\GlobalCreditRestriction::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('entries', EntryController::class)->except(['show', 'edit', 'update']);
    
    Route::middleware(['check.role:superadmin,admin'])->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'edit', 'update']);
        
        // Enhanced User Management and Session Control
        Route::get('/users/management', [App\Http\Controllers\UserSessionController::class, 'index'])->name('users.management');
        Route::get('/users/sessions', [App\Http\Controllers\UserSessionController::class, 'index'])->name('users.sessions');
        Route::get('/users/sessions-simple', function() {
            $controller = new App\Http\Controllers\UserSessionController();
            $result = $controller->index();
            $data = $result->getData();
            return view('users.sessions-simple', $data);
        })->name('users.sessions.simple');
        Route::post('/users/{id}/logout', [App\Http\Controllers\UserSessionController::class, 'logout'])->name('users.logout');
        Route::get('/users/{id}/password', [App\Http\Controllers\UserSessionController::class, 'showPasswordForm'])->name('users.password.form');
        Route::post('/users/{id}/password', [App\Http\Controllers\UserSessionController::class, 'updatePassword'])->name('users.password.update');
    });
    
    // Superadmin only routes
    Route::middleware(['check.role:superadmin'])->group(function () {
        Route::get('/users/{id}/reassign', [App\Http\Controllers\UserSessionController::class, 'showReassignForm'])->name('users.reassign.form');
        Route::post('/users/{id}/reassign', [App\Http\Controllers\UserSessionController::class, 'reassignUsers'])->name('users.reassign');
        Route::post('/users/{id}/promote', [App\Http\Controllers\UserSessionController::class, 'promoteToAdmin'])->name('users.promote');
        Route::post('/users/{id}/demote', [App\Http\Controllers\UserSessionController::class, 'demoteToUser'])->name('users.demote');
        Route::delete('/users/{id}/delete-admin', [App\Http\Controllers\UserSessionController::class, 'deleteAdmin'])->name('users.delete.admin');
        Route::resource('companies', CompanyController::class)->except(['show', 'edit', 'update']);
    });
});


// CREDIT MANAGEMENT ROUTES
Route::middleware(['auth'])->group(function () {
    
    // Enhanced Credit Dashboard
    Route::get('/credits', [App\Http\Controllers\CreditDashboardController::class, 'index'])->name('credits.dashboard');
    Route::get('/credits/analytics', [App\Http\Controllers\CreditDashboardController::class, 'getAnalytics'])->name('credits.analytics');
    Route::get('/credits/alerts', [App\Http\Controllers\CreditDashboardController::class, 'getLowBalanceAlerts'])->name('credits.alerts');
    
    // Wallet dashboard (legacy)
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    
    // Admin only routes
    Route::middleware(['can:create,App\Models\Wallet'])->group(function () {
        Route::get('/wallet/create', [WalletController::class, 'create'])->name('wallet.create');
        Route::post('/wallet', [WalletController::class, 'store'])->name('wallet.store');
        Route::get('/wallet/{wallet}/edit', [WalletController::class, 'edit'])->name('wallet.edit');
        Route::put('/wallet/{wallet}', [WalletController::class, 'update'])->name('wallet.update');
        Route::delete('/wallet/{wallet}', [WalletController::class, 'destroy'])->name('wallet.destroy');
    });
    
    // Wallet details (users can view their own, admins can view all)
    Route::get('/wallet/{wallet}', [WalletController::class, 'show'])->name('wallet.show');
    
    // Payment processing
    Route::post('/wallet/payment', [WalletController::class, 'processPayment'])->name('wallet.payment');
    
    // Transaction refund (admin only)
    Route::post('/transaction/{transaction}/refund', [WalletController::class, 'refundTransaction'])
         ->name('transaction.refund')
         ->middleware('can:refund,transaction');
    
    // API routes for AJAX calls
    Route::prefix('api/wallet')->group(function () {
        Route::get('/balance', [WalletController::class, 'getBalance'])->name('api.wallet.balance');
        Route::get('/transactions', [WalletController::class, 'getTransactions'])->name('api.wallet.transactions');
    });
});

// HBL Konnect callback (no auth needed for webhook)
Route::post('/hbl/callback', [WalletController::class, 'hblCallback'])->name('hbl.callback');
// deposit
Route::middleware(['auth'])->group(function () {
    // User routes for deposit requests
    Route::get('/request-topup', [DepositRequestController::class, 'create'])->name('deposit-request.create');
    Route::post('/deposit-requests', [DepositRequestController::class, 'store'])->name('deposit-request.store');
    Route::get('/api/my-deposit-requests', [DepositRequestController::class, 'getUserRequests'])->name('api.deposit-requests.user');
});

// Admin routes (admin authentication required)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Admin routes for deposit requests
    Route::get('/deposit-requests', [DepositRequestController::class, 'adminIndex'])->name('admin.deposit-requests');
    Route::get('/deposit-requests/{depositRequest}', [DepositRequestController::class, 'adminShow'])->name('admin.deposit-requests.show');
    Route::post('/deposit-requests/{depositRequest}/review', [DepositRequestController::class, 'adminReview'])->name('admin.deposit-requests.review');
    Route::get('/deposit-requests/{depositRequest}/slip', [DepositRequestController::class, 'getDepositSlip'))->name('admin.deposit-requests.slip');
    // Removed duplicate route: Route::post('/deposit-requests', [DepositRequestController::class, 'store'])...
});



// HBL Konnect routes with global credit restriction using full class name
Route::middleware(['auth', \App\Http\Middleware\GlobalCreditRestriction::class])->prefix('hbl-konnect')->name('hbl-konnect.')->group(function () {
    Route::get('/', [HblKonnectController::class, 'index'])->name('index');
    Route::post('/get-rider-details', [HblKonnectController::class, 'getRiderDetails'])->name('get-rider-details');
    Route::post('/deduct-amount', [HblKonnectController::class, 'deductAmount'])->name('deduct-amount');
    Route::get('/transaction/{id}', [HblKonnectController::class, 'getTransaction'])->name('transaction');
});
require __DIR__.'/auth.php';