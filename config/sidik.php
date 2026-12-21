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

        // Teks & tampilan sertifikat (PDF)
        'nama_daerah' => 'KABUPATEN KULON PROGO',
        'tempat_terbit' => 'Wates',
        'dasar_hukum' => 'Undang-Undang Nomor 20 Tahun 2023 tentang Aparatur Sipil Negara',
        'warna_utama' => '#3b1c71',   // pita sudut & nama lembaga
        'warna_aksen' => '#c8962e',   // bingkai emas
        'warna_judul' => '#c8102e',   // tulisan "SERTIFIKAT"
    ],
];
