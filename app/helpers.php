<?php

use Carbon\Carbon;

if (!function_exists('pakistanTime')) {
    /**
     * Format datetime in Pakistan timezone
     */
    function pakistanTime($datetime, $format = 'Y-m-d H:i:s')
    {
        if (!$datetime) {
            return null;
        }

        return Carbon::parse($datetime)->setTimezone('Asia/Karachi')->format($format);
    }
}

if (!function_exists('pakistanDate')) {
    /**
     * Format date in Pakistan timezone
     */
    function pakistanDate($datetime, $format = 'M d, Y')
    {
        if (!$datetime) {
            return null;
        }

        return Carbon::parse($datetime)->setTimezone('Asia/Karachi')->format($format);
    }
}

if (!function_exists('pakistanTimeOnly')) {
    /**
     * Format time only in Pakistan timezone
     */
    function pakistanTimeOnly($datetime, $format = 'h:i A')
    {
        if (!$datetime) {
            return null;
        }

        return Carbon::parse($datetime)->setTimezone('Asia/Karachi')->format($format);
    }
}