<?php

namespace App\Helpers;

use Carbon\Carbon;

class TimezoneHelper
{
    /**
     * Get current Pakistan time
     */
    public static function now()
    {
        return Carbon::now('Asia/Karachi');
    }

    /**
     * Convert any datetime to Pakistan timezone
     */
    public static function toPakistanTime($datetime)
    {
        if (!$datetime) {
            return null;
        }

        return Carbon::parse($datetime)->setTimezone('Asia/Karachi');
    }

    /**
     * Format datetime for display in Pakistan timezone
     */
    public static function formatForDisplay($datetime, $format = 'Y-m-d H:i:s')
    {
        if (!$datetime) {
            return null;
        }

        return self::toPakistanTime($datetime)->format($format);
    }

    /**
     * Get Pakistan timezone formatted datetime for database storage
     */
    public static function forDatabase($datetime = null)
    {
        if ($datetime) {
            return Carbon::parse($datetime)->setTimezone('Asia/Karachi');
        }
        
        return self::now();
    }
}