<?php

namespace App\Http\Controllers\Kelola;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Services\VerifikasiPesertaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PesertaController extends Controller
{
    use ResolvesTraining;

    private const STATUS = ['Menunggu Verifikasi', 'Diterima', 'Ditolak', 'Lulus', 'Tidak Lulus'];

    private function query($training, Request $request)
    {
        return Enrollment::query()
            ->with('user.opd')
            ->where('training_id', $training->id)
            ->when($request->filled('status'), fn ($q) => $q->where('status_pendaftaran', $request->input('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kw = '%' . trim((string) $request->input('q')) . '%';
                $q->whereHas('user', fn ($u) => $u->where('name', 'like', $kw)->orWhere('nip', 'like', $kw)->orWhere('email', 'like', $kw));
            })
            ->orderByRaw("FIELD(status_pendaftaran, 'Menunggu Verifikasi', 'Diterima', 'Lulus', 'Tidak Lulus', 'Ditolak')")
            ->orderBy('id');
    }

    public function index(Request $request, int $id): View
    {
        $training = $this->kelolaTraining($id);
        $totalSesi = $training->sessions()->count();

        $peserta = $this->query($training, $request)
            ->withCount(['attendances as hadir_count' => fn ($q) => $q->where('status_kehadiran', 'Hadir')])
            ->paginate(25)
            ->withQueryString();

        $ringkasan = Enrollment::where('training_id', $training->id)
            ->selectRaw('status_pendaftaran, count(*) as total')
            ->groupBy('status_pendaftaran')
            ->pluck('total', 'status_pendaftaran');

        return view('kelola.peserta', [
            'training' => $training,
            'peserta' => $peserta,
            'ringkasan' => $ringkasan,
            'totalSesi' => $totalSesi,
            'statusList' => self::STATUS,
            'sisaKuota' => $training->sisaKuota(),
        ]);
    }

    public function verifikasi(Request $request, int $id, VerifikasiPesertaService $service): RedirectResponse
    {
        $training = $this->kelolaTraining($id);

        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'aksi' => ['required', Rule::in(['Diterima', 'Ditolak'])],
            'catatan' => [$request->input('aksi') === 'Ditolak' ? 'required' : 'nullable', 'string', 'max:500'],
        ], [
            'ids.required' => 'Pilih minimal satu peserta.',
            'catatan.required' => 'Catatan wajib diisi saat menolak pendaftaran.',
        ]);

        $hasil = $service->ubahStatus($training, $data['ids'], $data['aksi'], $data['catatan'] ?? null);

        $pesan = "{$hasil['berubah']} peserta diubah menjadi {$data['aksi']}.";
        if ($hasil['dilewati'] > 0) {
            $pesan .= " {$hasil['dilewati']} dilewati" . ($hasil['alasan'] ? ' (' . implode('; ', $hasil['alasan']) . ')' : '') . '.';
        }

        return back()->with($hasil['berubah'] > 0 ? 'success' : 'error', $pesan);
    }

    public function export(Request $request, int $id)
    {
        $training = $this->kelolaTraining($id);
        $totalSesi = $training->sessions()->count();

        $rows = $this->query($training, $request)
            ->withCount(['attendances as hadir_count' => fn ($q) => $q->where('status_kehadiran', 'Hadir')])
            ->cursor()
            ->map(fn ($e, $i) => [
                $i + 1,
                $e->user->name,
                $e->user->nip ?: '-',
                $e->user->email,
                $e->user->opd?->nama_opd ?? '-',
                $e->user->jabatan ?: '-',
                $e->status_pendaftaran,
                $e->hadir_count . '/' . $totalSesi,
            ]);

        return $this->csv(
            'peserta-' . $training->slug . '.csv',
            ['No', 'Nama', 'NIP', 'Email', 'Perangkat Daerah', 'Jabatan', 'Status', 'Kehadiran'],
            $rows
        );
    }
}
