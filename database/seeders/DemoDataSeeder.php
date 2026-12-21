<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Models\IdeKrenova;
use App\Models\ModuleCompletion;
use App\Models\Opd;
use App\Models\PersetujuanTte;
use App\Models\Pustaka;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Models\TrainingModule;
use App\Models\TrainingSession;
use App\Models\TujuanNasional;
use App\Models\User;
use App\Models\VisiMisiDaerah;
use App\Services\KelulusanService;
use App\Services\SertifikatService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data uji lengkap untuk mencoba seluruh alur SiDiK. HANYA UNTUK DEV/STAGING.
 * Jalankan: php artisan db:seed --class=DemoDataSeeder  (setelah DatabaseSeeder)
 * Aman dijalankan ulang: pelatihan yang sudah ada dilewati.
 */
class DemoDataSeeder extends Seeder
{
    private const PASSWORD = 'password123';

    private array $u = [];   // email-key => User
    private array $akunTabel = [];

    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('DemoDataSeeder dinonaktifkan di production.');

            return;
        }

        $superadmin = User::where('email', 'superadmin@sidik.kulonprogokab.go.id')->first();
        if (! $superadmin || ! Opd::exists()) {
            $this->command?->error('Jalankan dulu: php artisan db:seed (DatabaseSeeder) agar OPD, kategori, dan akun dasar tersedia.');

            return;
        }

        $this->akun();
        $this->visiMisiContoh();

        $t1 = $this->pelatihanMandiri($superadmin);
        $t2 = $this->pelatihanWebinar($superadmin);
        $t3 = $this->pelatihanTeknisKhusus();
        $t4 = $this->pelatihanSelesai($superadmin);
        $this->pustakaDanKrenova($superadmin, $t4);

        $this->command?->info('Data uji dibuat. Akun (kata sandi semua: ' . self::PASSWORD . ', kecuali peserta umum):');
        $this->command?->table(['Peran', 'Login (NIP/email)', 'Nama', 'OPD'], $this->akunTabel);
        $this->command?->line('Peserta umum demo (umum1@gmail.com, umum2@gmail.com): di lingkungan local masuk lewat tombol "Mode pengembangan" pada halaman login');
        $this->command?->line('Pelatihan Khusus "' . $t3->judul . '": passcode DAIS2026 (kuota 5)');
        $this->command?->line('Webinar hari ini: kode presensi WEB123 (presensi dibuka)');
    }

    // ------------------------------------------------------------------ akun

    private function opdId(string $singkatan): ?int
    {
        return Opd::where('singkatan', $singkatan)->value('id');
    }

    private function akun(): void
    {
        // Akun dasar dari DatabaseSeeder
        $this->u['superadmin'] = User::where('email', 'superadmin@sidik.kulonprogokab.go.id')->first();
        $this->u['kepala_bkpsdm'] = User::where('email', 'kepala.bkpsdm@kulonprogokab.go.id')->first();
        $this->u['admin_kominfo'] = User::where('email', 'admin.kominfo@kulonprogokab.go.id')->first();
        $this->u['dian'] = User::where('email', 'dian.puspitasari@kulonprogokab.go.id')->first();

        $tambahan = [
            'admin_bapperida' => ['admin.bapperida@kulonprogokab.go.id', 'Admin Kurator BAPPERIDA', '198707072012011004', 'admin_opd', 'BAPPERIDA', 'Perencana Ahli Muda'],
            'kepala_kominfo' => ['kepala.kominfo@kulonprogokab.go.id', 'Kepala Diskominfo Kulon Progo', '197008081996031002', 'kepala_opd', 'DISKOMINFO', 'Kepala Dinas Komunikasi dan Informatika'],
            'budi' => ['budi.santoso@kulonprogokab.go.id', 'Budi Santoso, S.T.', '199105052017011005', 'asn', 'DINKES', 'Pranata Komputer Ahli Pertama'],
            'sari' => ['sari.wulandari@kulonprogokab.go.id', 'Sari Wulandari, S.Pd.', '199306062018012006', 'asn', 'DISDIKPORA', 'Guru Ahli Pertama'],
            'agus' => ['agus.prasetyo@kulonprogokab.go.id', 'Agus Prasetyo, S.Sos.', '198909092014011007', 'asn', 'DUKCAPIL', 'Analis Kebijakan Ahli Pertama'],
            'rina' => ['rina.kusuma@kulonprogokab.go.id', 'Rina Kusumawati, S.E.', '199412122020122008', 'asn', 'BAPPERIDA', 'Perencana Ahli Pertama'],
            'joko' => ['joko.widodo.demo@kulonprogokab.go.id', 'Joko Purnomo, A.Md.', '199002022015011009', 'asn', 'BPBD', 'Pengelola Kebencanaan'],
        ];
        foreach ($tambahan as $key => [$email, $nama, $nip, $role, $opd, $jabatan]) {
            $this->u[$key] = User::updateOrCreate(['email' => $email], [
                'opd_id' => $this->opdId($opd), 'name' => $nama, 'nip' => $nip, 'jabatan' => $jabatan,
                'password' => Hash::make(self::PASSWORD), 'role' => $role, 'is_active' => true,
            ]);
        }

        foreach (['umum1@gmail.com' => 'Peserta Umum Satu', 'umum2@gmail.com' => 'Peserta Umum Dua'] as $email => $nama) {
            $this->u[Str::before($email, '@')] = User::updateOrCreate(['email' => $email], [
                'name' => $nama, 'role' => 'umum', 'password' => Hash::make(Str::random(32)), 'is_active' => true,
            ]);
        }

        foreach (['superadmin', 'kepala_bkpsdm', 'admin_kominfo', 'admin_bapperida', 'kepala_kominfo', 'dian', 'budi', 'sari', 'agus', 'rina', 'joko'] as $k) {
            $x = $this->u[$k]->loadMissing('opd');
            $this->akunTabel[] = [$x->role, $x->nip . ' / ' . $x->email, $x->name, $x->opd?->singkatan ?? '-'];
        }
    }

    private function visiMisiContoh(): void
    {
        // CONTOH untuk uji tampilan filter. Ganti dengan isi RPJMD resmi lewat Master Data.
        $contoh = [
            ['Misi', 'Misi 1', '[CONTOH] Meningkatkan kualitas sumber daya manusia yang unggul dan berdaya saing'],
            ['Misi', 'Misi 2', '[CONTOH] Mewujudkan tata kelola pemerintahan yang bersih, efektif, dan berbasis digital'],
            ['Misi', 'Misi 3', '[CONTOH] Mendorong inovasi dan kreativitas daerah untuk kesejahteraan masyarakat'],
        ];
        foreach ($contoh as $i => [$jenis, $kode, $uraian]) {
            VisiMisiDaerah::updateOrCreate(
                ['jenis' => $jenis, 'kode' => $kode, 'periode_mulai' => 2025],
                ['uraian' => $uraian, 'periode_akhir' => 2030, 'urutan' => $i + 1, 'is_active' => true]
            );
        }
    }

    // ------------------------------------------------------------------ pelatihan

    /** @return Training|null null bila sudah ada (dilewati) */
    private function buat(string $slug, array $atribut, array $klasifikasi): array
    {
        if ($ada = Training::where('slug', $slug)->first()) {
            $this->command?->line("Dilewati (sudah ada): {$ada->judul}");

            return [$ada, false];
        }

        $kategori = TrainingCategory::where('slug', $atribut['kategori'])->value('id') ?? TrainingCategory::value('id');
        unset($atribut['kategori']);

        $t = Training::create($atribut + ['slug' => $slug, 'category_id' => $kategori]);

        $t->tujuanNasional()->sync(TujuanNasional::whereIn('kode', $klasifikasi['tn'] ?? [])->pluck('id'));
        $t->visiMisi()->sync(VisiMisiDaerah::whereIn('kode', $klasifikasi['vm'] ?? [])->pluck('id'));
        $t->perangkatDaerah()->sync(Opd::whereIn('singkatan', $klasifikasi['opd'] ?? [])->pluck('id'));

        return [$t, true];
    }

    private function soal(Training $t, string $tipe, array $baris): void
    {
        foreach ($baris as [$q, $a, $b, $c, $d, $kunci, $jelas]) {
            Assessment::create([
                'training_id' => $t->id, 'tipe' => $tipe, 'pertanyaan' => $q,
                'opsi_a' => $a, 'opsi_b' => $b, 'opsi_c' => $c, 'opsi_d' => $d,
                'kunci_jawaban' => $kunci, 'penjelasan' => $jelas,
            ]);
        }
    }

    private function daftar(Training $t, string $userKey, string $status = 'Diterima', ?string $catatan = null): Enrollment
    {
        return Enrollment::create([
            'training_id' => $t->id, 'user_id' => $this->u[$userKey]->id,
            'status_pendaftaran' => $status, 'catatan_verifikator' => $catatan,
        ]);
    }

    /** Catat satu percobaan tes selesai dengan jumlah benar tertentu. */
    private function percobaan(Enrollment $e, string $tipe, int $benar, ?Carbon $waktu = null): void
    {
        $soal = Assessment::where('training_id', $e->training_id)->where('tipe', $tipe)->orderBy('id')->get();
        $total = $soal->count();
        $waktu ??= now()->subDays(1);

        $jawaban = [];
        foreach ($soal as $i => $s) {
            $jawaban[$s->id] = $i < $benar ? $s->kunci_jawaban : collect(Assessment::OPSI)->first(fn ($o) => $o !== $s->kunci_jawaban);
        }
        $nilai = round($benar / max(1, $total) * 100, 2);

        AssessmentAttempt::create([
            'enrollment_id' => $e->id, 'tipe' => $tipe, 'soal_order' => $soal->pluck('id')->all(), 'jawaban' => $jawaban,
            'total' => $total, 'benar' => $benar, 'nilai' => $nilai,
            'mulai_at' => $waktu->copy()->subMinutes(10), 'selesai_at' => $waktu,
        ]);

        $e->update($tipe === 'Pretest'
            ? ['nilai_pretest' => $nilai]
            : ['nilai_posttest' => max((float) $e->nilai_posttest, $nilai)]);
    }

    private function evaluasi(Enrollment $e, int $materi = 5, int $narsum = 4, int $penyel = 5, ?string $saran = null): void
    {
        Evaluation::create([
            'enrollment_id' => $e->id, 'rating_materi' => $materi, 'rating_narasumber' => $narsum,
            'rating_penyelenggaraan' => $penyel, 'saran_masukan' => $saran,
        ]);
        $e->update(['sudah_evaluasi' => true]);
    }

    private function sinkron(Enrollment $e): void
    {
        app(KelulusanService::class)->sinkron($e->fresh());
    }

    // 1. Mandiri (BKPSDM) -------------------------------------------------
    private function pelatihanMandiri(User $admin): Training
    {
        [$t, $baru] = $this->buat('demo-pengantar-spbe-pemerintahan-digital', [
            'kategori' => 'digital-government', 'opd_id' => $this->opdId('BKPSDM'), 'created_by' => $admin->id,
            'judul' => 'Pengantar SPBE dan Pemerintahan Digital (Pembelajaran Mandiri)',
            'jenis_pelatihan' => 'Mandiri', 'target_peserta' => 'Semua', 'kategori_kelas' => 'Umum',
            'deskripsi' => '<p>Pembelajaran mandiri tentang konsep <strong>Sistem Pemerintahan Berbasis Elektronik (SPBE)</strong> dan arah transformasi digital pemerintah daerah.</p><ul><li>Konsep dan dasar hukum SPBE</li><li>Interoperabilitas dan keamanan informasi</li></ul>',
            'tujuan_kompetensi' => 'Peserta memahami prinsip dasar SPBE dan dapat menjelaskannya dalam konteks unit kerja.',
            'total_jp' => 8, 'kuota' => 0, 'perlu_verifikasi' => false, 'kkm_posttest' => 60,
            'durasi_tes_menit' => 15, 'maks_percobaan_posttest' => 3, 'acak_soal' => true, 'min_kehadiran_persen' => 75,
            'materi_wajib_sebelum_posttest' => false,
            'tanggal_mulai' => now()->subDays(10)->toDateString(), 'tanggal_selesai' => now()->addDays(20)->toDateString(),
            'lokasi_atau_link' => 'Daring — Ruang Belajar SiDiK', 'status' => 'Berlangsung',
        ], ['tn' => ['TN-3', 'TN-2'], 'vm' => ['Misi 2'], 'opd' => ['DISKOMINFO', 'BKPSDM']]);

        if (! $baru) {
            return $t;
        }

        // Materi: Teks, Link, Video, PDF
        Storage::disk('local')->put("materi/{$t->id}/contoh-materi.pdf", $this->pdfContoh('Materi Contoh SiDiK - Pengantar SPBE'));
        $materi = [
            ['Teks', 'Apa itu SPBE?', '<p>SPBE adalah penyelenggaraan pemerintahan yang memanfaatkan teknologi informasi dan komunikasi untuk memberikan layanan kepada pengguna SPBE.</p>', null, 20],
            ['Link', 'Portal Kementerian PANRB', 'https://www.menpan.go.id', null, 15],
            ['Video', 'Video contoh (YouTube)', 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', null, 10],
            ['PDF', 'Bahan bacaan (PDF contoh)', null, "materi/{$t->id}/contoh-materi.pdf", 25],
        ];
        $mods = [];
        foreach ($materi as $i => [$tipe, $judul, $konten, $file, $durasi]) {
            $mods[] = TrainingModule::create([
                'training_id' => $t->id, 'urutan' => $i + 1, 'judul_materi' => $judul, 'tipe_konten' => $tipe,
                'konten_atau_url' => $konten, 'file_path' => $file, 'durasi_menit' => $durasi,
            ]);
        }

        $this->soal($t, 'Pretest', [
            ['SPBE merupakan singkatan dari…', 'Sistem Pemerintahan Berbasis Elektronik', 'Sistem Pelayanan Bisnis Elektronik', 'Standar Pemerintahan Berbasis Evaluasi', 'Sistem Pengelolaan Basis Data Elektronik', 'A', null],
            ['Tiga aspek utama keamanan informasi adalah…', 'Kecepatan, Biaya, Desain', 'Kerahasiaan, Integritas, Ketersediaan', 'Transparansi, Akuntabilitas, Partisipasi', 'Input, Proses, Output', 'B', null],
            ['Kemampuan sistem yang berbeda untuk saling bertukar data disebut…', 'Redundansi', 'Digitalisasi', 'Interoperabilitas', 'Migrasi', 'C', null],
            ['Contoh layanan publik berbasis digital adalah…', 'Antrean manual di loket', 'Pendaftaran layanan secara daring', 'Surat tertulis tangan', 'Rapat tatap muka', 'B', null],
            ['Tujuan utama SPBE adalah…', 'Mengurangi jumlah pegawai', 'Mewujudkan tata kelola pemerintahan yang efektif dan layanan berkualitas', 'Menambah anggaran perjalanan', 'Mengganti seluruh regulasi', 'B', null],
        ]);
        $this->soal($t, 'Posttest', [
            ['Dasar hukum SPBE secara nasional adalah…', 'Perpres No. 95 Tahun 2018', 'UU No. 5 Tahun 2014 saja', 'Perda tentang APBD', 'Permendagri tentang arsip', 'A', 'Perpres 95/2018 tentang SPBE.'],
            ['Manfaat interoperabilitas data antarinstansi adalah…', 'Data ganda meningkat', 'Pertukaran data lebih efisien', 'Layanan menjadi lebih lambat', 'Biaya pasti naik', 'B', null],
            ['Aspek "ketersediaan" dalam keamanan informasi berarti…', 'Data hanya dibaca pemilik', 'Data tidak boleh berubah', 'Data dapat diakses saat dibutuhkan', 'Data dihapus berkala', 'C', null],
            ['Kegiatan yang termasuk transformasi digital layanan adalah…', 'Mencetak formulir lebih banyak', 'Menyediakan formulir dan pelacakan layanan daring', 'Menambah loket', 'Memperpanjang jam kerja', 'B', null],
            ['Langkah awal pemda dalam SPBE biasanya…', 'Menyusun arsitektur dan peta rencana SPBE', 'Membeli perangkat sebanyak-banyaknya', 'Menghapus layanan lama', 'Menunda seluruh kebijakan', 'A', null],
        ]);

        // Dian: berjalan (pretest 40%, 2 dari 4 materi)
        $dian = $this->daftar($t, 'dian');
        $this->percobaan($dian, 'Pretest', 2);
        foreach (array_slice($mods, 0, 2) as $m) {
            ModuleCompletion::create(['enrollment_id' => $dian->id, 'training_module_id' => $m->id, 'selesai_at' => now()->subHours(5)]);
        }
        $this->sinkron($dian);

        // Budi: tuntas -> Lulus (belum diajukan sertifikat: uji tombol "Ajukan")
        $budi = $this->daftar($t, 'budi');
        $this->percobaan($budi, 'Pretest', 2, now()->subDays(8));
        $this->percobaan($budi, 'Posttest', 3, now()->subDays(6));   // 60 = KKM
        $this->percobaan($budi, 'Posttest', 4, now()->subDays(5));   // 80 (terbaik)
        foreach ($mods as $m) {
            ModuleCompletion::create(['enrollment_id' => $budi->id, 'training_module_id' => $m->id, 'selesai_at' => now()->subDays(7)]);
        }
        $this->evaluasi($budi, 5, 4, 5, 'Materi runtut dan mudah dipahami.');
        $this->sinkron($budi);

        // Umum1: baru mendaftar
        $this->daftar($t, 'umum1');

        return $t;
    }

    // 2. Webinar (BKPSDM), ada sesi hari ini ------------------------------
    private function pelatihanWebinar(User $admin): Training
    {
        [$t, $baru] = $this->buat('demo-webinar-sosialisasi-manajemen-asn', [
            'kategori' => 'kepemimpinan-manajerial', 'opd_id' => $this->opdId('BKPSDM'), 'created_by' => $admin->id,
            'judul' => 'Webinar Sosialisasi Manajemen ASN dan Sistem Merit',
            'jenis_pelatihan' => 'Webinar', 'target_peserta' => 'ASN', 'kategori_kelas' => 'Umum',
            'deskripsi' => '<p>Sosialisasi kebijakan manajemen ASN, sistem merit, dan pengembangan kompetensi 20 JP per tahun.</p>',
            'total_jp' => 3, 'kuota' => 100, 'perlu_verifikasi' => false, 'kkm_posttest' => 70,
            'min_kehadiran_persen' => 100, 'materi_wajib_sebelum_posttest' => false,
            'tanggal_mulai' => now()->subDay()->toDateString(), 'tanggal_selesai' => now()->addDays(2)->toDateString(),
            'lokasi_atau_link' => 'Zoom Meeting & YouTube Live',
            'link_materi' => 'https://drive.google.com/drive/folders/contoh-materi-webinar',
            'link_virtual_background' => 'https://drive.google.com/drive/folders/contoh-virtual-background',
            'link_youtube' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
            'link_meeting' => 'https://zoom.us/j/98912192983',
            'meeting_info' => 'ID Rapat 989 1219 2983 · Sandi LEVEL2311',
            'tes_setelah_acara' => true,
            'status' => 'Berlangsung',
        ], ['tn' => ['TN-3'], 'vm' => ['Misi 1', 'Misi 2'], 'opd' => ['BKPSDM']]);

        if (! $baru) {
            return $t;
        }

        $kemarin = TrainingSession::create([
            'training_id' => $t->id, 'judul' => 'Sesi 1 — Kebijakan Manajemen ASN', 'tanggal' => now()->subDay()->toDateString(),
            'jam_mulai' => '09:00', 'jam_selesai' => '11:00', 'kode_presensi' => 'WEB001', 'presensi_dibuka' => false,
        ]);
        TrainingSession::create([
            'training_id' => $t->id, 'judul' => 'Sesi 2 — Sistem Merit & Pengembangan Kompetensi', 'tanggal' => now()->toDateString(),
            'jam_mulai' => '00:00', 'jam_selesai' => '23:59', 'kode_presensi' => 'WEB123', 'presensi_dibuka' => true,
        ]);

        // Dian: hadir sesi 1, sesi 2 belum (uji presensi mandiri dengan kode WEB123)
        $dian = $this->daftar($t, 'dian');
        $this->hadir($dian, $kemarin);
        $this->sinkron($dian);

        // Sari: belum hadir sama sekali
        $this->sinkron($this->daftar($t, 'sari'));

        // Agus: hadir sesi 1 (uji rekap manual admin untuk sesi 2)
        $agus = $this->daftar($t, 'agus');
        $this->hadir($agus, $kemarin);
        $this->sinkron($agus);

        return $t;
    }

    private function hadir(Enrollment $e, TrainingSession $s, string $metode = 'Mandiri'): void
    {
        Attendance::create([
            'enrollment_id' => $e->id, 'training_session_id' => $s->id, 'tanggal_presensi' => $s->tanggal,
            'sesi' => $s->judul, 'waktu_hadir' => $s->tanggal->copy()->setTime(9, 5), 'status_kehadiran' => 'Hadir', 'metode' => $metode,
        ]);
    }

    // 3. Pelatihan Teknis kelas Khusus (Diskominfo) -----------------------
    private function pelatihanTeknisKhusus(): Training
    {
        [$t, $baru] = $this->buat('demo-pelatihan-teknis-dais', [
            'kategori' => 'teknis-fungsional', 'opd_id' => $this->opdId('DISKOMINFO'), 'created_by' => $this->u['admin_kominfo']->id,
            'judul' => 'Pelatihan Teknis DAIS (Kelas Khusus)',
            'jenis_pelatihan' => 'Pelatihan Teknis', 'target_peserta' => 'ASN', 'kategori_kelas' => 'Khusus',
            'deskripsi' => '<p>Pelatihan teknis kelas khusus dengan <strong>kuota terbatas</strong> dan passcode dari penyelenggara.</p>',
            'total_jp' => 16, 'kuota' => 5, 'passcode' => 'DAIS2026', 'perlu_verifikasi' => true, 'kkm_posttest' => 70,
            'min_kehadiran_persen' => 75,
            'tanggal_mulai' => now()->addDays(7)->toDateString(), 'tanggal_selesai' => now()->addDays(8)->toDateString(),
            'lokasi_atau_link' => 'Ruang Pelatihan Diskominfo', 'tes_setelah_acara' => true, 'status' => 'Dibuka',
        ], ['tn' => ['TN-3'], 'vm' => ['Misi 2', 'Misi 3'], 'opd' => ['DISKOMINFO']]);

        if (! $baru) {
            return $t;
        }

        TrainingSession::create(['training_id' => $t->id, 'judul' => 'Hari 1', 'tanggal' => now()->addDays(7)->toDateString(), 'kode_presensi' => 'DAIS01', 'presensi_dibuka' => false]);
        TrainingSession::create(['training_id' => $t->id, 'judul' => 'Hari 2', 'tanggal' => now()->addDays(8)->toDateString(), 'kode_presensi' => 'DAIS02', 'presensi_dibuka' => false]);

        $this->soal($t, 'Pretest', [
            ['Data yang telah diolah sehingga bermakna disebut…', 'Informasi', 'Piksel', 'Protokol', 'Perangkat', 'A', null],
            ['Contoh visualisasi data yang tepat untuk tren waktu adalah…', 'Diagram lingkaran', 'Grafik garis', 'Peta pikiran', 'Tabel kosong', 'B', null],
            ['Langkah pertama analisis data yang baik adalah…', 'Membuat kesimpulan', 'Merumuskan pertanyaan dan membersihkan data', 'Mencetak laporan', 'Menghapus data', 'B', null],
        ]);
        $this->soal($t, 'Posttest', [
            ['Pembersihan data (data cleaning) bertujuan untuk…', 'Menambah volume data', 'Meningkatkan kualitas dan konsistensi data', 'Mengubah makna data', 'Menyembunyikan data', 'B', null],
            ['Ukuran yang menggambarkan nilai tengah data adalah…', 'Median', 'Rentang', 'Modus ganda', 'Outlier', 'A', null],
            ['Dashboard yang baik menampilkan…', 'Semua data mentah', 'Indikator kunci yang relevan', 'Hanya warna', 'Tanpa judul', 'B', null],
        ]);

        // Antrean verifikasi: 3 menunggu, 1 ditolak (uji verifikasi massal, kuota 5)
        $this->daftar($t, 'rina', 'Menunggu Verifikasi');
        $this->daftar($t, 'joko', 'Menunggu Verifikasi');
        $this->daftar($t, 'agus', 'Menunggu Verifikasi');
        $this->daftar($t, 'sari', 'Ditolak', 'Surat tugas dari pimpinan belum dilampirkan.');

        return $t;
    }

    // 4. Pelatihan selesai: Lulus, Tidak Lulus, sertifikat ditandatangani --
    private function pelatihanSelesai(User $admin): Training
    {
        [$t, $baru] = $this->buat('demo-pkp-angkatan-i-2026', [
            'kategori' => 'kepemimpinan-manajerial', 'opd_id' => $this->opdId('BKPSDM'), 'created_by' => $admin->id,
            'judul' => 'Pelatihan Kepemimpinan Pengawas (PKP) Angkatan I Tahun 2026',
            'jenis_pelatihan' => 'Klasikal', 'target_peserta' => 'ASN', 'kategori_kelas' => 'Khusus',
            'deskripsi' => '<p>Pelatihan kepemimpinan pengawas dengan rancangan aktualisasi dan aksi perubahan.</p>',
            'total_jp' => 40, 'kuota' => 30, 'passcode' => 'PKP2026', 'perlu_verifikasi' => true, 'kkm_posttest' => 70,
            'maks_percobaan_posttest' => 3, 'min_kehadiran_persen' => 75,
            'tanggal_mulai' => now()->subDays(60)->toDateString(), 'tanggal_selesai' => now()->subDays(40)->toDateString(),
            'lokasi_atau_link' => 'Aula BKPSDM Kulon Progo', 'status' => 'Selesai',
        ], ['tn' => ['TN-3', 'TN-2'], 'vm' => ['Misi 1', 'Misi 3'], 'opd' => ['BKPSDM']]);

        if (! $baru) {
            return $t;
        }

        $this->soal($t, 'Posttest', [
            ['Peran utama pengawas dalam organisasi adalah…', 'Mengawasi dan membimbing pelaksanaan tugas', 'Menetapkan anggaran daerah', 'Menyusun undang-undang', 'Mengganti pimpinan', 'A', null],
            ['Aksi perubahan bertujuan untuk…', 'Menghasilkan perbaikan nyata di unit kerja', 'Mengisi waktu', 'Menambah laporan', 'Menghindari tugas', 'A', null],
            ['Kepemimpinan yang adaptif ditandai dengan…', 'Menolak perubahan', 'Menyesuaikan pendekatan terhadap situasi', 'Tidak mendengar masukan', 'Menunda keputusan', 'B', null],
        ]);

        foreach (['dian' => 3, 'sari' => 3, 'budi' => 3] as $key => $benar) {
            $e = $this->daftar($t, $key);
            $this->percobaan($e, 'Posttest', $benar, now()->subDays(41));
            $this->evaluasi($e, 5, 5, 4, $key === 'dian' ? 'Studi kasus sangat relevan dengan pekerjaan.' : null);
            $this->sinkron($e);
        }

        // Joko: tiga percobaan gagal -> Tidak Lulus
        $joko = $this->daftar($t, 'joko');
        foreach ([1, 1, 2] as $i => $benar) {
            $this->percobaan($joko, 'Posttest', $benar, now()->subDays(44 - $i));
        }
        $this->evaluasi($joko, 4, 4, 4);
        $this->sinkron($joko);

        // Sertifikat: diajukan admin, ditandatangani Kepala BKPSDM (nomor berurutan nyata)
        $hasil = app(SertifikatService::class)->ajukan($t, $admin);
        $service = app(SertifikatService::class);
        PersetujuanTte::where('training_id', $t->id)->where('status_tte', 'Menunggu TTE')->orderBy('id')->get()
            ->each(fn ($p) => $service->tandatangani($p->id, $this->u['kepala_bkpsdm']));

        $this->command?->line("PKP: {$hasil['dibuat']} sertifikat diajukan & ditandatangani.");

        return $t;
    }

    // 5. Pustaka & KRENOVA --------------------------------------------------
    private function pustakaDanKrenova(User $admin, Training $arsipSumber): void
    {
        if (Pustaka::where('judul', 'like', '[DEMO]%')->exists()) {
            $this->command?->line('Dilewati (pustaka demo sudah ada).');

            return;
        }

        Storage::disk('local')->put('pustaka/demo-arsip-aktualisasi.pdf', $this->pdfContoh('Arsip Contoh - Rancangan Aksi Perubahan'));
        $kat = fn ($slug) => TrainingCategory::where('slug', $slug)->value('id');
        $tn = fn (array $k) => TujuanNasional::whereIn('kode', $k)->pluck('id');
        $vm = fn (array $k) => VisiMisiDaerah::whereIn('kode', $k)->pluck('id');

        $arsip = Pustaka::create([
            'uploaded_by' => $admin->id, 'judul' => '[DEMO] Optimalisasi Layanan Administrasi Kependudukan Berbasis Notifikasi Warga',
            'kategori_pustaka' => 'Arsip Pelatihan', 'jenis_arsip' => 'kepemimpinan', 'category_id' => $kat('digital-government'),
            'opd_id' => $this->opdId('BKPSDM'), 'training_id' => $arsipSumber->id, 'penulis_atau_inovator' => 'Agus Prasetyo, S.Sos. (Peserta PKP Angkatan I)',
            'tahun_terbit' => 2026, 'ringkasan' => 'Rancangan aksi perubahan untuk mempercepat layanan dokumen kependudukan melalui notifikasi status berkas kepada warga.',
            'file_dokumen' => 'pustaka/demo-arsip-aktualisasi.pdf', 'potensi_krenova' => true, 'terbuka_umum' => false,
        ]);
        $arsip->tujuanNasional()->sync($tn(['TN-3', 'TN-2']));
        $arsip->visiMisi()->sync($vm(['Misi 2']));
        $arsip->perangkatDaerah()->sync(Opd::whereIn('singkatan', ['DUKCAPIL', 'DISKOMINFO'])->pluck('id'));

        $modul = Pustaka::create([
            'uploaded_by' => $admin->id, 'judul' => '[DEMO] Modul Pengantar SPBE untuk Pemula', 'kategori_pustaka' => 'Modul Diklat',
            'category_id' => $kat('digital-government'), 'opd_id' => $this->opdId('DISKOMINFO'), 'penulis_atau_inovator' => 'Tim Diskominfo',
            'tahun_terbit' => 2026, 'ringkasan' => 'Modul ringkas konsep dasar SPBE (terbuka untuk peserta umum).',
            'tautan_eksternal' => 'https://www.menpan.go.id', 'potensi_krenova' => false, 'terbuka_umum' => true,
        ]);
        $modul->tujuanNasional()->sync($tn(['TN-3']));

        Pustaka::create([
            'uploaded_by' => $admin->id, 'judul' => '[DEMO] Kajian Pemanfaatan Data Terpadu untuk Perencanaan Daerah', 'kategori_pustaka' => 'Jurnal/Kajian',
            'category_id' => $kat('inovasi-krenova'), 'opd_id' => $this->opdId('BAPPERIDA'), 'penulis_atau_inovator' => 'Tim BAPPERIDA',
            'tahun_terbit' => 2025, 'ringkasan' => 'Kajian awal integrasi data lintas OPD.', 'tautan_eksternal' => 'https://kulonprogokab.go.id',
            'potensi_krenova' => true, 'terbuka_umum' => false,
        ])->visiMisi()->sync($vm(['Misi 3']));

        // Ide KRENOVA dengan tahapan kurasi berbeda
        $kurator = $this->u['admin_bapperida'];
        $ide = function (string $judul, string $pengusul, string $status, ?string $catatan, ?Pustaka $sumber) use ($kurator) {
            $i = IdeKrenova::create([
                'pustaka_id' => $sumber?->id, 'diusulkan_oleh' => $this->u[$pengusul]->id, 'opd_id' => $this->u[$pengusul]->opd_id,
                'judul_ide' => $judul, 'sumber_arsip' => $sumber?->judul ?? 'Gagasan mandiri',
                'masalah' => 'Warga kesulitan mengetahui status berkas layanan sehingga sering datang berulang kali ke kantor.',
                'gagasan' => 'Notifikasi otomatis (WhatsApp/aplikasi) pada setiap perubahan status berkas, dilengkapi halaman pelacakan sederhana.',
                'status_kurasi' => $status, 'catatan_kurasi' => $catatan, 'dikurasi_oleh' => $status === 'Diusulkan' ? null : $kurator->id,
            ]);
            $i->riwayat()->create(['status_kurasi' => 'Diusulkan', 'catatan' => 'Ide diajukan.', 'oleh' => $i->diusulkan_oleh]);
            if ($status !== 'Diusulkan') {
                $i->riwayat()->create(['status_kurasi' => $status, 'catatan' => $catatan, 'oleh' => $kurator->id]);
            }

            return $i;
        };
        $ide('Notifikasi Status Berkas Layanan Kependudukan untuk Warga', 'agus', 'Diusulkan', null, $arsip);
        $ide('Kartu Kendali Digital Kolaborasi Kader dan Puskesmas', 'budi', 'Dikurasi', 'Layak dikembangkan; perlu uji coba di satu kapanewon.', $arsip);
        $ide('Dashboard Data Terpadu Perencanaan Daerah', 'rina', 'Masuk KRENOVA', 'Selaras dengan agenda inovasi daerah; masuk daftar KRENOVA tahun berjalan.', null);
    }

    // ------------------------------------------------------------------ util

    /** PDF satu halaman minimal yang valid (untuk menguji penyajian berkas PDF). */
    private function pdfContoh(string $teks): string
    {
        $stream = 'BT /F1 18 Tf 72 760 Td (' . addcslashes($teks, '()\\') . ') Tj ET';
        $objek = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length ' . strlen($stream) . " >>\nstream\n{$stream}\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offset = [];
        foreach ($objek as $i => $o) {
            $offset[$i + 1] = strlen($pdf);
            $pdf .= ($i + 1) . " 0 obj\n{$o}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objek) + 1) . "\n0000000000 65535 f \n";
        foreach ($offset as $off) {
            $pdf .= sprintf("%010d 00000 n \n", $off);
        }

        return $pdf . 'trailer' . "\n<< /Size " . (count($objek) + 1) . " /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
    }
}
