<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Informasi Rekening Pembayaran Toko
    |--------------------------------------------------------------------------
    |
    | Digunakan pada halaman pembayaran pemenang lelang untuk transfer manual.
    |
    */
    'rekening' => [
        [
            'bank'       => env('FISHAUCTION_BANK_1_NAME', 'Bank BCA'),
            'nomor'      => env('FISHAUCTION_BANK_1_NUMBER', '1234567890'),
            'atas_nama'  => env('FISHAUCTION_BANK_1_HOLDER', 'FishAuction Official'),
        ],
        [
            'bank'       => env('FISHAUCTION_BANK_2_NAME', 'Bank BRI'),
            'nomor'      => env('FISHAUCTION_BANK_2_NUMBER', '098765432101234'),
            'atas_nama'  => env('FISHAUCTION_BANK_2_HOLDER', 'FishAuction Official'),
        ],
        [
            'bank'       => env('FISHAUCTION_BANK_3_NAME', 'Bank Mandiri'),
            'nomor'      => env('FISHAUCTION_BANK_3_NUMBER', '1122334455667'),
            'atas_nama'  => env('FISHAUCTION_BANK_3_HOLDER', 'FishAuction Official'),
        ],
    ],

    'kurir_opsi' => [
        'JNE',
        'J&T Express',
        'TIKI',
        'SiCepat',
        'AnterAja',
        'Pos Indonesia',
        'Kurir Toko / Instant',
    ],
];
