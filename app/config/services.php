<?php

// Add this to your config/services.php file

return [
    // ... your existing services

    'hbl_konnect' => [
        'base_url' => env('HBL_KONNECT_API_BASE_URL', 'https://rms.kravemart.com/api/hbl-konnect/'),
        'username' => env('HBL_KONNECT_API_USERNAME', 'kravemart'),
        'password' => env('HBL_KONNECT_API_PASSWORD', '3SDoJPYYKLzdTS9XiH3pR'),
    ],

    // ... rest of your services
];