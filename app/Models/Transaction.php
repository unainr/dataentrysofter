<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;
use App\Helpers\TimezoneHelper;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'transaction_id',
        'amount',
        'type',
        'status',
        'description',
        'processed_at',
        'hbl_response',
        'reference_number'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime',
        'hbl_response' => 'array',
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
            if (!$model->processed_at) {
                $model->processed_at = TimezoneHelper::now();
            }
        });

        static::updating(function ($model) {
            $model->updated_at = TimezoneHelper::now();
        });
    }

    /**
     * User who made the transaction
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Wallet associated with the transaction
     */
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * Scope for successful transactions
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    /**
     * Scope for pending transactions
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for failed transactions
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope for debit transactions
     */
    public function scopeDebit($query)
    {
        return $query->where('type', 'debit');
    }

    /**
     * Scope for credit transactions
     */
    public function scopeCredit($query)
    {
        return $query->where('type', 'credit');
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
     * Get processed_at in Pakistan timezone
     */
    public function getProcessedAtPakistanAttribute()
    {
        return $this->processed_at ? $this->processed_at->setTimezone('Asia/Karachi') : null;
    }
}