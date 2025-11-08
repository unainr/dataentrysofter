<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Helpers\TimezoneHelper;

class HblTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'rider_id',
        'rider_name',
        'city',
        'current_amount',
        'deducted_amount',
        'remaining_amount',
        'transaction_id',
        'transaction_status',
        'inquiry_response',
        'payment_response'
    ];

    protected $casts = [
        'current_amount' => 'decimal:2',
        'deducted_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'inquiry_response' => 'array',
        'payment_response' => 'array',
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
        });

        static::updating(function ($model) {
            $model->updated_at = TimezoneHelper::now();
        });
    }

    /**
     * Get the user who created this transaction
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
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
     * Scope to get transactions from today (Pakistan time)
     */
    public function scopeToday($query)
    {
        $today = Carbon::now('Asia/Karachi')->startOfDay();
        return $query->where('created_at', '>=', $today);
    }

    /**
     * Scope to get transactions from a specific date (Pakistan time)
     */
    public function scopeFromDate($query, $date)
    {
        $startOfDay = Carbon::parse($date, 'Asia/Karachi')->startOfDay();
        return $query->where('created_at', '>=', $startOfDay);
    }

    /**
     * Scope to get transactions until a specific date (Pakistan time)
     */
    public function scopeUntilDate($query, $date)
    {
        $endOfDay = Carbon::parse($date, 'Asia/Karachi')->endOfDay();
        return $query->where('created_at', '<=', $endOfDay);
    }
}
