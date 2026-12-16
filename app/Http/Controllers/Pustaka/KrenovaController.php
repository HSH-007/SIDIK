<?php

namespace App\Http\Controllers\Pustaka;

use App\Http\Controllers\Controller;
use App\Models\IdeKrenova;
use App\Models\Opd;
use App\Models\Pustaka;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Ide KRENOVA (Kreativitas, Inovasi, dan Masa Depan) yang bersumber dari Pustaka.
 * Diusulkan pegawai; dikurasi oleh BAPPERIDA (atau Superadmin).
 */
class KrenovaController extends Controller
{
    private function pegawai(): void
    {
        abort_unless(auth()->user()->isPegawai(), 403, 'Fitur ini untuk pegawai.');
    }

    private function bisaUbah(IdeKrenova $ide): bool
    {
        $u = auth()->user();

        return $ide->status_kurasi === 'Diusulkan' && ($ide->diusulkan_oleh === $u->id || $u->role === 'superadmin');
    }

    private function query(Request $request)
    {
        return IdeKrenova::query()
            ->with(['pengusul:id,name', 'opd:id,singkatan,nama_opd', 'pustaka:id,judul'])
            ->when($request->filled('status'), fn ($q) => $q->where('status_kurasi', $request->input('status')))
            ->when($request->boolean('saya'), fn ($q) => $q->where('diusulkan_oleh', $request->user()->id))
            ->when($request->filled('opd_id'), fn ($q) => $q->where('opd_id', $request->integer('opd_id')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kw = '%' . trim((string) $request->input('q')) . '%';
                $q->where(fn ($s) => $s->where('judul_ide', 'like', $kw)->orWhere('gagasan', 'like', $kw)->orWhere('masalah', 'like', $kw));
            })
            ->latest('id');
    }

