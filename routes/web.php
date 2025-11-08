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
use App\Http\Controllers\SlipSubmissionController;
use App\Models\DepositRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

Route::get('/debug-wallet-access', function () {
    $user = auth()->user();
    
    $debugInfo = [
        'user_info' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'viewer_permissions' => $user->viewer_permissions,
        ],
        'permission_checks' => [
            'isViewer' => $user->isViewer(),
            'isAdmin' => $user->isAdmin(),
            'isSuperAdmin' => $user->isSuperAdmin(),
            'canViewWalletManagement' => $user->canViewWalletManagement(),
            'hasViewerPermission_wallet_management' => $user->hasViewerPermission('wallet_management'),
        ],
        'policy_checks' => [
            'can_create_wallet' => $user->can('create', App\Models\Wallet::class),
            'can_view_any_wallet' => $user->can('viewAny', App\Models\Wallet::class),
        ],
        'middleware_test' => [
            'viewer_permissions_middleware' => 'Testing...',
        ]
    ];
    
    return response()->json($debugInfo, 200, [], JSON_PRETTY_PRINT);
})->middleware('auth');

Route::get('/test-wallet-create-direct', function () {
    try {
        $user = auth()->user();
        
        // Test the same logic as in WalletController@create
        if (!$user->can('create', App\Models\Wallet::class)) {
            return response()->json([
                'error' => 'Authorization failed',
                'message' => 'User cannot create wallets according to policy'
            ], 403);
        }
        
        $users = App\Models\User::where('role', '!=', 'superadmin')
            ->where('id', '!=', auth()->id())
            ->whereDoesntHave('wallet', function($query) {
                $query->where('is_active', true);
            })
            ->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Access granted',
            'available_users_count' => $users->count(),
            'available_users' => $users->pluck('name', 'id')
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Exception occurred',
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
})->middleware(['auth', 'viewer.permissions:wallet_management', 'can:create,App\Models\Wallet']);

Route::get('/test-wallet-controller', function () {
    try {
        $controller = new App\Http\Controllers\WalletController(app(App\Services\WalletService::class));
        
        // Test if we can call the create method
        $response = $controller->create();
        
        return response()->json([
            'success' => true,
            'message' => 'Controller method executed successfully',
            'response_type' => get_class($response),
            'view_name' => $response->getName() ?? 'Unknown'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Controller method failed',
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
})->middleware(['auth', 'viewer.permissions:wallet_management', 'can:create,App\Models\Wallet']);

Route::get('/test-view-direct', function () {
    try {
        $users = App\Models\User::where('role', '!=', 'superadmin')
            ->where('id', '!=', auth()->id())
            ->whereDoesntHave('wallet', function($query) {
                $query->where('is_active', true);
            })
            ->get();
        
        return view('admin.wallets.create', compact('users'));
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'View rendering failed',
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
})->middleware('auth');

Route::get('/test-middleware-chain', function () {
    return 'Middleware chain test passed!';
})->middleware(['auth', 'viewer.permissions:wallet_management']);

Route::get('/test-users', [App\Http\Controllers\TestController::class, 'testUsers'])->middleware('auth');

Route::get('/test-restrictions', function() {
    return view('test-restrictions');
})->middleware('auth');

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

// Test route for single session enforcement
Route::get('/test-single-session', function() {
    if (!Auth::check()) {
        return redirect('/login');
    }
    
    $user = Auth::user();
    $currentSessionId = session()->getId();
    
    // Get session info
    $sessionInfo = [
        'user_id' => $user->id,
        'user_name' => $user->name,
        'user_email' => $user->email,
        'current_session_id' => $currentSessionId,
        'stored_session_id' => $user->session_id,
        'is_logged_in' => $user->is_logged_in,
        'session_match' => $user->session_id === $currentSessionId,
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent()
    ];
    
    // Check sessions in database
    $allSessions = DB::table('sessions')->where('user_id', $user->id)->get();
    $sessionInfo['total_sessions_in_db'] = $allSessions->count();
    
    return response()->json([
        'message' => 'Single Session Test',
        'session_info' => $sessionInfo,
        'all_user_sessions' => $allSessions->toArray()
    ]);
})->middleware('auth');

// Test route for time restrictions
Route::get('/test-time-restrictions', function() {
    if (!Auth::check()) {
        return redirect('/login');
    }
    
    $user = Auth::user();
    $userTimezone = $user->timezone ?? 'Asia/Karachi';
    $currentTime = now()->setTimezone($userTimezone);
    
    return response()->json([
        'message' => 'Time Restrictions Test',
        'user_info' => [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'role' => $user->role,
            'time_restriction_enabled' => $user->time_restriction_enabled,
            'login_start_time' => $user->login_start_time,
            'login_end_time' => $user->login_end_time,
            'timezone' => $user->timezone,
            'login_time_range' => $user->login_time_range,
            'can_login_at_current_time' => $user->canLoginAtCurrentTime(),
            'is_within_login_hours' => $user->isWithinLoginHours(),
            'current_time_in_user_timezone' => $currentTime->format('Y-m-d H:i:s T'),
            'current_time_formatted' => $currentTime->format('g:i A'),
        ]
    ]);
})->middleware('auth');

// Test route for multiple browser detection
Route::get('/test-multiple-browsers', function() {
    if (!Auth::check()) {
        return redirect('/login');
    }
    
    $user = Auth::user();
    $currentSessionId = session()->getId();
    
    // Get all sessions for this user
    $userSessions = DB::table('sessions')
        ->where('user_id', $user->id)
        ->get();
    
    return response()->json([
        'message' => 'Multiple Browser Test',
        'user_info' => [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'is_logged_in' => $user->is_logged_in,
            'stored_session_id' => $user->session_id,
            'current_session_id' => $currentSessionId,
            'session_matches' => $user->session_id === $currentSessionId,
            'total_sessions_count' => $userSessions->count(),
            'all_sessions' => $userSessions->map(function($session) use ($currentSessionId) {
                return [
                    'id' => $session->id,
                    'is_current' => $session->id === $currentSessionId,
                    'last_activity' => date('Y-m-d H:i:s', $session->last_activity),
                    'ip_address' => $session->ip_address,
                    'user_agent' => substr($session->user_agent, 0, 100) . '...'
                ];
            }),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ],
        'security_status' => [
            'single_session_enforced' => $userSessions->count() <= 1,
            'session_valid' => $user->session_id === $currentSessionId,
            'multiple_browsers_blocked' => $userSessions->count() <= 1 && $user->session_id === $currentSessionId
        ]
    ]);
})->middleware('auth');

Route::middleware(['auth', \App\Http\Middleware\GlobalCreditRestriction::class])->get('/summary', [App\Http\Controllers\SummaryController::class, 'index'])->name('summary');

Route::middleware(['auth', \App\Http\Middleware\TimeRestrictionMiddleware::class])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Your custom routes with global credit restriction using full class name
Route::middleware(['auth', 'verified', \App\Http\Middleware\TimeRestrictionMiddleware::class, \App\Http\Middleware\GlobalCreditRestriction::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Entry routes - Protected by viewer permissions
   Route::middleware(['viewer.permissions:manual_entries'])->group(function () {
    Route::get('/entries', [EntryController::class, 'index'])->name('entries.index');
    
    // Only non-viewers can create/delete entries
    Route::middleware(['check.role:superadmin,admin,user'])->group(function () {
        // SPECIFIC ROUTES FIRST
        Route::get('/entries/create', [EntryController::class, 'create'])->name('entries.create');
        Route::post('/entries', [EntryController::class, 'store'])->name('entries.store');
        Route::delete('/entries/{entry}', [EntryController::class, 'destroy'])->name('entries.destroy');
    });
    
    // PARAMETERIZED ROUTES LAST
    Route::get('/entries/{entry}', [EntryController::class, 'show'])->name('entries.show');
});
    
    // User management routes - Protected by viewer permissions
    Route::middleware(['check.role:superadmin,admin,viewer', 'viewer.permissions:user_management'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/management', [App\Http\Controllers\UserSessionController::class, 'index'])->name('users.management');
        Route::get('/users/sessions', [App\Http\Controllers\UserSessionController::class, 'index'])->name('users.sessions');
        Route::get('/users/sessions-simple', function() {
            $controller = new App\Http\Controllers\UserSessionController();
            $result = $controller->index();
            $data = $result->getData();
            return view('users.sessions-simple', $data);
        })->name('users.sessions.simple');
    });

    Route::middleware(['check.role:superadmin,admin'])->group(function () {
        // Only superadmin and admin can create/edit/delete users
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        
        // Viewer permissions management
        Route::post('/users/{user}/viewer-permissions', [UserController::class, 'updateViewerPermissions'])->name('users.viewer-permissions');
        
        // Enhanced User Management and Session Control (admin actions)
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
    
    // Wallet management routes - Available to all authenticated users (policy checks in controller)
    Route::get('/wallet/create', [WalletController::class, 'create'])->name('wallet.create');
    Route::post('/wallet', [WalletController::class, 'store'])->name('wallet.store');
    Route::get('/wallet/{wallet}/edit', [WalletController::class, 'edit'])->name('wallet.edit');
    Route::put('/wallet/{wallet}', [WalletController::class, 'update'])->name('wallet.update');
    Route::delete('/wallet/{wallet}', [WalletController::class, 'destroy'])->name('wallet.destroy');
    
    // Enhanced Credit Dashboard - Protected by viewer permissions
    Route::middleware(['viewer.permissions:wallet_management'])->group(function () {
        Route::get('/credits', [App\Http\Controllers\CreditDashboardController::class, 'index'])->name('credits.dashboard');
        Route::get('/credits/analytics', [App\Http\Controllers\CreditDashboardController::class, 'getAnalytics'])->name('credits.analytics');
        Route::get('/credits/alerts', [App\Http\Controllers\CreditDashboardController::class, 'getLowBalanceAlerts'])->name('credits.alerts');
        
        // Wallet dashboard (legacy)
        Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
        
        // Wallet details (users can view their own, admins can view all)
        Route::get('/wallet/{wallet}', [WalletController::class, 'show'])->name('wallet.show');
        
        // API routes for AJAX calls
        Route::prefix('api/wallet')->group(function () {
            Route::get('/balance', [WalletController::class, 'getBalance'])->name('api.wallet.balance');
            Route::get('/transactions', [WalletController::class, 'getTransactions'])->name('api.wallet.transactions');
        });
    });
    
    // Payment processing - Protected by viewer permissions
    Route::middleware(['viewer.permissions:wallet_management'])->group(function () {
        Route::post('/wallet/payment', [WalletController::class, 'processPayment'])->name('wallet.payment');
    });
    
    // Transaction refund (admin only)
    Route::post('/transaction/{transaction}/refund', [WalletController::class, 'refundTransaction'])
         ->name('transaction.refund')
         ->middleware('can:refund,transaction');
});

// HBL Konnect callback (no auth needed for webhook)
Route::post('/hbl/callback', [WalletController::class, 'hblCallback'])->name('hbl.callback');

// deposit
Route::middleware(['auth'])->group(function () {
    // User routes for deposit requests - Protected by viewer permissions
    Route::middleware(['viewer.permissions:wallet_management'])->group(function () {
        Route::get('/request-topup', [DepositRequestController::class, 'create'])->name('deposit-request.create');
        Route::post('/deposit-requests', [DepositRequestController::class, 'store'])->name('deposit-request.store');
        Route::get('/deposit-request/{depositRequest}/success', [DepositRequestController::class, 'success'])->name('deposit-request.success');
        Route::get('/api/my-deposit-requests', [DepositRequestController::class, 'getUserRequests'])->name('api.deposit-requests.user');
        
        // Slip submission routes
        Route::get('/submit-slip', [SlipSubmissionController::class, 'create'])->name('slip-submission.create');
        Route::post('/slip-submissions', [SlipSubmissionController::class, 'store'])->name('slip-submission.store');
        Route::get('/slip-submission/{slipSubmission}/success', [SlipSubmissionController::class, 'success'])->name('slip-submission.success');
        Route::get('/my-slip-submissions', [SlipSubmissionController::class, 'userIndex'])->name('slip-submissions.index');
        Route::get('/api/my-slip-submissions', [SlipSubmissionController::class, 'getUserSubmissions'])->name('api.slip-submissions.user');
    });
    
    // User slip image route (separate from wallet management permissions)
    Route::middleware(['auth'])->group(function () {
        Route::get('/user/slip-submissions/{slipSubmission}/image', [SlipSubmissionController::class, 'getUserSlipImage'])->name('user.slip-submissions.image');
    });
});

// Admin routes (admin authentication required)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Admin routes for deposit requests
    Route::get('/deposit-requests', [DepositRequestController::class, 'adminIndex'])->name('admin.deposit-requests');
    Route::get('/deposit-requests/{depositRequest}', [DepositRequestController::class, 'adminShow'])->name('admin.deposit-requests.show');
    Route::post('/deposit-requests/{depositRequest}/review', [DepositRequestController::class, 'adminReview'])->name('admin.deposit-requests.review');
    Route::get('/deposit-requests/{depositRequest}/success', [DepositRequestController::class, 'adminSuccess'])->name('admin.deposit-request.success');
    Route::get('/deposit-requests/{depositRequest}/slip', [DepositRequestController::class, 'getDepositSlip'])->name('admin.deposit-requests.slip');
    
    // Admin routes for slip submissions
    Route::get('/slip-submissions', [SlipSubmissionController::class, 'adminIndex'])->name('admin.slip-submissions');
    Route::get('/slip-submissions/{slipSubmission}', [SlipSubmissionController::class, 'adminShow'])->name('admin.slip-submissions.show');
    Route::get('/slip-submissions/{slipSubmission}/review', [SlipSubmissionController::class, 'showReview'])->name('admin.slip-submissions.review.show');
    Route::post('/slip-submissions/{slipSubmission}/review', [SlipSubmissionController::class, 'adminReview'])->name('admin.slip-submissions.review');
    Route::get('/slip-submissions/{slipSubmission}/image', [SlipSubmissionController::class, 'getSlipImage'])->name('admin.slip-submissions.image');
});

// HBL Konnect routes with global credit restriction and viewer permissions
Route::middleware(['auth', \App\Http\Middleware\GlobalCreditRestriction::class, 'viewer.permissions:hbl_entries'])->prefix('hbl-konnect')->name('hbl-konnect.')->group(function () {
    Route::get('/', [HblKonnectController::class, 'index'])->name('index');
    Route::post('/get-rider-details', [HblKonnectController::class, 'getRiderDetails'])->name('get-rider-details');
    Route::post('/deduct-amount', [HblKonnectController::class, 'deductAmount'])->name('deduct-amount');
    Route::get('/transaction/{id}', [HblKonnectController::class, 'getTransaction'])->name('transaction');
    Route::get('/transaction/{id}/details', [HblKonnectController::class, 'showTransaction'])->name('transaction.show');
    Route::get('/transaction/{id}/receipt', [HblKonnectController::class, 'printReceipt'])->name('transaction.receipt');
    Route::get('/transaction/{id}/pdf', [HblKonnectController::class, 'downloadPDF'])->name('transaction.pdf');
    Route::get('/export', [HblKonnectController::class, 'export'])->name('export');
});

// Legacy HBL routes (for backward compatibility) with viewer permissions
Route::middleware(['auth', \App\Http\Middleware\GlobalCreditRestriction::class, 'viewer.permissions:hbl_entries'])->prefix('hbl')->name('hbl.')->group(function () {
    Route::get('/', [HblKonnectController::class, 'index'])->name('index');
    Route::post('/get-rider', [HblKonnectController::class, 'getRiderDetails'])->name('get-rider');
    Route::post('/deduct-amount', [HblKonnectController::class, 'deductAmount'])->name('deduct-amount');
    Route::get('/export', [HblKonnectController::class, 'export'])->name('export');
    Route::post('/rider-history', [HblKonnectController::class, 'getRiderHistory'])->name('rider-history');
    Route::get('/get-balance', [HblKonnectController::class, 'getBalance'])->name('get-balance');
    Route::post('/check-status', [HblKonnectController::class, 'checkStatus'])->name('check-status');
    Route::delete('/transaction/{id}', [HblKonnectController::class, 'deleteTransaction'])->name('transaction.delete');
});

// Ledger routes for deposit requests
Route::middleware(['auth'])->prefix('ledger')->name('ledger.')->group(function () {
    Route::get('/', [App\Http\Controllers\LedgerController::class, 'index'])->name('index');
    Route::get('/export', [App\Http\Controllers\LedgerController::class, 'export'])->name('export');
    Route::get('/request-details/{depositRequest}', [App\Http\Controllers\LedgerController::class, 'show'])->name('request-details');
    Route::get('/slip-image/{depositRequest}', [App\Http\Controllers\LedgerController::class, 'slipImage'])->name('slip-image');
    Route::get('/review/{depositRequest}', [App\Http\Controllers\LedgerController::class, 'review'])->name('review');
    Route::post('/review/{depositRequest}', [App\Http\Controllers\LedgerController::class, 'processReview'])->name('review.process');
    Route::get('/deposit-slip/{depositRequest}', [App\Http\Controllers\LedgerController::class, 'getDepositSlip'])->name('deposit-slip');
    Route::get('/{depositRequest}', [App\Http\Controllers\LedgerController::class, 'show'])->name('show');
});

require __DIR__.'/auth.php';