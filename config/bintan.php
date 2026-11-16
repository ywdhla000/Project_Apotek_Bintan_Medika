<?php
return [
    // Rekening tujuan transfer — isi lewat .env
    'bank' => [
        'nama' => env('BM_BANK_NAMA', 'Bank BRI'),
        'norek' => env('BM_BANK_NOREK', '0000 0000 0000 000'),
        'an' => env('BM_BANK_AN', 'Apotek Bintan Medika'),
    ],

    // QR: true = tombol "simulasi bayar" aktif (untuk demo/tugas). Di produksi set BM_QR_SIMULASI=false
    // dan pakai webhook payment gateway (POST /webhook/qr, ditandatangani HMAC dengan BM_WEBHOOK_SECRET).
    'qr_simulasi' => env('BM_QR_SIMULASI', true),
    'webhook_secret' => env('BM_WEBHOOK_SECRET'),
];
