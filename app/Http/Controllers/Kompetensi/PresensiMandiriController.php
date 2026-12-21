<?php

namespace App\Http\Controllers\Kompetensi;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\TrainingSession;
use App\Services\KelulusanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PresensiMandiriController extends Controller
{
    /** Peserta mengisi daftar hadir sendiri dengan kode sesi dari penyelenggara. */
    public function store(Request $request, int $id, KelulusanService $kelulusan): RedirectResponse
    {
        $data = $request->validate([
            'sesi_id' => ['required', 'integer'],
            'kode' => ['nullable', 'string', 'max:8'],
        ]);

        $enrollment = Enrollment::where('training_id', $id)
            ->where('user_id', $request->user()->id)
            ->where('status_pendaftaran', 'Diterima')
            ->first();

        if (! $enrollment) {
            return back()->with('error', 'Presensi hanya untuk peserta dengan status pendaftaran Diterima.');
        }

        $sesi = TrainingSession::where('training_id', $id)->find($data['sesi_id']);
        if (! $sesi) {
            return back()->with('error', 'Sesi tidak ditemukan.');
        }

        if ($alasan = $sesi->alasanTutup()) {
            return back()->with('error', $alasan);
        }

        if ($sesi->wajib_kode && ! hash_equals($sesi->kode_presensi, strtoupper(trim((string) ($data['kode'] ?? ''))))) {
            return back()->with('error', 'Kode presensi tidak sesuai.');
        }

        $ada = Attendance::where('training_session_id', $sesi->id)->where('enrollment_id', $enrollment->id)->first();
        if ($ada && $ada->status_kehadiran !== 'Alpha') {
            return back()->with('error', 'Kehadiran Anda pada sesi ini sudah tercatat (' . $ada->status_kehadiran . ').');
        }

        Attendance::updateOrCreate(
            ['training_session_id' => $sesi->id, 'enrollment_id' => $enrollment->id],
            [
                'tanggal_presensi' => $sesi->tanggal,
                'sesi' => $sesi->judul,
                'status_kehadiran' => 'Hadir',
                'waktu_hadir' => now(),
                'metode' => 'Mandiri',
            ]
        );

        $kelulusan->sinkron($enrollment);

        return back()->with('success', 'Presensi berhasil: ' . $sesi->judul . '.');
    }
}
