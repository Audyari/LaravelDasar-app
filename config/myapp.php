<?php
// ==========================================
// 📁 config/myapp.php (BUAT FILE INI!)
// ==========================================
// Lokasi: C:\FULLSTACK\LARAVEL\Programmer zaman now\1 Laravel Dasar\LaravelDasar-app\config\myapp.php

return [
    // 🚏 Basic info
    'name' => 'Aplikasi Belajar Laravel',
    'version' => '1.0.0',
    'author' => 'Programmer Zaman Now',
    
    // 🚏 Feature flags (boolean)
    'features' => [
        'dark_mode' => true,
        'notifications' => true,
        'analytics' => false,
    ],
    
    // 🚏 Pagination settings (integer)
    'pagination' => [
        'per_page' => 15,
        'max_per_page' => 100,
    ],
    
    // 🚏 Upload settings (array)
    'upload' => [
        'max_size' => 5 * 1024 * 1024, // 5MB in bytes
        'allowed_types' => ['jpg', 'png', 'pdf', 'doc'],
        'disk' => 'public',
    ],
    
    // 🚏 Baca dari .env (biar bisa diubah tanpa edit file)
    'api_key' => env('MYAPP_API_KEY', 'default-key-123'),
    'debug_mode' => env('MYAPP_DEBUG', false),
    
    // 🚏 Nested settings
    'services' => [
        'google' => [
            'key' => env('GOOGLE_API_KEY'),
            'enabled' => env('GOOGLE_ENABLED', true),
        ],
        'stripe' => [
            'key' => env('STRIPE_KEY'),
            'secret' => env('STRIPE_SECRET'),
        ],
    ],
];