<?php

namespace App\Http\Controllers\Kompetensi;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Services\KelulusanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EvaluasiController extends Controller
{
    /** Evaluasi penyelenggaraan pelatihan oleh peserta (sekali isi, dapat diperbarui). */
    public function store(Request $request, int $id, KelulusanService $kelulusan): RedirectResponse
    {
        $enrollment = Enrollment::with('training')
            ->where('training_id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $kembali = redirect()->route('kompetensi.ruang-belajar.index', ['katalog' => $id]);

        if (! in_array($enrollment->status_pendaftaran, ['Diterima', 'Lulus', 'Tidak Lulus'], true)) {
            return $kembali->with('error', 'Evaluasi hanya untuk peserta yang sudah diterima.');
        }
        if ($enrollment->training->tanggal_mulai->isFuture()) {
            return $kembali->with('error', 'Evaluasi dibuka mulai ' . $enrollment->training->tanggal_mulai->format('d/m/Y') . '.');
        }

        $data = $request->validate([
            'rating_materi' => ['required', 'integer', 'between:1,5'],
            'rating_narasumber' => ['required', 'integer', 'between:1,5'],
            'rating_penyelenggaraan' => ['required', 'integer', 'between:1,5'],
            'saran_masukan' => ['nullable', 'string', 'max:1000'],
        ]);

        Evaluation::updateOrCreate(['enrollment_id' => $enrollment->id], $data);
        $enrollment->update(['sudah_evaluasi' => true]);
        $kelulusan->sinkron($enrollment);

        return $kembali->with('success', 'Terima kasih, evaluasi penyelenggaraan tersimpan.');
    }
}
