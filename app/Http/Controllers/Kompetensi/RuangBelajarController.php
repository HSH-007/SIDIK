<?php

namespace App\Http\Controllers\Kompetensi;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Services\KelulusanService;
use App\Services\TesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RuangBelajarController extends Controller
{
    public function index(Request $request, KelulusanService $kelulusan, TesService $tes): View
    {
        $user = $request->user();

        $enrollments = Enrollment::with('training')
            ->where('user_id', $user->id)
            ->whereNotIn('status_pendaftaran', ['Ditolak'])
            ->orderByDesc('id')
            ->get();

        $pilihId = $request->integer('katalog') ?: $request->integer('training_id');
        // Tidak ada pilihan otomatis: menu kanan muncul setelah peserta memilih pelatihan di daftar kiri
        $aktif = $pilihId ? $enrollments->firstWhere('training_id', $pilihId) : null;

        $data = ['enrollments' => $enrollments, 'aktif' => $aktif];

        if ($aktif) {
            $t = $aktif->training;
            $diterima = in_array($aktif->status_pendaftaran, ['Diterima', 'Lulus', 'Tidak Lulus'], true);

            $data += [
                'modules' => $t->modules()->get(),
                'materiSelesai' => $aktif->moduleCompletions()->pluck('training_module_id')->all(),
                'sessions' => $t->sessions()->get(),
                'kehadiran' => Attendance::where('enrollment_id', $aktif->id)->get()->keyBy('training_session_id'),
                'evaluasi' => Evaluation::where('enrollment_id', $aktif->id)->first(),
                'sertifikat' => Certificate::where('enrollment_id', $aktif->id)->first(),
                'ringkasan' => $diterima ? $kelulusan->ringkasan($aktif) : null,
                'diterima' => $diterima,
                'alasanPre' => $diterima ? $tes->alasanTidakBisa($aktif, 'Pretest') : null,
                'alasanPost' => $diterima ? $tes->alasanTidakBisa($aktif, 'Posttest') : null,
                'alasanEvaluasi' => $diterima ? $t->alasanTesTutup() : null,
            ];
        }

        return view('kompetensi.ruang-belajar', $data);
    }
}
