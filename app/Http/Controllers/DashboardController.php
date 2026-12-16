<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Models\IdeKrenova;
use App\Models\Opd;
use App\Models\PersetujuanTte;
use App\Models\Pustaka;
use App\Models\Training;
use App\Models\TrainingSession;
use App\Models\User;
use App\Models\VisiMisiDaerah;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const AKTIF = ['Diterima', 'Lulus', 'Tidak Lulus'];

    public function index(Request $request): View
    {
        $u = $request->user();

        return match ($u->role) {
            'superadmin' => $this->pengelola($u, null, true),
            'admin_opd' => $this->pengelola($u, $u->opd_id ? (int) $u->opd_id : null, false),
            'kepala_opd' => $this->kepala($u),
            default => $this->peserta($u),
        };
    }

    private function sesiPelatihanQuery(): Builder
    {
        if (! Schema::hasTable('training_sessions')) {
            return TrainingSession::query()->whereRaw('1 = 0');
        }

        return TrainingSession::query();
    }

    // ------------------------------------------------------------------ ASN & Umum

    private function peserta(User $u): View
    {
        $enrollments = Enrollment::with('training')
            ->where('user_id', $u->id)
            ->where('status_pendaftaran', '!=', 'Ditolak')
            ->latest('id')->get();

        $sertifikat = Certificate::with('enrollment.training')
            ->whereIn('enrollment_id', $enrollments->pluck('id'))
            ->where('status_tte', 'Ditandatangani')
            ->latest('tte_signed_at')->get();

        $jadwal = $this->sesiPelatihanQuery()
            ->with('training')
            ->whereIn('training_id', $enrollments->where('status_pendaftaran', 'Diterima')->pluck('training_id'))
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')->orderBy('jam_mulai')
            ->take(5)->get();

        $pernahDaftar = Enrollment::where('user_id', $u->id)->pluck('training_id');
        $target = $u->role === 'umum' ? ['Umum', 'Semua'] : ['ASN', 'Semua'];

        $terbuka = Training::with('category')
            ->withCount(['enrollments as terisi_count' => fn ($q) => $q->where('status_pendaftaran', '!=', 'Ditolak')])
            ->where('status', 'Dibuka')
            ->whereIn('target_peserta', $target)
            ->whereNotIn('id', $pernahDaftar)
            ->latest('id')->take(6)->get();

        return view('dashboard.peserta', [
            'user' => $u,
            'berjalan' => $enrollments->whereIn('status_pendaftaran', ['Menunggu Verifikasi', 'Diterima'])->take(5),
            'jumlahLulus' => $enrollments->where('status_pendaftaran', 'Lulus')->count(),
            'jumlahIkut' => $enrollments->count(),
            'sertifikat' => $sertifikat,
            'totalJp' => (int) $sertifikat->sum('jumlah_jp'),
            'jadwal' => $jadwal,
            'terbuka' => $terbuka,
        ]);
    }

    // ------------------------------------------------------------------ Superadmin & Admin OPD

    private function pengelola(User $u, ?int $opdId, bool $semua): View
    {
        if (! $semua && ! $opdId) {
            return view('dashboard.pengelola', ['user' => $u, 'tanpaOpd' => true, 'semua' => false]);
        }

        $tr = fn ($q) => $semua ? $q : $q->where('opd_id', $opdId);
        $enr = fn () => Enrollment::whereHas('training', $tr);
        $cert = fn () => Certificate::whereHas('enrollment.training', $tr);

        $perluDiajukan = fn () => $enr()->where('status_pendaftaran', 'Lulus')->where(
            fn ($q) => $q->whereDoesntHave('certificate')->orWhereHas('certificate', fn ($c) => $c->where('status_tte', 'Ditolak'))
        );

        $data = [
            'user' => $u,
            'semua' => $semua,
            'tanpaOpd' => false,
            'stat' => [
                'pelatihan_aktif' => Training::where($tr)->whereIn('status', ['Dibuka', 'Berlangsung'])->count(),
                'pelatihan_total' => Training::where($tr)->count(),
                'peserta_aktif' => $enr()->whereIn('status_pendaftaran', self::AKTIF)->count(),
                'menunggu_verifikasi' => $enr()->where('status_pendaftaran', 'Menunggu Verifikasi')->count(),
                'lulus' => $enr()->where('status_pendaftaran', 'Lulus')->count(),
                'menunggu_tte' => $cert()->where('status_tte', 'Menunggu TTE')->count(),
                'sertifikat_terbit' => $cert()->where('status_tte', 'Ditandatangani')->count(),
                'perlu_diajukan' => $perluDiajukan()->count(),
            ],
            // Tindakan: pendaftar menunggu verifikasi per pelatihan
            'antreanVerifikasi' => $enr()->where('status_pendaftaran', 'Menunggu Verifikasi')
                ->selectRaw('training_id, count(*) as n')->groupBy('training_id')->with('training:id,judul')->get(),
            'antreanSertifikat' => $perluDiajukan()
                ->selectRaw('training_id, count(*) as n')->groupBy('training_id')->with('training:id,judul')->get(),
            'sesiHariIni' => $this->sesiPelatihanQuery()
                ->with('training:id,judul')
                ->whereDate('tanggal', today())->whereHas('training', $tr)->orderBy('jam_mulai')->get(),
            'terbaru' => Training::with('category')
                ->withCount(['enrollments as terisi_count' => fn ($q) => $q->where('status_pendaftaran', '!=', 'Ditolak')])
                ->where($tr)->latest('id')->take(6)->get(),
        ];

        if ($semua) {
            $data += $this->analitik();
        }

        return view('dashboard.pengelola', $data);
    }

    /** Sebaran materi menurut dimensi klasifikasi, tren, dan kualitas data (Superadmin). */
    private function analitik(): array
    {
        $perKategori = DB::table('trainings as t')
            ->leftJoin('training_categories as c', 'c.id', '=', 't.category_id')
            ->where('t.status', '!=', 'Draft')
            ->selectRaw("coalesce(c.nama_kategori, 'Tanpa kategori') as nama, count(*) as n")
            ->groupByRaw("coalesce(c.nama_kategori, 'Tanpa kategori')")->orderByDesc('n')->limit(8)->get();

        $perTujuan = DB::table('tujuan_nasional as tn')
            ->leftJoin('tujuan_nasional_item as i', fn ($j) => $j->on('i.tujuan_nasional_id', '=', 'tn.id')->where('i.item_type', 'training'))
            ->where('tn.is_active', true)
            ->groupBy('tn.id', 'tn.nama', 'tn.urutan')->orderBy('tn.urutan')
            ->selectRaw('tn.nama as nama, count(i.id) as n')->get();

        $perVisi = DB::table('visi_misi_daerah as v')
            ->leftJoin('visi_misi_item as i', fn ($j) => $j->on('i.visi_misi_daerah_id', '=', 'v.id')->where('i.item_type', 'training'))
            ->where('v.is_active', true)
            ->groupBy('v.id', 'v.kode', 'v.urutan')->orderBy('v.urutan')
            ->selectRaw('v.kode as nama, count(i.id) as n')->get();

        $perOpd = DB::table('trainings as t')
            ->join('opds as o', 'o.id', '=', 't.opd_id')
            ->where('t.status', '!=', 'Draft')
            ->selectRaw('coalesce(o.singkatan, o.nama_opd) as nama, count(*) as n')
            ->groupBy('o.id', 'o.singkatan', 'o.nama_opd')->orderByDesc('n')->limit(8)->get();

        $bulan = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->format('Y-m'))->values();
        $perBulan = Enrollment::where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bln, count(*) as n")->groupBy('bln')->pluck('n', 'bln');
        $tren = $bulan->map(fn ($b) => (object) [
            'nama' => \Carbon\Carbon::createFromFormat('Y-m', $b)->locale('id')->translatedFormat('M Y'),
            'n' => (int) ($perBulan[$b] ?? 0),
        ]);

        $eval = Evaluation::selectRaw('count(*) as n, avg(rating_materi) as materi, avg(rating_narasumber) as narasumber, avg(rating_penyelenggaraan) as penyelenggaraan')->first();

        return [
            'perKategori' => $perKategori,
            'perTujuan' => $perTujuan,
            'perVisi' => $perVisi,
            'perOpd' => $perOpd,
            'tren' => $tren,
            'eval' => $eval,
            'ringkasPustaka' => [
                'pustaka' => Pustaka::count(),
                'potensi' => Pustaka::where('potensi_krenova', true)->count(),
                'ide_baru' => IdeKrenova::where('status_kurasi', 'Diusulkan')->count(),
            ],
            'opdAktif' => Opd::where('is_active', true)->count(),
            'peringatan' => array_values(array_filter([
                VisiMisiDaerah::count() === 0 ? ['Visi-Misi Daerah belum diisi.', route('superadmin.master.list', 'visi-misi')] : null,
                ($n = Training::where('status', '!=', 'Draft')->whereDoesntHave('tujuanNasional')->count()) > 0
                    ? ["{$n} pelatihan belum memiliki klasifikasi Tujuan Nasional.", route('kompetensi.katalog.index')] : null,
                ($n = Opd::where('is_active', true)->whereNull('singkatan')->count()) > 0
                    ? ["{$n} OPD aktif belum memiliki singkatan (dipakai pada nomor sertifikat).", route('superadmin.master.list', 'opd')] : null,
            ])),
        ];
    }

    // ------------------------------------------------------------------ Kepala OPD

    private function kepala(User $u): View
    {
        $opdId = $u->opd_id ? (int) $u->opd_id : null;
        $dasar = PersetujuanTte::where('jenis_dokumen', 'sertifikat')->where('opd_id', $opdId ?: 0);
        $status = (clone $dasar)->selectRaw('status_tte, count(*) as n')->groupBy('status_tte')->pluck('n', 'status_tte');

        $tr = fn ($q) => $q->where('opd_id', $opdId ?: 0);

        return view('dashboard.kepala-opd', [
            'user' => $u,
            'opdId' => $opdId,
            'stat' => [
                'menunggu' => (int) ($status['Menunggu TTE'] ?? 0),
                'ditandatangani' => (int) ($status['Ditandatangani'] ?? 0),
                'ditolak' => (int) ($status['Ditolak'] ?? 0),
                'pelatihan_berjalan' => Training::where($tr)->whereIn('status', ['Dibuka', 'Berlangsung'])->count(),
                'peserta_aktif' => Enrollment::whereHas('training', $tr)->whereIn('status_pendaftaran', self::AKTIF)->count(),
                'lulus' => Enrollment::whereHas('training', $tr)->where('status_pendaftaran', 'Lulus')->count(),
            ],
            'antrean' => (clone $dasar)->where('status_tte', 'Menunggu TTE')
                ->selectRaw('training_id, count(*) as n')->groupBy('training_id')->with('training:id,judul,total_jp')->get(),
            'terbaru' => (clone $dasar)->where('status_tte', 'Ditandatangani')
                ->with(['user:id,name', 'training:id,judul', 'certificate'])->latest('tte_signed_at')->take(5)->get(),
        ]);
    }
}