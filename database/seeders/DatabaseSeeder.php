<?php

namespace Database\Seeders;

use App\Models\Opd;
use App\Models\TrainingCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(OpdSeeder::class);
        $this->call(ReferensiKlasifikasiSeeder::class);

        $categories = [
            ['nama_kategori' => 'Digital Government & SPBE', 'slug' => 'digital-government', 'deskripsi' => 'Transformasi digital, keamanan informasi, dan tata kelola SPBE', 'icon' => 'bx-chip'],
            ['nama_kategori' => 'Kepemimpinan & Manajerial', 'slug' => 'kepemimpinan-manajerial', 'deskripsi' => 'Pengembangan kepemimpinan pengawas, administrator, dan JPT', 'icon' => 'bx-crown'],
            ['nama_kategori' => 'Pelayanan Publik & Budaya Kerja', 'slug' => 'pelayanan-publik', 'deskripsi' => 'Peningkatan kualitas layanan masyarakat dan nilai dasar BerAKHLAK', 'icon' => 'bx-heart'],
            ['nama_kategori' => 'Teknis Fungsional & Kebijakan', 'slug' => 'teknis-fungsional', 'deskripsi' => 'Kompetensi teknis jabatan fungsional dan perumusan kebijakan publik', 'icon' => 'bx-briefcase'],
            ['nama_kategori' => 'Keuangan, Aset & Pengadaan', 'slug' => 'keuangan-pengadaan', 'deskripsi' => 'Pengelolaan keuangan daerah, akuntansi pemerintahan, dan PBJ', 'icon' => 'bx-wallet'],
            ['nama_kategori' => 'Inovasi Daerah & KRENOVA', 'slug' => 'inovasi-krenova', 'deskripsi' => 'Perancangan inovasi pelayanan publik dan kreasi inovasi masyarakat', 'icon' => 'bx-bulb'],
        ];

        foreach ($categories as $cat) {
            TrainingCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $bkpsdm = Opd::where('singkatan', 'BKPSDM')->first();
        $diskominfo = Opd::where('singkatan', 'DISKOMINFO')->first();

        // 1. Superadmin BKPSDM
        User::updateOrCreate(
            ['email' => 'superadmin@sidik.kulonprogokab.go.id'],
            [
                'opd_id' => $bkpsdm?->id,
                'name' => 'Admin PIC BKPSDM',
                'nip' => '198501012010011001',
                'jabatan' => 'Analis SDM Aparatur Ahli Muda',
                'pangkat_golongan' => 'Penata Tk. I (III/d)',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
            ]
        );

        // 2. Kepala OPD (Contoh: Kepala BKPSDM untuk TTE)
        User::updateOrCreate(
            ['email' => 'kepala.bkpsdm@kulonprogokab.go.id'],
            [
                'opd_id' => $bkpsdm?->id,
                'name' => 'Kepala BKPSDM Kulon Progo',
                'nip' => '197205101998031005',
                'jabatan' => 'Kepala Badan Kepegawaian dan Pengembangan SDM',
                'pangkat_golongan' => 'Pembina Utama Muda (IV/c)',
                'password' => Hash::make('password123'),
                'role' => 'kepala_opd',
            ]
        );

        // 3. Admin OPD (Contoh: Admin Diskominfo)
        User::updateOrCreate(
            ['email' => 'admin.kominfo@kulonprogokab.go.id'],
            [
                'opd_id' => $diskominfo?->id,
                'name' => 'Admin Kepegawaian Diskominfo',
                'nip' => '199003152015022003',
                'jabatan' => 'Pengelola Kepegawaian',
                'pangkat_golongan' => 'Penata Muda Tk. I (III/b)',
                'password' => Hash::make('password123'),
                'role' => 'admin_opd',
            ]
        );

        // 4. ASN Peserta
        User::updateOrCreate(
            ['email' => 'dian.puspitasari@kulonprogokab.go.id'],
            [
                'opd_id' => $diskominfo?->id,
                'name' => 'Dian Puspitasari, M.Si.',
                'nip' => '199208202019032008',
                'jabatan' => 'Pranata Komputer Ahli Pertama',
                'pangkat_golongan' => 'Penata Muda Tk. I (III/b)',
                'password' => Hash::make('password123'),
                'role' => 'asn',
            ]
        );

        // Data uji lengkap (pelatihan, peserta, tes, sertifikat, pustaka, KRENOVA) — tidak dijalankan di production
        if (! app()->isProduction()) {
            $this->call(DemoDataSeeder::class);
        }
    }
}