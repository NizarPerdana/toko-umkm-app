<?php

// Tujuan file: nilai bawaan pengaturan bisnis; admin dapat menimpanya lewat menu Pengaturan.

return [
    'commission_rate' => env('TOKOKITA_DEFAULT_COMMISSION_RATE', 5),
    'payment_expiry_hours' => env('TOKOKITA_PAYMENT_EXPIRY_HOURS', 24),
    'auto_complete_days' => env('TOKOKITA_AUTO_COMPLETE_DAYS', 7),
    'min_withdrawal' => env('TOKOKITA_MIN_WITHDRAWAL', 50000),
    'fallback_shipping_rate' => env('TOKOKITA_FALLBACK_SHIPPING_RATE', 10000),
];
