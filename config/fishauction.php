<?php

return [
    'rekening' => [
        [
            'bank'      => env('FISHAUCTION_BANK_1_NAME', 'Bank BCA'),
            'nomor'     => env('FISHAUCTION_BANK_1_NUMBER', '1234567890'),
            'atas_nama' => env('FISHAUCTION_BANK_1_HOLDER', 'FishAuction Official'),
        ],
        [
            'bank'      => env('FISHAUCTION_BANK_2_NAME', 'Bank Mandiri'),
            'nomor'     => env('FISHAUCTION_BANK_2_NUMBER', '1122334455667'),
            'atas_nama' => env('FISHAUCTION_BANK_2_HOLDER', 'FishAuction Official'),
        ],
    ],
];
