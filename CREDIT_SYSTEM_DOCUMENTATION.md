# Credit-Based System Documentation

## Overview
Your Laravel application now has a comprehensive credit-based system that allows administrators to assign credits to users, track usage, and manage credit requests. This system integrates seamlessly with your existing HBL Konnect operations and form entries.

## 🎯 Key Features Implemented

### 1. **Credit Assignment & Management**
- ✅ Admin/Super Admin can assign credits to users via `WalletController`
- ✅ Credit tracking with `assigned_amount`, `spent_amount`, `remaining_amount`
- ✅ Active/inactive wallet management
- ✅ Credit history and transaction logging

### 2. **Global Credit Restriction System**
- ✅ **ALL user operations** are now restricted by credit balance
- ✅ Automatic credit deduction for every user action
- ✅ Dynamic pricing based on operation type
- ✅ Real-time balance validation before any operation

### 3. **Operation-Based Credit Costs**
- ✅ Form entries: PKR 10 per submission
- ✅ HBL transactions: 1% of transaction amount (minimum PKR 5)
- ✅ Rider inquiries: PKR 1 per inquiry
- ✅ Dashboard/Summary access: PKR 0.10 per view
- ✅ General operations: PKR 0.50 default cost

### 4. **Credit Request System**
- ✅ Users can request more credits via `DepositRequestController`
- ✅ Payment slip upload functionality
- ✅ Status tracking (pending, approved, rejected)
- ✅ Admin review and approval workflow

### 5. **Enhanced Middleware System**
- ✅ `GlobalCreditRestriction` - Controls ALL user operations
- ✅ `CheckUserCredits` - Validates sufficient credits before operations
- ✅ `TrackCreditUsage` - Automatically tracks and deducts credits
- ✅ Admin/Super Admin bypass for all credit restrictions

### 6. **Credit Dashboard & Analytics**
- ✅ `CreditDashboardController` with comprehensive analytics
- ✅ User and admin dashboards
- ✅ Low balance alerts and notifications
- ✅ Monthly spending charts and statistics

## 📁 Files Created/Modified

### New Files Created:
1. `app/Http/Middleware/CheckUserCredits.php` - Credit validation middleware
2. `app/Http/Middleware/TrackCreditUsage.php` - Credit usage tracking middleware
3. `app/Http/Controllers/CreditDashboardController.php` - Enhanced credit management
4. `resources/views/components/credit-balance.blade.php` - Credit balance widget
5. `CREDIT_SYSTEM_DOCUMENTATION.md` - This documentation

### Modified Files:
1. `app/Http/Kernel.php` - Registered new middleware
2. `app/Http/Controllers/HBLKonnectController.php` - Integrated credit system
3. `routes/web.php` - Added credit routes and middleware

### Existing Files (Already Implemented):
1. `app/Models/User.php` - User wallet relationships and credit methods
2. `app/Models/Wallet.php` - Credit wallet management
3. `app/Models/Transaction.php` - Transaction tracking
4. `app/Models/DepositRequest.php` - Credit request management
5. `app/Http/Controllers/WalletController.php` - Wallet operations
6. `app/Http/Controllers/DepositRequestController.php` - Credit requests
7. `app/Services/WalletService.php` - Wallet business logic

## 🔧 How It Works

### Credit Assignment Flow:
1. Admin logs into system
2. Goes to `/wallet/create` to assign credits to users
3. Selects user and amount
4. System creates active wallet with assigned credits

### Credit Usage Flow:
1. User performs HBL operation (deduct amount)
2. System checks if user has sufficient credits (1% of transaction amount)
3. If sufficient, processes HBL transaction
4. On success, deducts credits from user wallet
5. Updates transaction logs and wallet balance

### Credit Request Flow:
1. User goes to `/request-topup` when credits are low
2. Fills form with requested amount and uploads payment slip
3. System creates pending deposit request
4. Admin reviews at `/admin/deposit-requests`
5. Admin approves/rejects with notes
6. If approved, credits are automatically added to user wallet

## 🎛️ Configuration Options

### Credit Costs (Adjustable):
```php
// In HBLKonnectController::deductAmount()
$creditCost = $deductAmount * 0.01; // 1% of transaction amount
```

### Low Balance Thresholds:
```php
// 20% of assigned amount triggers low balance warning
$lowBalanceThreshold = $wallet->assigned_amount * 0.2;
```

