<?php

namespace App\Http\Controllers\Kompetensi;

use App\Exceptions\TesException;
use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Enrollment;
use App\Services\TesService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TesController extends Controller
{
    private const TIPE = ['pretest' => 'Pretest', 'posttest' => 'Posttest'];

    private function enrollment(Request $request, int $id): Enrollment
    {
        return Enrollment::with('training')
            ->where('training_id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();
    }

    public function mulai(Request $request, int $id, string $tipe, TesService $service): View|RedirectResponse
    {
        $label = self::TIPE[$tipe] ?? abort(404);
        $enrollment = $this->enrollment($request, $id);

        try {
            $attempt = $service->mulai($enrollment, $label);
        } catch (TesException $e) {
            return redirect()->route('kompetensi.ruang-belajar.index', ['katalog' => $id])->with('error', $e->getMessage());
        }

        // Soal ditampilkan sesuai urutan percobaan; kunci jawaban tidak pernah dikirim ke peserta
        $soals = Assessment::whereIn('id', $attempt->soal_order)
            ->get(['id', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d'])
            ->keyBy('id');
        $soals = collect($attempt->soal_order)->map(fn ($sid) => $soals[$sid] ?? null)->filter()->values();

        return view('kompetensi.tes', [
            'training' => $enrollment->training,
            'tipe' => $label,
            'slug' => $tipe,
            'attempt' => $attempt,
            'soals' => $soals,
            'tenggat' => $service->tenggat($attempt, $enrollment),
        ]);
    }

    public function kirim(Request $request, int $id, string $tipe, TesService $service): RedirectResponse
    {
        $label = self::TIPE[$tipe] ?? abort(404);
        $enrollment = $this->enrollment($request, $id);

        $data = $request->validate([
            'attempt_id' => ['required', 'integer'],
            'jawaban' => ['nullable', 'array'],
            'jawaban.*' => ['nullable', 'string', 'max:1'],
        ]);

        try {
            $attempt = $service->kirim($enrollment, $label, (int) $data['attempt_id'], $data['jawaban'] ?? []);
        } catch (TesException $e) {
            return redirect()->route('kompetensi.ruang-belajar.index', ['katalog' => $id])->with('error', $e->getMessage());
        }

        $pesan = "{$label} terkirim. Nilai Anda: " . number_format($attempt->nilai, 2, ',', '.') . " ({$attempt->benar}/{$attempt->total} benar).";
        if ($label === 'Posttest') {
            $pesan .= $attempt->nilai >= (float) $enrollment->training->kkm_posttest
                ? ' Nilai mencapai KKM.'
                : ' Nilai belum mencapai KKM (' . (float) $enrollment->training->kkm_posttest . ').';
        }

        return redirect()->route('kompetensi.ruang-belajar.index', ['katalog' => $id])->with('success', $pesan);
    }
}
