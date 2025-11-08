# ✅ Both Entry Types Should Deduct Credits

## 🎯 **Current Configuration Analysis**

Based on your routes and middleware setup, **BOTH** entry types should be deducting credits:

### **✅ Normal Form Entries (`entries.store`):**
- **Route**: `POST /entries` 
- **Middleware**: `\App\Http\Middleware\GlobalCreditRestriction::class` ✅ Applied
- **Cost**: `PKR 10.00` (defined in `operationCosts['entries.store']`)
- **Should deduct**: ✅ YES

### **✅ HBL Entries (`hbl-konnect.deduct-amount`):**
- **Route**: `POST /hbl-konnect/deduct-amount`
- **Middleware**: `\App\Http\Middleware\GlobalCreditRestriction::class` ✅ Applied  
- **Cost**: `1% of transaction amount (minimum PKR 5)`
- **Should deduct**: ✅ YES

## 🔍 **Why Normal Entries Might Not Be Deducting Credits**

If normal entries are not deducting credits, here are the possible reasons:

### **1. Route Name Issue**
The middleware looks for route name `entries.store`, but let me verify:

```bash
php artisan route:list --name=entries.store
```

### **2. Middleware Not Applied to POST Request**
Check if the middleware is properly applied to the POST route.

### **3. Admin User Testing**
If you're testing with an admin/super admin account, credits won't be deducted because:
```php
// Skip credit check for guests, admins, and super admins
if (!$user || $user->isAdmin() || $user->isSuperAdmin()) {
    return $next($request);
}
```

## 🧪 **How to Test Both Operations**

### **Test Normal Form Entry:**
1. **Login as regular user** (not admin)
2. **Go to** `/entries/create`
3. **Fill and submit form**
4. **Check wallet balance** - Should deduct PKR 10

### **Test HBL Entry:**
1. **Login as regular user** (not admin)  
2. **Go to** `/hbl-konnect`
3. **Process a transaction**
4. **Check wallet balance** - Should deduct based on amount

## 🔧 **Quick Fix - Ensure Both Work**

Let me update the middleware to be more explicit about both operations:

```php
// In GlobalCreditRestriction.php - operationCosts array
protected $operationCosts = [
    // BOTH ENTRY TYPES SHOULD COST CREDITS
    'entries.store' => 10.00,              // Normal form entries
    'hbl-konnect.deduct-amount' => 5.00,   // HBL transactions
    'hbl-konnect.get-rider-details' => 2.00, // HBL rider inquiry
    
    // All navigation is FREE
    'entries.create' => 0.00,
    'entries.index' => 0.00,
    'dashboard' => 0.00,
    'summary' => 0.00,
    // ... other free operations
];
```

## 🎯 **Expected Behavior**

### **✅ What Should Happen:**
1. **User submits normal form** → PKR 10 deducted
2. **User processes HBL transaction** → Credits deducted based on amount
3. **User navigates pages** → No credits deducted
4. **Admin does anything** → No credits deducted

### **❌ If Normal Entries Not Working:**
The issue is likely:
- Testing with admin account
- Route name mismatch
- Middleware not properly applied

## 🚀 **Verification Steps**

1. **Check route names:**
   ```bash
   php artisan route:list --name=entries
   ```

2. **Check user role:**
   ```php
   // Make sure you're testing with role = 'user', not 'admin' or 'superadmin'
   ```

3. **Check logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

4. **Test with different user:**
   - Create a test user with role = 'user'
   - Assign credits via `/wallet/create`
   - Test both operations

## 💡 **Most Likely Solution**

The most common reason normal entries don't deduct credits is **testing with an admin account**. Make sure you're testing with a regular user account (role = 'user').

Both operations are properly configured and should work! 🎯