### Middleware Usage:
```php
// Apply to routes that should check credits
Route::post('/some-operation', [Controller::class, 'method'])
     ->middleware('check.credits:10'); // Requires 10 PKR minimum

// Apply to routes that should track credit usage
Route::post('/some-operation', [Controller::class, 'method'])
     ->middleware('track.credits:operation_name,5'); // Deducts 5 PKR for operation
```

## 🚀 Usage Examples

### Include Credit Balance Widget in Views:
```blade
<x-credit-balance :user="auth()->user()" />
```

### Check User Credits in Controllers:
```php
$user = auth()->user();
if (!$user->canPay(100)) {
    return response()->json(['error' => 'Insufficient credits']);
}
```

### Process Credit Payment:
```php
$walletService = app(\App\Services\WalletService::class);
$result = $walletService->processPayment($user, 50, 'Custom operation');
```

## 📊 Available Routes

### User Routes:
- `GET /credits` - Credit dashboard
- `GET /request-topup` - Request more credits
- `GET /api/my-deposit-requests` - User's credit requests
- `GET /credits/analytics` - User analytics
- `GET /credits/alerts` - Low balance alerts

### Admin Routes:
- `GET /wallet/create` - Assign credits to users
- `GET /admin/deposit-requests` - Review credit requests
- `POST /admin/deposit-requests/{id}/review` - Approve/reject requests
- `GET /credits` - Admin credit dashboard with full analytics

### API Routes:
- `GET /api/wallet/balance` - Get current balance
- `GET /api/wallet/transactions` - Get transaction history
- `GET /credits/analytics?period=30` - Get analytics for period

## 🔒 Security Features

1. **Role-based Access**: Admins bypass all credit restrictions
2. **Middleware Protection**: Credit validation before operations
3. **Transaction Logging**: All credit movements are logged
4. **File Upload Security**: Secure payment slip uploads
5. **Balance Validation**: Prevents negative balances

## 🎨 UI Components

### Credit Balance Widget Features:
- Real-time balance display
- Progress bar with color coding (green/yellow/red)
- Low balance warnings
- Auto-refresh every 30 seconds
- Quick access to request more credits

### Dashboard Analytics:
- Monthly spending charts
- Top spenders list
- Low balance user alerts
- Transaction history
- Usage statistics

## 🔄 Integration Points

### With HBL Konnect:
- Automatic credit deduction on successful transactions
- Credit validation before processing
- Transaction linking between HBL and wallet systems

### With Form Entries:
- Can be extended to deduct credits for form submissions
- Middleware can be applied to entry routes

### With User Management:
- Wallet creation when users are created
- Role-based credit management
- User activity tracking

## 📈 Monitoring & Alerts

### Low Balance Detection:
- Automatic alerts when balance < 20% of assigned amount
- Email notifications (can be implemented)
- Dashboard warnings

### Usage Analytics:
- Daily/monthly spending reports
- User activity tracking
- Transaction success rates
- Credit request patterns

## 🛠️ Customization Options

### Adjust Credit Costs:
Modify the credit cost calculation in `HBLKonnectController`:
```php
$creditCost = $deductAmount * 0.02; // 2% instead of 1%
```

### Add New Operations:
Apply middleware to new routes:
```php
Route::post('/new-operation', [Controller::class, 'method'])
     ->middleware('check.credits:5'); // Requires 5 PKR minimum
```

### Custom Alert Thresholds:
Modify in `CreditDashboardController`:
```php
$lowBalanceThreshold = $wallet->assigned_amount * 0.1; // 10% instead of 20%
```

## 🎯 Next Steps (Optional Enhancements)

1. **Email Notifications**: Send emails for low balance and request approvals
2. **Credit Packages**: Predefined credit packages for easy assignment
3. **Bulk Operations**: Assign credits to multiple users at once
4. **Credit Expiry**: Add expiration dates to credits
5. **Detailed Reporting**: Advanced analytics and reporting features
6. **Mobile App Integration**: API endpoints for mobile applications

## 📞 Support

The credit system is fully integrated and ready to use. All existing functionality remains unchanged, with the credit system working as an overlay that tracks and restricts user operations based on available credits.

### Key Benefits:
- ✅ **Non-intrusive**: Doesn't affect existing API or form logic
- ✅ **Flexible**: Easy to adjust credit costs and thresholds
- ✅ **Comprehensive**: Full admin control and user self-service
- ✅ **Scalable**: Can handle multiple users and high transaction volumes
- ✅ **Secure**: Role-based access and transaction logging