    public function index(Request $request): View
    {
        $this->pegawai();

        return view('pustaka.krenova.index', [
            'ide' => $this->query($request)->paginate(15)->withQueryString(),
            'ringkasan' => IdeKrenova::selectRaw('status_kurasi, count(*) as n')->groupBy('status_kurasi')->pluck('n', 'status_kurasi'),
            'statusList' => IdeKrenova::STATUS,
            'opds' => Opd::where('is_active', true)->orderBy('nama_opd')->get(['id', 'singkatan', 'nama_opd']),
            'bisaKurasi' => $request->user()->bisaKurasiKrenova(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->pegawai();

        return view('pustaka.krenova.form', [
            'ide' => null,
            'pustakaList' => Pustaka::orderByDesc('potensi_krenova')->latest('id')->limit(300)->get(['id', 'judul', 'potensi_krenova']),
            'pustakaDipilih' => $request->integer('pustaka') ?: null,
        ]);
    }

    private function rules(): array
    {
        return [
            'pustaka_id' => ['nullable', 'integer', 'exists:pustakas,id'],
            'judul_ide' => ['required', 'string', 'max:255'],
            'masalah' => ['required', 'string', 'max:5000'],
            'gagasan' => ['required', 'string', 'max:5000'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $this->pegawai();
        $data = $request->validate($this->rules());
        $u = $request->user();

        $pustaka = ! empty($data['pustaka_id']) ? Pustaka::find($data['pustaka_id']) : null;

        $ide = DB::transaction(function () use ($data, $u, $pustaka) {
            $ide = IdeKrenova::create([
                'pustaka_id' => $pustaka?->id,
                'diusulkan_oleh' => $u->id,
                'opd_id' => $u->opd_id,
                'judul_ide' => $data['judul_ide'],
                'sumber_arsip' => $pustaka?->judul ?? 'Gagasan mandiri',
                'masalah' => $data['masalah'],
                'gagasan' => $data['gagasan'],
                'status_kurasi' => 'Diusulkan',
            ]);
            $ide->riwayat()->create(['status_kurasi' => 'Diusulkan', 'catatan' => 'Ide diajukan.', 'oleh' => $u->id]);

            return $ide;
        });

        return redirect()->route('pustaka.krenova.show', $ide->id)
            ->with('success', 'Ide KRENOVA diajukan dan menunggu kurasi.');
    }

    public function show(Request $request, int $id): View
    {
        $this->pegawai();
        $ide = IdeKrenova::with(['pengusul', 'opd', 'pustaka', 'kurator', 'riwayat.pelaku'])->findOrFail($id);

        return view('pustaka.krenova.show', [
            'ide' => $ide,
            'bisaKurasi' => $request->user()->bisaKurasiKrenova(),
            'bisaUbah' => $this->bisaUbah($ide),
            'statusList' => IdeKrenova::STATUS,
        ]);
    }

    public function edit(int $id): View
    {
        $this->pegawai();
        $ide = IdeKrenova::findOrFail($id);
        abort_unless($this->bisaUbah($ide), 403);

        return view('pustaka.krenova.form', [
            'ide' => $ide,
            'pustakaList' => Pustaka::orderByDesc('potensi_krenova')->latest('id')->limit(300)->get(['id', 'judul', 'potensi_krenova']),
            'pustakaDipilih' => $ide->pustaka_id,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->pegawai();
        $ide = IdeKrenova::findOrFail($id);
        abort_unless($this->bisaUbah($ide), 403);

        $data = $request->validate($this->rules());
        $pustaka = ! empty($data['pustaka_id']) ? Pustaka::find($data['pustaka_id']) : null;

        $ide->update([
            'pustaka_id' => $pustaka?->id,
            'sumber_arsip' => $pustaka?->judul ?? 'Gagasan mandiri',
            'judul_ide' => $data['judul_ide'],
            'masalah' => $data['masalah'],
            'gagasan' => $data['gagasan'],
        ]);

        return redirect()->route('pustaka.krenova.show', $ide->id)->with('success', 'Ide diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->pegawai();
        $ide = IdeKrenova::findOrFail($id);
        abort_unless($this->bisaUbah($ide), 403);
        $ide->delete();

        return redirect()->route('pustaka.krenova.index')->with('success', 'Ide dihapus.');
    }

    /** Kurasi oleh BAPPERIDA / Superadmin: ubah status + catatan, tercatat di riwayat. */
    public function kurasi(Request $request, int $id): RedirectResponse
    {
        $u = $request->user();
        abort_unless($u->bisaKurasiKrenova(), 403);

        $status = $request->input('status_kurasi');
        $data = $request->validate([
            'status_kurasi' => ['required', Rule::in(IdeKrenova::STATUS)],
            'catatan' => [in_array($status, ['Ditolak', 'Masuk KRENOVA'], true) ? 'required' : 'nullable', 'string', 'max:2000'],
        ], ['catatan.required' => 'Catatan wajib diisi untuk status Ditolak atau Masuk KRENOVA.']);

        DB::transaction(function () use ($id, $data, $u) {
            $ide = IdeKrenova::lockForUpdate()->findOrFail($id);
            $ide->update([
                'status_kurasi' => $data['status_kurasi'],
                'catatan_kurasi' => $data['catatan'] ?? $ide->catatan_kurasi,
                'dikurasi_oleh' => $u->id,
            ]);
            $ide->riwayat()->create(['status_kurasi' => $data['status_kurasi'], 'catatan' => $data['catatan'] ?? null, 'oleh' => $u->id]);
        });

        return back()->with('success', 'Status kurasi diperbarui.');
    }

    public function export(Request $request)
    {
        abort_unless($request->user()->bisaKurasiKrenova(), 403);

        $rows = $this->query($request)->cursor()->map(fn ($i, $n) => [
            $n + 1, $i->judul_ide, $i->pengusul?->name, $i->opd?->singkatan ?? $i->opd?->nama_opd, $i->sumber_arsip,
            $i->status_kurasi, $i->created_at->format('d/m/Y'), preg_replace('/\s+/', ' ', (string) $i->masalah), preg_replace('/\s+/', ' ', (string) $i->gagasan), $i->catatan_kurasi,
        ]);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['No', 'Judul Ide', 'Pengusul', 'OPD', 'Sumber Arsip', 'Status', 'Tanggal', 'Masalah', 'Gagasan', 'Catatan Kurasi']);
            foreach ($rows as $r) {
                fputcsv($out, $r);
            }
            fclose($out);
        }, 'ide-krenova.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
