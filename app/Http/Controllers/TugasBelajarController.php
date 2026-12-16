<?php

namespace App\Http\Controllers;

use App\Models\StudyLeave;
use App\Models\StudyLeaveDocument;
use App\Models\StudyLeaveLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TugasBelajarController extends Controller
{
    /**
     * Daftar 6 dokumen wajib persyaratan Tugas Belajar
     */
    public static function daftarDokumenWajib(): array
    {
        return [
            'sk_cpns_pns'       => 'SK CPNS & SK PNS (Terakhir)',
            'skp_2_tahun'       => 'Penilaian SKP (2 Tahun Terakhir)',
            'ijazah_transkrip'  => 'Ijazah & Transkrip Nilai Terakhir',
            'rekomendasi_atasan'=> 'Surat Rekomendasi Atasan Langsung / Kepala OPD',
            'loa_universitas'   => 'Surat Penerimaan (LoA) dari Perguruan Tinggi',
            'proposal_tubel'    => 'Proposal Rencana Tugas Belajar',
        ];
    }

    // --- HALAMAN INFO & PERSYARATAN (ASN) ---

    public function info()
    {
        $dokumenWajib = self::daftarDokumenWajib();
        return view('modules.tugas-belajar.info', compact('dokumenWajib'));
    }

    // --- PENGAJUAN TUGAS BELAJAR MULTI-STEP (ASN) ---

    public function create()
    {
        $user = Auth::user()->load('opd');
        $dokumenWajib = self::daftarDokumenWajib();

        // Cek apakah ASN masih memiliki pengajuan aktif
        $pengajuanAktif = StudyLeave::where('user_id', $user->id)
            ->whereNotIn('status_pengajuan', ['Selesai Studi', 'Ditolak'])
            ->first();

        return view('modules.tugas-belajar.pengajuan', compact('user', 'dokumenWajib', 'pengajuanAktif'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->opd_id) {
            return back()->with('error', 'Data OPD Anda belum terdaftar. Hubungi Admin BKPSDM.');
        }

        $validated = $request->validate([
            'jenjang_studi'      => ['required', 'in:D4,S1,S2,S3,Spesialis'],
            'jenis_pendanaan'    => ['required', 'in:APBD,APBN/Beasiswa,Mandiri'],
            'universitas_tujuan' => ['required', 'string', 'max:255'],
            'program_studi'      => ['required', 'string', 'max:255'],
            'akreditasi_prodi'   => ['required', 'string', 'max:10'],
            'rencana_mulai'      => ['required', 'date'],
            'rencana_selesai'    => ['required', 'date', 'after:rencana_mulai'],
            'dokumen'            => ['required', 'array'],
            'dokumen.*'          => ['required', 'file', 'mimes:pdf', 'max:5120'], // Maks 5MB PDF
        ], [
            'dokumen.*.required' => 'Semua dokumen persyaratan wajib diunggah.',
            'dokumen.*.mimes'    => 'Format dokumen harus berupa PDF.',
            'dokumen.*.max'      => 'Ukuran maksimal setiap file PDF adalah 5 MB.',
        ]);

        $dokumenWajib = self::daftarDokumenWajib();
        foreach (array_keys($dokumenWajib) as $key) {
            if (!$request->hasFile("dokumen.{$key}")) {
                return back()->withInput()->with('error', "Dokumen \"{$dokumenWajib[$key]}\" wajib diunggah.");
            }
        }

        DB::transaction(function () use ($validated, $request, $user, $dokumenWajib) {
            $urutan = StudyLeave::whereYear('created_at', now()->year)->count() + 1;
            $noReg = sprintf('TB/%s/KLP/%03d', now()->year, $urutan);

            $studyLeave = StudyLeave::create([
                'nomor_registrasi'   => $noReg,
                'user_id'            => $user->id,
                'opd_id'             => $user->opd_id,
                'jenjang_studi'      => $validated['jenjang_studi'],
                'jenis_pendanaan'    => $validated['jenis_pendanaan'],
                'universitas_tujuan' => $validated['universitas_tujuan'],
                'program_studi'      => $validated['program_studi'],
                'akreditasi_prodi'   => strtoupper($validated['akreditasi_prodi']),
                'rencana_mulai'      => $validated['rencana_mulai'],
                'rencana_selesai'    => $validated['rencana_selesai'],
                'status_pengajuan'   => 'Menunggu Verifikasi OPD',
            ]);

            foreach ($dokumenWajib as $key => $label) {
                $path = $request->file("dokumen.{$key}")->store("tugas-belajar/{$studyLeave->id}", 'public');

                StudyLeaveDocument::create([
                    'study_leave_id'    => $studyLeave->id,
                    'jenis_dokumen'     => $label,
                    'file_path'         => $path,
                    'status_verifikasi' => 'Belum Diverifikasi',
                ]);
            }

            StudyLeaveLog::create([
                'study_leave_id' => $studyLeave->id,
                'actor_id'       => $user->id,
                'aktivitas'      => 'Pengajuan Disubmit Oleh Pemohon',
                'keterangan'     => "Nomor registrasi {$noReg} diterbitkan dan diteruskan ke Admin OPD.",
            ]);
        });

        return redirect()->route('tubel.status')
            ->with('success', 'Pengajuan Tugas Belajar berhasil dikirim dan sedang menunggu verifikasi OPD.');
    }

    // --- PELACAKAN STATUS & REVISI DOKUMEN (ASN) ---

    public function status()
    {
        $studyLeave = StudyLeave::with(['documents', 'logs.actor', 'opd'])
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        return view('modules.tugas-belajar.status', compact('studyLeave'));
    }

    public function reuploadDokumen(Request $request, StudyLeaveDocument $document)
    {
        $studyLeave = $document->studyLeave;

        if ($studyLeave->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'file_revisi' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $newPath = $request->file('file_revisi')->store("tugas-belajar/{$studyLeave->id}", 'public');

        $document->update([
            'file_path'         => $newPath,
            'status_verifikasi' => 'Belum Diverifikasi',
            'catatan'           => null,
        ]);

        // Jika seluruh dokumen yang perlu diperbaiki sudah diunggah ulang, kembalikan ke antrean verifikasi
        $masihPerluRevisi = $studyLeave->documents()
            ->where('status_verifikasi', 'Perlu Diperbaiki')
            ->exists();

        if (!$masihPerluRevisi && $studyLeave->status_pengajuan === 'Perlu Perbaikan') {
            $studyLeave->update(['status_pengajuan' => 'Verifikasi BKPSDM']);

            StudyLeaveLog::create([
                'study_leave_id' => $studyLeave->id,
                'actor_id'       => Auth::id(),
                'aktivitas'      => 'Dokumen Perbaikan Diunggah Ulang',
                'keterangan'     => 'Pemohon telah melengkapi revisi dokumen dan meneruskan kembali ke verifikator.',
            ]);
        }

        return back()->with('success', "Dokumen \"{$document->jenis_dokumen}\" berhasil diperbarui.");
    }

    // --- VERIFIKASI BERJENJANG & PERSETUJUAN TTE (ADMIN OPD, SUPERADMIN, KEPALA OPD) ---

    public function verifikasiIndex(Request $request)
    {
        $user = Auth::user();
        $query = StudyLeave::with(['user.opd', 'documents', 'logs.actor'])->latest();

        // Pembatasan cakupan OPD untuk Admin OPD
        if ($user->role === 'admin_opd') {
            $query->where('opd_id', $user->opd_id);
        }

        if ($request->filled('status')) {
            $query->where('status_pengajuan', $request->status);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_registrasi', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%")->orWhere('nip', 'like', "%{$search}%"));
            });
        }

        $pengajuans = $query->get();

        // Statistik ringkas
        $baseStat = StudyLeave::query();
        if ($user->role === 'admin_opd') {
            $baseStat->where('opd_id', $user->opd_id);
        }

        $stats = [
            'pending'  => (clone $baseStat)->whereIn('status_pengajuan', ['Menunggu Verifikasi OPD', 'Verifikasi BKPSDM'])->count(),
            'revisi'   => (clone $baseStat)->where('status_pengajuan', 'Perlu Perbaikan')->count(),
            'siap_tte' => (clone $baseStat)->where('status_pengajuan', 'Menunggu TTE SK')->count(),
            'disetujui'=> (clone $baseStat)->whereIn('status_pengajuan', ['Disetujui / Aktif Studi', 'Selesai Studi'])->count(),
        ];

        return view('modules.tugas-belajar.verifikasi', compact('pengajuans', 'stats'));
    }

    public function prosesVerifikasi(Request $request, StudyLeave $studyLeave)
    {
        $user = Auth::user();

        if ($user->role === 'admin_opd' && $studyLeave->opd_id !== $user->opd_id) {
            abort(403, 'Anda hanya dapat memverifikasi pengajuan ASN di OPD Anda.');
        }

        $request->validate([
            'aksi'                => ['required', 'in:setujui,revisi,tolak,tte'],
            'catatan_verifikasi'  => ['nullable', 'string', 'max:1000'],
            'nomor_sk'            => ['required_if:aksi,tte', 'nullable', 'string', 'max:100'],
            'dokumen_status'      => ['nullable', 'array'],
            'dokumen_catatan'     => ['nullable', 'array'],
        ]);

        DB::transaction(function () use ($request, $studyLeave, $user) {
            // Simpan hasil pemeriksaan per dokumen jika dikirimkan
            if ($request->filled('dokumen_status')) {
                foreach ($request->dokumen_status as $docId => $statusDoc) {
                    StudyLeaveDocument::where('id', $docId)
                        ->where('study_leave_id', $studyLeave->id)
                        ->update([
                            'status_verifikasi' => $statusDoc,
                            'catatan'           => $request->dokumen_catatan[$docId] ?? null,
                        ]);
                }
            }

            $statusBaru = $studyLeave->status_pengajuan;
            $aktivitasLog = '';

            if ($request->aksi === 'setujui') {
                // Tandai dokumen belum diverifikasi menjadi lolos
                $studyLeave->documents()
                    ->where('status_verifikasi', 'Belum Diverifikasi')
                    ->update(['status_verifikasi' => 'Lolos Verifikasi']);

                if ($studyLeave->status_pengajuan === 'Menunggu Verifikasi OPD') {
                    $statusBaru = 'Verifikasi BKPSDM';
                    $aktivitasLog = 'Usulan Diverifikasi oleh Admin OPD (Diteruskan ke BKPSDM)';
                } else {
                    $statusBaru = 'Menunggu TTE SK';
                    $aktivitasLog = 'Verifikasi Administrasi & Akademik BKPSDM Selesai (Siap TTE SK)';
                }
            } elseif ($request->aksi === 'revisi') {
                $statusBaru = 'Perlu Perbaikan';
                $aktivitasLog = 'Dikembalikan untuk Perbaikan Dokumen';
            } elseif ($request->aksi === 'tolak') {
                $statusBaru = 'Ditolak';
                $aktivitasLog = 'Permohonan Tugas Belajar Ditolak';
            } elseif ($request->aksi === 'tte') {
                $statusBaru = 'Disetujui / Aktif Studi';
                $aktivitasLog = 'SK Tugas Belajar Ditandatangani Secara Elektronik (TTE)';
            }

            $studyLeave->update([
                'status_pengajuan'   => $statusBaru,
                'catatan_verifikasi' => $request->catatan_verifikasi,
                'nomor_sk'           => $request->aksi === 'tte' ? $request->nomor_sk : $studyLeave->nomor_sk,
                'tte_approved_at'    => $request->aksi === 'tte' ? now() : $studyLeave->tte_approved_at,
            ]);

            StudyLeaveLog::create([
                'study_leave_id' => $studyLeave->id,
                'actor_id'       => $user->id,
                'aktivitas'      => $aktivitasLog,
                'keterangan'     => $request->catatan_verifikasi,
            ]);
        });

        return back()->with('success', 'Status pengajuan Tugas Belajar berhasil diperbarui.');
    }

    // --- RIWAYAT TUGAS BELAJAR ---

    public function riwayat(Request $request)
    {
        $user = Auth::user();
        $query = StudyLeave::with(['user.opd'])->latest();

        if ($user->role === 'asn') {
            $query->where('user_id', $user->id);
        } elseif ($user->role === 'admin_opd') {
            $query->where('opd_id', $user->opd_id);
        }

        if ($request->filled('jenjang')) {
            $query->where('jenjang_studi', $request->jenjang);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        if ($request->filled('status')) {
            $query->where('status_pengajuan', $request->status);
        }

        $riwayats = $query->paginate(10)->withQueryString();

        return view('modules.tugas-belajar.riwayat', compact('riwayats'));
    }
}