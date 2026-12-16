<?php

namespace App\Http\Controllers\Pustaka;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Models\Pustaka;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Models\TujuanNasional;
use App\Models\User;
use App\Models\VisiMisiDaerah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PustakaController extends Controller
{
    // ---------------------------------------------------------------- otorisasi

    private function bisaLihat(User $u, Pustaka $p): bool
    {
        return $u->isPegawai() || $p->terbuka_umum;
    }

    private function bisaKelola(User $u, Pustaka $p): bool
    {
        return $u->role === 'superadmin'
            || ($u->role === 'admin_opd' && ($p->uploaded_by === $u->id || ($u->opd_id && (int) $p->opd_id === (int) $u->opd_id)));
    }

    private function ambilDapatDilihat(int $id): Pustaka
    {
        $p = Pustaka::findOrFail($id);
        abort_unless($this->bisaLihat(auth()->user(), $p), 403);

        return $p;
    }

    // ---------------------------------------------------------------- daftar & detail

    public function index(Request $request): View
    {
        $u = $request->user();

        $pustaka = Pustaka::query()
            ->with(['category', 'opd', 'tujuanNasional', 'visiMisi'])
            ->withCount('ideKrenova')
            ->when(! $u->isPegawai(), fn ($q) => $q->where('terbuka_umum', true))
            ->klasifikasi($request->only(['category_id', 'tujuan_nasional_id', 'visi_misi_id', 'opd_id']))
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_pustaka', $request->input('kategori')))
            ->when($request->filled('jenis_arsip'), fn ($q) => $q->where('jenis_arsip', $request->input('jenis_arsip')))
            ->when($request->filled('tahun'), fn ($q) => $q->where('tahun_terbit', $request->integer('tahun')))
            ->when($request->boolean('potensi_krenova'), fn ($q) => $q->where('potensi_krenova', true))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kw = '%' . trim((string) $request->input('q')) . '%';
                $q->where(fn ($s) => $s->where('judul', 'like', $kw)
                    ->orWhere('penulis_atau_inovator', 'like', $kw)
                    ->orWhere('ringkasan', 'like', $kw));
            })
            ->latest('id')->paginate(12)->withQueryString();

        return view('pustaka.index', [
            'pustaka' => $pustaka,
            'categories' => TrainingCategory::orderBy('nama_kategori')->get(),
            'tujuanNasional' => TujuanNasional::where('is_active', true)->orderBy('urutan')->get(),
            'visiMisi' => VisiMisiDaerah::where('is_active', true)->orderBy('urutan')->get(),
            'opds' => Opd::where('is_active', true)->orderBy('nama_opd')->get(),
            'tahunList' => Pustaka::query()->distinct()->orderByDesc('tahun_terbit')->pluck('tahun_terbit'),
        ]);
    }

    public function show(Request $request, int $id): View
    {
        $p = $this->ambilDapatDilihat($id);
        $p->load(['category', 'opd', 'training', 'uploader', 'tujuanNasional', 'visiMisi', 'perangkatDaerah', 'ideKrenova.pengusul']);
        $u = $request->user();

        return view('pustaka.show', [
            'p' => $p,
            'bisaKelola' => $this->bisaKelola($u, $p),
            'bisaKurasi' => $u->bisaKurasiKrenova(),
            'bisaAjukanIde' => $u->isPegawai(),
        ]);
    }

    // ---------------------------------------------------------------- form

    private function opsiForm(User $u): array
    {
        $pelatihan = Training::query()
            ->where('status', '!=', 'Draft')
            ->when($u->role === 'admin_opd', fn ($q) => $q->where('opd_id', $u->opd_id ?: 0))
            ->latest('id')->limit(200)->get(['id', 'judul', 'tanggal_mulai']);

        return [
            'categories' => TrainingCategory::orderBy('nama_kategori')->get(),
            'tujuanNasional' => TujuanNasional::where('is_active', true)->orderBy('urutan')->get(),
            'visiMisi' => VisiMisiDaerah::where('is_active', true)->orderBy('urutan')->get(),
            'opds' => Opd::where('is_active', true)->orderBy('nama_opd')->get(),
            'pelatihan' => $pelatihan,
        ];
    }

    public function create(Request $request): View
    {
        $u = $request->user();
        $pre = [];

        // Prefill dari pelatihan: /pustaka/tambah?training=ID
        if ($request->filled('training')) {
            $t = Training::with(['tujuanNasional', 'visiMisi', 'perangkatDaerah'])->find($request->integer('training'));
            if ($t && $u->bisaKelola($t)) {
                $pre = [
                    'judul' => 'Arsip: ' . $t->judul,
                    'training_id' => $t->id,
                    'category_id' => $t->category_id,
                    'opd_id' => $t->opd_id,
                    'tahun_terbit' => $t->tanggal_mulai->year,
                    'tujuan_nasional_id' => $t->tujuanNasional->pluck('id')->all(),
                    'visi_misi_id' => $t->visiMisi->pluck('id')->all(),
                    'perangkat_daerah_id' => $t->perangkatDaerah->pluck('id')->all(),
                ];
            }
        }
        $pre += ['opd_id' => $u->opd_id, 'tahun_terbit' => now()->year];

        return view('pustaka.form', $this->opsiForm($u) + ['p' => null, 'pre' => $pre]);
    }

    public function edit(Request $request, int $id): View
    {
        $p = Pustaka::with(['tujuanNasional', 'visiMisi', 'perangkatDaerah'])->findOrFail($id);
        abort_unless($this->bisaKelola($request->user(), $p), 403);

        return view('pustaka.form', $this->opsiForm($request->user()) + ['p' => $p, 'pre' => []]);
    }

    private function rules(?Pustaka $p): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'kategori_pustaka' => ['required', Rule::in(Pustaka::KATEGORI)],
            'jenis_arsip' => ['nullable', Rule::in(Pustaka::JENIS_ARSIP)],
            'penulis_atau_inovator' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'between:1990,2100'],
            'ringkasan' => ['nullable', 'string', 'max:5000'],
            'tautan_eksternal' => ['nullable', 'url:http,https', 'max:500'],
            'category_id' => ['nullable', 'integer', 'exists:training_categories,id'],
            'opd_id' => ['nullable', 'integer', 'exists:opds,id'],
            'training_id' => ['nullable', 'integer', 'exists:trainings,id'],
            'potensi_krenova' => ['nullable', 'boolean'],
            'terbuka_umum' => ['nullable', 'boolean'],
            'tujuan_nasional_id' => ['nullable', 'array'],
            'tujuan_nasional_id.*' => ['integer', 'exists:tujuan_nasional,id'],
            'visi_misi_id' => ['nullable', 'array'],
            'visi_misi_id.*' => ['integer', 'exists:visi_misi_daerah,id'],
            'perangkat_daerah_id' => ['nullable', 'array'],
            'perangkat_daerah_id.*' => ['integer', 'exists:opds,id'],
            'file_dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx', 'max:15360'],
        ];
    }

    private function simpan(Request $request, ?Pustaka $p): Pustaka
    {
        $u = $request->user();
        $data = $request->validate($this->rules($p));

        if (! $request->hasFile('file_dokumen') && blank($data['tautan_eksternal'] ?? null) && blank($p?->file_dokumen)) {
            throw ValidationException::withMessages(['file_dokumen' => 'Unggah berkas atau isi tautan eksternal.']);
        }

        // Admin OPD hanya boleh mengarsipkan atas nama OPD-nya dan dari pelatihan OPD-nya
        if ($u->role === 'admin_opd') {
            $data['opd_id'] = $u->opd_id;
            if (! empty($data['training_id'])) {
                abort_unless(Training::whereKey($data['training_id'])->where('opd_id', $u->opd_id)->exists(), 403);
            }
        }

        $file = $p?->file_dokumen;
        if ($request->hasFile('file_dokumen')) {
            $baru = $request->file('file_dokumen')->store('pustaka', 'local');
            if ($file) {
                Storage::disk('local')->delete($file);
            }
            $file = $baru;
        }

        return DB::transaction(function () use ($data, $request, $p, $u, $file) {
            $atribut = [
                'judul' => $data['judul'],
                'kategori_pustaka' => $data['kategori_pustaka'],
                'jenis_arsip' => $data['jenis_arsip'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'opd_id' => $data['opd_id'] ?? null,
                'training_id' => $data['training_id'] ?? null,
                'penulis_atau_inovator' => $data['penulis_atau_inovator'],
                'tahun_terbit' => $data['tahun_terbit'],
                'ringkasan' => $data['ringkasan'] ?? null,
                'tautan_eksternal' => $data['tautan_eksternal'] ?? null,
                'file_dokumen' => $file,
                'potensi_krenova' => $request->boolean('potensi_krenova'),
                'terbuka_umum' => $request->boolean('terbuka_umum'),
            ];

            $p = $p ? tap($p)->update($atribut) : Pustaka::create($atribut + ['uploaded_by' => $u->id]);

            $p->tujuanNasional()->sync($data['tujuan_nasional_id'] ?? []);
            $p->visiMisi()->sync($data['visi_misi_id'] ?? []);
            $p->perangkatDaerah()->sync($data['perangkat_daerah_id'] ?? []);

            return $p;
        });
    }

    public function store(Request $request): RedirectResponse
    {
        $p = $this->simpan($request, null);

        return redirect()->route('pustaka.show', $p->id)->with('success', 'Arsip pustaka berhasil disimpan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $p = Pustaka::findOrFail($id);
        abort_unless($this->bisaKelola($request->user(), $p), 403);

        $this->simpan($request, $p);

        return redirect()->route('pustaka.show', $p->id)->with('success', 'Arsip pustaka diperbarui.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $p = Pustaka::findOrFail($id);
        abort_unless($this->bisaKelola($request->user(), $p), 403);

        if ($p->file_dokumen) {
            Storage::disk('local')->delete($p->file_dokumen);
        }
        $p->delete(); // ide KRENOVA tetap tersimpan (pustaka_id menjadi null)

        return redirect()->route('pustaka.index')->with('success', 'Arsip dihapus. Ide KRENOVA terkait tetap tersimpan.');
    }

    // ---------------------------------------------------------------- unduh & penandaan

    public function unduh(int $id)
    {
        $p = $this->ambilDapatDilihat($id);
        $p->increment('jumlah_unduhan');

        if ($p->file_dokumen && Storage::disk('local')->exists($p->file_dokumen)) {
            $ext = pathinfo($p->file_dokumen, PATHINFO_EXTENSION);

            return Storage::disk('local')->download($p->file_dokumen, str($p->judul)->slug()->limit(80, '') . '.' . $ext);
        }
        if ($p->tautan_eksternal) {
            return redirect()->away($p->tautan_eksternal);
        }

        return back()->with('error', 'Berkas dokumen tidak tersedia.');
    }

    /** Tandai/batalkan potensi KRENOVA: pengelola arsip atau kurator. */
    public function potensi(Request $request, int $id): RedirectResponse
    {
        $p = Pustaka::findOrFail($id);
        $u = $request->user();
        abort_unless($this->bisaKelola($u, $p) || $u->bisaKurasiKrenova(), 403);

        $p->update(['potensi_krenova' => ! $p->potensi_krenova]);

        return back()->with('success', $p->potensi_krenova ? 'Arsip ditandai berpotensi KRENOVA.' : 'Penandaan potensi KRENOVA dicabut.');
    }
}
