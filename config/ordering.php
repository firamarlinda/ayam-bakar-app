<?php

return [

    /*
    |--------------------------------------------------------------------------
    | QR gate (wajib scan sebelum pesan)
    |--------------------------------------------------------------------------
    |
    | Production/staging: true (default). Tim frontend local: set false di .env
    | agar bisa buka / dan /menu tanpa salin URL signed dari QR admin.
    |
    */
    'qr_gate_enabled' => env('ORDERING_QR_GATE_ENABLED', true),

    /*
    | Meja default saat qr_gate_enabled = false (untuk onboarding & order dev).
    */
    'dev_default_table_number' => env('ORDERING_DEV_DEFAULT_TABLE', 1),

    /*
    |--------------------------------------------------------------------------
    | Takeaway ordering
    |--------------------------------------------------------------------------
    |
    | Fitur takeaway di-hold oleh stakeholder. Set true saat siap diluncurkan.
    |
    */
    'takeaway_enabled' => env('ORDERING_TAKEAWAY_ENABLED', false),

];
