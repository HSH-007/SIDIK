<?php

return [
    'krenova' => [
        // Singkatan OPD kurator ide KRENOVA (Admin OPD dari OPD ini ikut berwenang mengurasi)
        'opd_kurator' => env('SIDIK_KRENOVA_OPD', 'BAPPERIDA'),
    ],

    'sertifikat' => [
        // Placeholder: {seq} nomor urut, {opd} singkatan OPD penyelenggara, {tahun}
        'nomor_format' => env('SIDIK_NOMOR_SERTIFIKAT', '800/{seq}/{opd}/{tahun}'),
        'digit_urut' => 4,
    ],
];
