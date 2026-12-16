<?php

namespace Database\Seeders;

use App\Models\Opd;
use Illuminate\Database\Seeder;

class OpdSeeder extends Seeder
{
    public function run(): void
    {
        $opds = [
            // Sekretariat & Pengawasan
            ['kode_opd' => '4.01.01', 'nama_opd' => 'Sekretariat Daerah Kabupaten Kulon Progo', 'singkatan' => 'SETDA', 'kategori_unit' => 'Sekretariat'],
            ['kode_opd' => '4.02.01', 'nama_opd' => 'Sekretariat DPRD Kabupaten Kulon Progo', 'singkatan' => 'SETWAN', 'kategori_unit' => 'Sekretariat'],
            ['kode_opd' => '6.01.01', 'nama_opd' => 'Inspektorat Daerah Kabupaten Kulon Progo', 'singkatan' => 'INSPEKTORAT', 'kategori_unit' => 'Inspektorat'],

            // Badan Daerah
            ['kode_opd' => '5.01.01', 'nama_opd' => 'Badan Perencanaan Pembangunan, Riset dan Inovasi Daerah', 'singkatan' => 'BAPPERIDA', 'kategori_unit' => 'Badan'],
            ['kode_opd' => '5.02.01', 'nama_opd' => 'Badan Keuangan dan Aset Daerah', 'singkatan' => 'BKAD', 'kategori_unit' => 'Badan'],
            ['kode_opd' => '5.03.01', 'nama_opd' => 'Badan Kepegawaian dan Pengembangan Sumber Daya Manusia', 'singkatan' => 'BKPSDM', 'kategori_unit' => 'Badan'],
            ['kode_opd' => '1.05.02', 'nama_opd' => 'Badan Penanggulangan Bencana Daerah', 'singkatan' => 'BPBD', 'kategori_unit' => 'Badan'],
            ['kode_opd' => '8.01.01', 'nama_opd' => 'Badan Kesatuan Bangsa dan Politik', 'singkatan' => 'KESBANGPOL', 'kategori_unit' => 'Badan'],

            // Dinas Teknis
            ['kode_opd' => '1.01.01', 'nama_opd' => 'Dinas Pendidikan Pemuda dan Olahraga', 'singkatan' => 'DISDIKPORA', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '1.02.01', 'nama_opd' => 'Dinas Kesehatan', 'singkatan' => 'DINKES', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '1.03.01', 'nama_opd' => 'Dinas Pekerjaan Umum Perumahan dan Kawasan Permukiman', 'singkatan' => 'DPUPKP', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '1.05.01', 'nama_opd' => 'Satuan Polisi Pamong Praja', 'singkatan' => 'SATPOL PP', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '1.06.01', 'nama_opd' => 'Dinas Sosial Pemberdayaan Perempuan dan Perlindungan Anak', 'singkatan' => 'DINSOS P3A', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.07.01', 'nama_opd' => 'Dinas Tenaga Kerja dan Transmigrasi', 'singkatan' => 'DISNAKERTRANS', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.09.01', 'nama_opd' => 'Dinas Pertanian dan Pangan', 'singkatan' => 'DISPERTAPA', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.10.01', 'nama_opd' => 'Dinas Pertanahan dan Tata Ruang (Kundha Niti Mandala Sarta Tata Sasana)', 'singkatan' => 'DISPERTARU', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.11.01', 'nama_opd' => 'Dinas Lingkungan Hidup', 'singkatan' => 'DLH', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.12.01', 'nama_opd' => 'Dinas Kependudukan dan Pencatatan Sipil', 'singkatan' => 'DUKCAPIL', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.13.01', 'nama_opd' => 'Dinas Pemberdayaan Masyarakat dan Kalurahan Pengendalian Penduduk dan KB', 'singkatan' => 'PMK Dalduk KB', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.15.01', 'nama_opd' => 'Dinas Perhubungan', 'singkatan' => 'DISHUB', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.16.01', 'nama_opd' => 'Dinas Komunikasi dan Informatika', 'singkatan' => 'DISKOMINFO', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.17.01', 'nama_opd' => 'Dinas Koperasi Usaha Kecil dan Menengah', 'singkatan' => 'DINKOP UKM', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.18.01', 'nama_opd' => 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu', 'singkatan' => 'DPMPTSP', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.22.01', 'nama_opd' => 'Dinas Kebudayaan (Kundha Kabudayan)', 'singkatan' => 'DISBUD', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.23.01', 'nama_opd' => 'Dinas Perpustakaan dan Kearsipan', 'singkatan' => 'DISPUSIP', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '2.25.01', 'nama_opd' => 'Dinas Kelautan dan Perikanan', 'singkatan' => 'DKP', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '3.26.01', 'nama_opd' => 'Dinas Pariwisata', 'singkatan' => 'DISPAR', 'kategori_unit' => 'Dinas'],
            ['kode_opd' => '3.30.01', 'nama_opd' => 'Dinas Perdagangan dan Perindustrian', 'singkatan' => 'DISDAGPERIN', 'kategori_unit' => 'Dinas'],

            // RSUD
            ['kode_opd' => '1.02.02', 'nama_opd' => 'RSUD Wates', 'singkatan' => 'RSUD Wates', 'kategori_unit' => 'RSUD'],
            ['kode_opd' => '1.02.03', 'nama_opd' => 'RSUD Nyi Ageng Serang', 'singkatan' => 'RSUD NAS', 'kategori_unit' => 'RSUD'],

            // 12 Kapanewon
            ['kode_opd' => '7.01.01', 'nama_opd' => 'Kapanewon Temon', 'singkatan' => 'Temon', 'kategori_unit' => 'Kapanewon'],
            ['kode_opd' => '7.01.02', 'nama_opd' => 'Kapanewon Wates', 'singkatan' => 'Wates', 'kategori_unit' => 'Kapanewon'],
            ['kode_opd' => '7.01.03', 'nama_opd' => 'Kapanewon Panjatan', 'singkatan' => 'Panjatan', 'kategori_unit' => 'Kapanewon'],
            ['kode_opd' => '7.01.04', 'nama_opd' => 'Kapanewon Galur', 'singkatan' => 'Galur', 'kategori_unit' => 'Kapanewon'],
            ['kode_opd' => '7.01.05', 'nama_opd' => 'Kapanewon Lendah', 'singkatan' => 'Lendah', 'kategori_unit' => 'Kapanewon'],
            ['kode_opd' => '7.01.06', 'nama_opd' => 'Kapanewon Sentolo', 'singkatan' => 'Sentolo', 'kategori_unit' => 'Kapanewon'],
            ['kode_opd' => '7.01.07', 'nama_opd' => 'Kapanewon Pengasih', 'singkatan' => 'Pengasih', 'kategori_unit' => 'Kapanewon'],
            ['kode_opd' => '7.01.08', 'nama_opd' => 'Kapanewon Kokap', 'singkatan' => 'Kokap', 'kategori_unit' => 'Kapanewon'],
            ['kode_opd' => '7.01.09', 'nama_opd' => 'Kapanewon Girimulyo', 'singkatan' => 'Girimulyo', 'kategori_unit' => 'Kapanewon'],
            ['kode_opd' => '7.01.10', 'nama_opd' => 'Kapanewon Nanggulan', 'singkatan' => 'Nanggulan', 'kategori_unit' => 'Kapanewon'],
            ['kode_opd' => '7.01.11', 'nama_opd' => 'Kapanewon Samigaluh', 'singkatan' => 'Samigaluh', 'kategori_unit' => 'Kapanewon'],
            ['kode_opd' => '7.01.12', 'nama_opd' => 'Kapanewon Kalibawang', 'singkatan' => 'Kalibawang', 'kategori_unit' => 'Kapanewon'],
        ];

        foreach ($opds as $opd) {
            Opd::updateOrCreate(['kode_opd' => $opd['kode_opd']], $opd);
        }
    }
}