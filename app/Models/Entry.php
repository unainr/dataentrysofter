<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Helpers\TimezoneHelper;

class Entry extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'account_number',
        'amount',
        'phone',
        'rider_id',
        'rider_amount',
        'created_by',
    ];

    protected $casts = [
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

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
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
     * Scope to get entries from today (Pakistan time)
     */
    public function scopeToday($query)
    {
        $today = Carbon::now('Asia/Karachi')->startOfDay();
        return $query->where('created_at', '>=', $today);
    }

    /**
     * Scope to get entries from a specific date (Pakistan time)
     */
    public function scopeFromDate($query, $date)
    {
        $startOfDay = Carbon::parse($date, 'Asia/Karachi')->startOfDay();
        return $query->where('created_at', '>=', $startOfDay);
    }

    /**
     * Scope to get entries until a specific date (Pakistan time)
     */
    public function scopeUntilDate($query, $date)
    {
        $endOfDay = Carbon::parse($date, 'Asia/Karachi')->endOfDay();
        return $query->where('created_at', '<=', $endOfDay);
    }
}
