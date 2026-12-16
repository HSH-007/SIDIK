<?php

namespace Database\Seeders;

use App\Models\TujuanNasional;
use Illuminate\Database\Seeder;

class ReferensiKlasifikasiSeeder extends Seeder
{
    public function run(): void
    {
        // Tujuan Nasional — Pembukaan UUD 1945 alinea IV.
        // Agenda lain (Asta Cita, RPJMN) dapat ditambah Superadmin via kolom `sumber`.
        $tujuan = [
            ['kode' => 'TN-1', 'nama' => 'Melindungi segenap bangsa Indonesia dan seluruh tumpah darah Indonesia'],
            ['kode' => 'TN-2', 'nama' => 'Memajukan kesejahteraan umum'],
            ['kode' => 'TN-3', 'nama' => 'Mencerdaskan kehidupan bangsa'],
            ['kode' => 'TN-4', 'nama' => 'Ikut melaksanakan ketertiban dunia berdasarkan kemerdekaan, perdamaian abadi dan keadilan sosial'],
        ];

        foreach ($tujuan as $i => $row) {
            TujuanNasional::updateOrCreate(
                ['kode' => $row['kode']],
                $row + ['sumber' => 'Pembukaan UUD 1945', 'urutan' => $i + 1]
            );
        }

        // Visi-Misi Daerah sengaja tidak di-seed: isi harus mengikuti RPJMD resmi,
        // diinput Superadmin.
    }
}
