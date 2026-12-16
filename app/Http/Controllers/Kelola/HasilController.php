<?php

namespace App\Http\Controllers\Kelola;

use App\Exceptions\SertifikatException;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Services\KelulusanService;
use App\Services\SertifikatService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HasilController extends Controller
{
    use ResolvesTraining;

    private const STATUS = ['Diterima', 'Lulus', 'Tidak Lulus'];

    private function peserta($training)
    {
        return Enrollment::with(['user.opd', 'certificate'])
            ->withCount([
                'attempts as percobaan_posttest' => fn ($q) => $q->where('tipe', 'Posttest')->whereNotNull('selesai_at'),
                'attendances as hadir_count' => fn ($q) => $q->where('status_kehadiran', 'Hadir'),
            ])
            ->where('training_id', $training->id)
            ->whereIn('status_pendaftaran', self::STATUS)
            ->get()
            ->sortBy(fn ($e) => mb_strtolower($e->user->name))
            ->values();
    }

    public function index(int $id): View
    {
        $training = $this->kelolaTraining($id);
        $peserta = $this->peserta($training);

        $eval = Evaluation::whereIn('enrollment_id', $peserta->pluck('id'));
        $rata = (clone $eval)->selectRaw('count(*) as n, avg(rating_materi) as materi, avg(rating_narasumber) as narasumber, avg(rating_penyelenggaraan) as penyelenggaraan')->first();
        $saran = (clone $eval)->whereNotNull('saran_masukan')->where('saran_masukan', '!=', '')->latest()->limit(50)->pluck('saran_masukan');

        return view('kelola.hasil', [
            'training' => $training,
            'peserta' => $peserta,
            'totalSesi' => $training->sessions()->count(),
            'rata' => $rata,
            'saran' => $saran,
            'lulus' => $peserta->where('status_pendaftaran', 'Lulus')->count(),
            'bisaDiajukan' => $peserta->where('status_pendaftaran', 'Lulus')
                ->filter(fn ($e) => ! $e->certificate || $e->certificate->status_tte === 'Ditolak')->count(),
        ]);
    }

    public function sinkron(int $id, KelulusanService $kelulusan)
    {
        $training = $this->kelolaTraining($id);
        $this->peserta($training)->each(fn ($e) => $kelulusan->sinkron($e));

        return back()->with('success', 'Status kelulusan dihitung ulang.');
    }

    public function ajukanSertifikat(int $id, SertifikatService $service): RedirectResponse
    {
        $training = $this->kelolaTraining($id);

        try {
            $hasil = $service->ajukan($training, auth()->user());
        } catch (SertifikatException $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($hasil['dibuat'] === 0) {
            return back()->with('error', 'Tidak ada peserta Lulus yang perlu diajukan (' . $hasil['dilewati'] . ' sudah diajukan/ditandatangani).');
        }

        return back()->with('success', $hasil['dibuat'] . ' sertifikat diajukan ke Kepala OPD untuk ACC TTE.');
    }

    public function export(int $id)
    {
        $training = $this->kelolaTraining($id);
        $totalSesi = $training->sessions()->count();

        $rows = $this->peserta($training)->map(fn ($e, $i) => [
            $i + 1,
            $e->user->name,
            $e->user->nip ?: '-',
            $e->user->opd?->singkatan ?? '-',
            $e->nilai_pretest ?? '-',
            $e->nilai_posttest ?? '-',
            $e->percobaan_posttest,
            $totalSesi > 0 ? round($e->hadir_count / $totalSesi * 100) . '%' : '-',
            $e->sudah_evaluasi ? 'Ya' : 'Belum',
            $e->status_pendaftaran,
            $e->progres_persen . '%',
            $e->certificate?->status_tte ?? '-',
            $e->certificate?->nomor_sertifikat && ! str_starts_with($e->certificate->nomor_sertifikat, 'DRAFT-') ? $e->certificate->nomor_sertifikat : '-',
        ]);

        return $this->csv(
            'hasil-' . $training->slug . '.csv',
            ['No', 'Nama', 'NIP', 'OPD', 'Pretest', 'Posttest (terbaik)', 'Percobaan Posttest', 'Kehadiran', 'Evaluasi', 'Status', 'Progres', 'Status TTE', 'No. Sertifikat'],
            $rows
        );
    }
}
