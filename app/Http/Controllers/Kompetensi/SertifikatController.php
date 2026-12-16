<?php

namespace App\Http\Controllers\Kompetensi;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Services\SertifikatPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SertifikatController extends Controller
{
    /** Sertifikat milik peserta yang login. */
    public function index(Request $request): View
    {
        $peserta = Enrollment::with(['training', 'certificate'])
            ->where('user_id', $request->user()->id)
            ->where('status_pendaftaran', 'Lulus')
            ->orderByDesc('id')
            ->get();

        return view('kompetensi.sertifikat', compact('peserta'));
    }

    public function unduh(Request $request, int $id, SertifikatPdfService $pdf)
    {
        $cert = Certificate::with(['enrollment.user', 'enrollment.training'])->findOrFail($id);
        $user = $request->user();
        $training = $cert->enrollment->training;

        $berhak = $cert->enrollment->user_id === $user->id
            || $user->bisaKelola($training)
            || ($user->role === 'kepala_opd' && $user->opd_id && (int) $user->opd_id === (int) $training->opd_id);
        abort_unless($berhak, 403);

        abort_unless($cert->ditandatangani(), 404, 'Sertifikat belum ditandatangani.');

        $nama = 'sertifikat-' . Str::slug($cert->enrollment->user->name) . '-' . Str::slug($training->judul) . '.pdf';

        return response($pdf->render($cert), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => ($request->boolean('unduh') ? 'attachment' : 'inline') . '; filename="' . Str::limit($nama, 120, '') . '"',
        ]);
    }
}
