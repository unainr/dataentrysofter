<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;
use App\Helpers\TimezoneHelper;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'assigned_amount',
        'spent_amount',
        'remaining_amount',
        'is_active',
        'assigned_by',
        'assigned_at'
    ];

    protected $casts = [
        'assigned_amount' => 'decimal:2',
        'spent_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'is_active' => 'boolean',
        'assigned_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot method to set Pakistan timezone on creation
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = TimezoneHelper::now();
            $model->updated_at = TimezoneHelper::now();
            if (!$model->assigned_at) {
                $model->assigned_at = TimezoneHelper::now();
            }
        });

        static::updating(function ($model) {
            $model->updated_at = TimezoneHelper::now();
        });
    }

    /**
     * User who owns this wallet
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Admin who assigned this wallet
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * All transactions for this wallet
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Deduct amount from wallet
     */
    public function deductAmount(float $amount): bool
    {
        if ($this->remaining_amount >= $amount && $this->is_active) {
            $this->increment('spent_amount', $amount);
            $this->decrement('remaining_amount', $amount);
            return true;
        }
        return false;
    }

    /**
     * Add amount back to wallet (for refunds)
     */
    public function addAmount(float $amount): void
    {
        $this->decrement('spent_amount', $amount);
        $this->increment('remaining_amount', $amount);
    }

    /**
     * Check if wallet has sufficient balance
     */
    public function hasSufficientBalance(float $amount): bool
    {
        return $this->is_active && $this->remaining_amount >= $amount;
    }

    /**
     * Check if user can spend a specific amount (alias for hasSufficientBalance)
     */
    public function canSpend(float $amount): bool
    {
        return $this->hasSufficientBalance($amount);
    }

    /**
     * Get wallet balance percentage
     */
    public function getBalancePercentageAttribute(): float
    {
        if ($this->assigned_amount <= 0) {
            return 0;
        }
                
        return ($this->remaining_amount / $this->assigned_amount) * 100;
    }

    /**
     * Scope for active wallets
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for inactive wallets
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Get created_at in Pakistan timezone
     */
    public function getCreatedAtPakistanAttribute()
    {
        return $this->created_at->setTimezone('Asia/Karachi');
    }

    /**
     * Get updated_at in Pakistan timezone
     */
    public function getUpdatedAtPakistanAttribute()
    {
        return $this->updated_at->setTimezone('Asia/Karachi');
    }

    /**
     * Get assigned_at in Pakistan timezone
     */
    public function getAssignedAtPakistanAttribute()
    {
        return $this->assigned_at ? $this->assigned_at->setTimezone('Asia/Karachi') : null;
    }
}