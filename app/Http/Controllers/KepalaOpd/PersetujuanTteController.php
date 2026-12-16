<?php

namespace App\Http\Controllers\KepalaOpd;

use App\Exceptions\SertifikatException;
use App\Http\Controllers\Controller;
use App\Models\PersetujuanTte;
use App\Services\SertifikatService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersetujuanTteController extends Controller
{
    private const STATUS = ['Menunggu TTE', 'Ditandatangani', 'Ditolak'];

    public function index(Request $request): View
    {
        $user = $request->user();
        $status = in_array($request->input('status'), self::STATUS, true) ? $request->input('status') : 'Menunggu TTE';

        $dasar = PersetujuanTte::where('jenis_dokumen', 'sertifikat')->where('opd_id', $user->opd_id ?: 0);

        $ringkasan = (clone $dasar)->selectRaw('status_tte, count(*) as total')->groupBy('status_tte')->pluck('total', 'status_tte');

        $antrean = (clone $dasar)
            ->with(['user', 'training', 'certificate'])
            ->where('status_tte', $status)
            ->orderBy('training_id')->orderBy('id')
            ->paginate(50)->withQueryString();

        return view('kepala-opd.tte', [
            'antrean' => $antrean,
            'ringkasan' => $ringkasan,
            'status' => $status,
            'statusList' => self::STATUS,
        ]);
    }

    public function setujui(Request $request, SertifikatService $service): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:200'],
            'ids.*' => ['integer'],
        ], ['ids.required' => 'Pilih minimal satu sertifikat.']);

        $berhasil = 0;
        $gagal = [];
        foreach ($data['ids'] as $id) {
            try {
                $service->tandatangani((int) $id, $request->user());
                $berhasil++;
            } catch (SertifikatException $e) {
                $gagal[] = $e->getMessage();
            }
        }

        $pesan = "{$berhasil} sertifikat ditandatangani (ACC TTE).";
        if ($gagal) {
            $pesan .= ' Gagal ' . count($gagal) . ': ' . implode(' | ', array_slice(array_unique($gagal), 0, 3));
        }

        return back()->with($berhasil > 0 ? 'success' : 'error', $pesan);
    }

    public function tolak(Request $request, int $id, SertifikatService $service): RedirectResponse
    {
        $data = $request->validate(['catatan_tte' => ['required', 'string', 'max:500']], [
            'catatan_tte.required' => 'Catatan wajib diisi saat menolak.',
        ]);

        try {
            $service->tolak($id, $request->user(), $data['catatan_tte']);
        } catch (SertifikatException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pengajuan ditolak dan dikembalikan ke admin penyelenggara.');
    }
}
