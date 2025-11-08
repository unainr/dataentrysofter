<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\DepositRequest;
class User extends Authenticatable
{
    use HasFactory, Notifiable; // Add this line         

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'created_by',
        'is_logged_in',
        'session_id',
        'last_login_at',
        'login_start_time',
        'login_end_time',
        'time_restriction_enabled',
        'timezone',
        'viewer_permissions',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'viewer_permissions' => 'json',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function createdUsers()
    {
        return $this->hasMany(User::class, 'created_by');
    }

    public function entries()
    {
        return $this->hasMany(Entry::class, 'created_by');
    }

    /**
     * Get the user's active wallet
     */
    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class)->where('is_active', true);
    }

    /**
     * Get all user's wallets (including inactive ones)
     */
    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    /**
     * Get all user's transactions
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get wallets assigned by this user (for admins)
     */
    public function assignedWallets(): HasMany
    {
        return $this->hasMany(Wallet::class, 'assigned_by');
    }

    /**
     * Get all HBL transactions created by this user
     */
    public function hblTransactions(): HasMany
    {
        return $this->hasMany(\App\Models\HblTransaction::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function isSuperAdmin()
    {
        return $this->role === 'superadmin';
    }

    public function isViewer()
    {
        return $this->role === 'viewer';
    }

    public function canEdit()
    {
        return !$this->isViewer();
    }

    public function canDelete()
    {
        return $this->isSuperAdmin() || $this->isAdmin();
    }

    /**
     * Check if user can make a payment
     */
    public function canPay(float $amount): bool
    {
        $wallet = $this->wallet;
        return $wallet && $wallet->canSpend($amount);
    }

    /**
     * Get remaining wallet balance
     */
    public function getRemainingBalance(): float
    {
        $wallet = $this->wallet;
        return $wallet ? $wallet->remaining_amount : 0.00;
    }

    /**
     * Get total assigned amount
     */
    public function getAssignedAmount(): float
    {
        $wallet = $this->wallet;
        return $wallet ? $wallet->assigned_amount : 0.00;
    }
// break--------
    /**
 * Get all user's deposit requests
 */
public function depositRequests(): HasMany
{
    return $this->hasMany(DepositRequest::class);
}

/**
 * Get user's pending deposit requests
 */
public function pendingDepositRequests(): HasMany
{
    return $this->hasMany(DepositRequest::class)->where('status', 'pending');
}

/**
 * Check if user has pending deposit request
 */
public function hasPendingDepositRequest(): bool
{
    return $this->depositRequests()->where('status', 'pending')->exists();
}

/**
 * Get all user's slip submissions
 */
public function slipSubmissions(): HasMany
{
    return $this->hasMany(\App\Models\SlipSubmission::class);
}

/**
 * Check if user can login at current time based on time restrictions
 */
public function canLoginAtCurrentTime(): bool
{
    // Admins and Super Admins are not affected by time restrictions
    if ($this->isAdmin() || $this->isSuperAdmin()) {
        return true;
    }

    // If time restrictions are not enabled, allow login
    if (!$this->time_restriction_enabled) {
        return true;
    }

    // If no time restrictions are set, allow login
    if (!$this->login_start_time || !$this->login_end_time) {
        return true;
    }

    // Get current time in user's timezone (Pakistan time)
    $userTimezone = $this->timezone ?? 'Asia/Karachi';
    $currentTime = now()->setTimezone($userTimezone)->format('H:i:s');
    
    $startTime = $this->login_start_time;
    $endTime = $this->login_end_time;

    // Handle cases where end time is next day (e.g., 22:00 to 06:00)
    if ($startTime <= $endTime) {
        // Same day range (e.g., 09:00 to 17:00)
        return $currentTime >= $startTime && $currentTime <= $endTime;
    } else {
        // Cross-midnight range (e.g., 22:00 to 06:00)
        return $currentTime >= $startTime || $currentTime <= $endTime;
    }
}

/**
 * Get formatted login time range for display
 */
public function getLoginTimeRangeAttribute(): string
{
    if (!$this->time_restriction_enabled || !$this->login_start_time || !$this->login_end_time) {
        return 'No time restrictions';
    }

    return date('g:i A', strtotime($this->login_start_time)) . ' - ' . 
           date('g:i A', strtotime($this->login_end_time)) . ' (Pakistan Time)';
}

/**
 * Check if user is currently within allowed login hours
 */
public function isWithinLoginHours(): bool
{
    return $this->canLoginAtCurrentTime();
}

/**
 * Check if viewer has permission to access a specific section
 */
public function hasViewerPermission(string $permission): bool
{
    if (!$this->isViewer()) {
        return true; // Non-viewers have all permissions
    }
    
    $permissions = $this->viewer_permissions;
    
    // Handle case where permissions might be stored as string
    if (is_string($permissions)) {
        $permissions = json_decode($permissions, true) ?? [];
    }
    
    // Ensure we have an array
    if (!is_array($permissions)) {
        $permissions = [];
    }
    
    return in_array($permission, $permissions);
}

/**
 * Get available viewer permissions
 */
public static function getAvailableViewerPermissions(): array
{
    return [
        'manual_entries' => 'Manual Entries',
        'hbl_entries' => 'KraveMART Entries',
        'user_management' => 'User Management',
        'wallet_management' => 'Wallet Management',
        'reports' => 'Reports & Analytics',
    ];
}

/**
 * Check if viewer can access manual entries
 */
public function canViewManualEntries(): bool
{
    return $this->hasViewerPermission('manual_entries');
}

/**
 * Check if viewer can access HBL entries
 */
public function canViewHblEntries(): bool
{
    return $this->hasViewerPermission('hbl_entries');
}

/**
 * Check if viewer can access user management
 */
public function canViewUserManagement(): bool
{
    return $this->hasViewerPermission('user_management');
}

/**
 * Check if viewer can access wallet management
 */
public function canViewWalletManagement(): bool
{
    return $this->hasViewerPermission('wallet_management');
}

/**
 * Check if viewer can access reports
 */
public function canViewReports(): bool
{
    return $this->hasViewerPermission('reports');
}

/**
 * Get the count of viewer permissions safely
 */
public function getViewerPermissionsCount(): int
{
    if (!$this->isViewer()) {
        return 0;
    }
    
    $permissions = $this->viewer_permissions;
    
    // Handle case where permissions might be stored as string
    if (is_string($permissions)) {
        $permissions = json_decode($permissions, true) ?? [];
    }
    
    // Ensure we have an array
    if (!is_array($permissions)) {
        return 0;
    }
    
    return count($permissions);
}

/**
 * Get viewer permissions as array safely
 */
public function getViewerPermissionsArray(): array
{
    if (!$this->isViewer()) {
        return [];
    }
    
    $permissions = $this->viewer_permissions;
    
    // Handle case where permissions might be stored as string
    if (is_string($permissions)) {
        $permissions = json_decode($permissions, true) ?? [];
    }
    
    // Ensure we have an array
    if (!is_array($permissions)) {
        return [];
    }
    
    return $permissions;
}

}