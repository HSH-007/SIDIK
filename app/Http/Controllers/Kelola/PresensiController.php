<?php

namespace App\Http\Controllers\Kelola;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\Training;
use App\Models\TrainingSession;
use App\Services\KelulusanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PresensiController extends Controller
{
    use ResolvesTraining;

    /** Peserta yang berhak dicatat kehadirannya (sudah diterima). */
    private const STATUS_AKTIF = ['Diterima', 'Lulus', 'Tidak Lulus'];

    private function sesi(Training $training, int $sesiId): TrainingSession
    {
        return TrainingSession::where('training_id', $training->id)->findOrFail($sesiId);
    }

    private function rulesSesi(Training $training): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date',
                'after_or_equal:' . $training->tanggal_mulai->format('Y-m-d'),
                'before_or_equal:' . $training->tanggal_selesai->format('Y-m-d')],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'after:jam_mulai'],
        ];
    }

    public function index(int $id): View
    {
        $training = $this->kelolaTraining($id);

        $sessions = $training->sessions()
            ->withCount(['attendances as hadir_count' => fn ($q) => $q->where('status_kehadiran', 'Hadir')])
            ->get();

        $pesertaAktif = Enrollment::where('training_id', $training->id)->whereIn('status_pendaftaran', self::STATUS_AKTIF)->count();

        return view('kelola.presensi', compact('training', 'sessions', 'pesertaAktif'));
    }

    public function storeSesi(Request $request, int $id): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        $data = $request->validate($this->rulesSesi($training));

        $sesi = TrainingSession::create($data + [
            'wajib_kode' => $request->boolean('wajib_kode'),
            'training_id' => $training->id,
            'kode_presensi' => TrainingSession::kodeBaru(),
            'presensi_dibuka' => false,
        ]);

        return redirect()->route('kelola.presensi.rekap', [$training->id, $sesi->id])
            ->with('success', 'Sesi dibuat. Buka presensi saat sesi dimulai.');
    }

    public function rekap(int $id, int $sesiId): View
    {
        $training = $this->kelolaTraining($id);
        $sesi = $this->sesi($training, $sesiId);

        $peserta = Enrollment::with('user.opd')
            ->where('training_id', $training->id)
            ->whereIn('status_pendaftaran', self::STATUS_AKTIF)
            ->get()
            ->sortBy(fn ($e) => mb_strtolower($e->user->name))
            ->values();

        $kehadiran = Attendance::where('training_session_id', $sesi->id)->get()->keyBy('enrollment_id');

        return view('kelola.presensi-rekap', compact('training', 'sesi', 'peserta', 'kehadiran'));
    }

    public function updateSesi(Request $request, int $id, int $sesiId): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        $sesi = $this->sesi($training, $sesiId);

        $data = $request->validate($this->rulesSesi($training));
        $data['presensi_dibuka'] = $request->boolean('presensi_dibuka');
        $data['wajib_kode'] = $request->boolean('wajib_kode');
        if ($request->boolean('kode_baru')) {
            $data['kode_presensi'] = TrainingSession::kodeBaru();
        }

        $sesi->update($data);

        return back()->with('success', 'Sesi diperbarui.');
    }

    public function simpanRekap(Request $request, int $id, int $sesiId, KelulusanService $kelulusan): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        $sesi = $this->sesi($training, $sesiId);

        $request->validate([
            'status' => ['nullable', 'array'],
            'status.*' => ['nullable', Rule::in(Attendance::STATUS)],
        ]);

        $valid = Enrollment::where('training_id', $training->id)
            ->whereIn('status_pendaftaran', self::STATUS_AKTIF)
            ->pluck('id')->all();

        DB::transaction(function () use ($request, $sesi, $valid) {
            foreach ((array) $request->input('status', []) as $enrollmentId => $status) {
                $enrollmentId = (int) $enrollmentId;
                if (! in_array($enrollmentId, $valid, true)) {
                    continue;
                }

                if ($status === null || $status === '') {
                    Attendance::where('training_session_id', $sesi->id)->where('enrollment_id', $enrollmentId)->delete();
                    continue;
                }

                $ada = Attendance::where('training_session_id', $sesi->id)->where('enrollment_id', $enrollmentId)->first();
                $perubahan = $ada && $ada->status_kehadiran === $status;
                if ($perubahan) {
                    continue; // tidak menimpa catatan (mis. presensi mandiri) bila statusnya sama
                }

                Attendance::updateOrCreate(
                    ['training_session_id' => $sesi->id, 'enrollment_id' => $enrollmentId],
                    [
                        'tanggal_presensi' => $sesi->tanggal,
                        'sesi' => $sesi->judul,
                        'status_kehadiran' => $status,
                        'waktu_hadir' => $status === 'Hadir' ? now() : null,
                        'metode' => 'Manual',
                        'dicatat_oleh' => auth()->id(),
                    ]
                );
            }
        });

        // Kehadiran memengaruhi syarat kelulusan & progres
        Enrollment::with('training')->whereIn('id', $valid)->get()->each(fn ($e) => $kelulusan->sinkron($e));

        return back()->with('success', 'Rekap kehadiran disimpan.');
    }

    public function destroySesi(int $id, int $sesiId): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        $this->sesi($training, $sesiId)->delete();

        return redirect()->route('kelola.presensi.index', $training->id)->with('success', 'Sesi dihapus beserta catatan kehadirannya.');
    }

    public function export(int $id)
    {
        $training = $this->kelolaTraining($id);
        $sessions = $training->sessions()->get();

        $peserta = Enrollment::with(['user.opd', 'attendances'])
            ->where('training_id', $training->id)
            ->whereIn('status_pendaftaran', self::STATUS_AKTIF)
            ->get()
            ->sortBy(fn ($e) => mb_strtolower($e->user->name))
            ->values();

        $rows = $peserta->map(function ($e, $i) use ($sessions) {
            $byS = $e->attendances->keyBy('training_session_id');
            $kolom = $sessions->map(fn ($s) => $byS[$s->id]->status_kehadiran ?? '-')->all();
            $hadir = $e->attendances->where('status_kehadiran', 'Hadir')->count();

            return array_merge(
                [$i + 1, $e->user->name, $e->user->nip ?: '-', $e->user->opd?->singkatan ?? '-'],
                $kolom,
                [$hadir . '/' . $sessions->count()]
            );
        });

        $header = array_merge(
            ['No', 'Nama', 'NIP', 'OPD'],
            $sessions->map(fn ($s) => $s->tanggal->format('d/m/Y') . ' ' . $s->judul)->all(),
            ['Hadir']
        );

        return $this->csv('daftar-hadir-' . $training->slug . '.csv', $header, $rows);
    }
}
