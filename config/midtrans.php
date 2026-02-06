<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk integrasi Midtrans Payment Gateway.
    | Dapatkan credentials dari https://dashboard.midtrans.com
    |
    */

    'merchant_id' => env('MIDTRANS_MERCHANT_ID', ''),
    'server_key' => env('MIDTRANS_SERVER_KEY', ''),
    'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
    
    // Set true untuk production, false untuk sandbox
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    
    // Enable sanitization untuk input
    'is_sanitized' => true,
    
    // Enable 3D Secure untuk kartu kredit
    'is_3ds' => true,
];
