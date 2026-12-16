<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Models\TrainingCategory;
use App\Models\TujuanNasional;
use App\Models\VisiMisiDaerah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * CRUD data referensi (Superadmin): Kategori Materi, Tujuan Nasional, Visi-Misi Daerah, Perangkat Daerah.
 * Satu controller berbasis definisi agar perilaku & tampilan seragam.
 */
class ReferensiController extends Controller
{
    public const ENTITAS = ['kategori', 'tujuan-nasional', 'visi-misi', 'opd'];

    private function definisi(string $entitas): array
    {
        return match ($entitas) {
            'kategori' => [
                'judul' => 'Kategori Materi',
                'info' => 'Pengelompokan tema pelatihan dan pustaka (mis. Kesehatan, Pendidikan, Kepegawaian).',
                'model' => TrainingCategory::class,
                'tabel' => 'training_categories',
                'urut' => 'nama_kategori',
                'cari' => ['nama_kategori', 'deskripsi'],
                'kolom' => [['Kategori', 'nama_kategori'], ['Deskripsi', 'deskripsi'], ['Ikon', 'icon']],
                'fields' => [
                    ['nama_kategori', 'Nama kategori', 'text', 6],
                    ['icon', 'Ikon (Boxicons)', 'text', 3, ['default' => 'bx-book', 'bantuan' => 'mis. bx-heart']],
                    ['deskripsi', 'Deskripsi', 'text', 12, ['opsional' => true]],
                ],
                'rules' => fn (?int $id) => [
                    'nama_kategori' => ['required', 'string', 'max:255', Rule::unique('training_categories', 'nama_kategori')->ignore($id)],
                    'icon' => ['required', 'regex:/^bx[sl]?-[a-z0-9-]+$/', 'max:60'],
                    'deskripsi' => ['nullable', 'string', 'max:255'],
                ],
                'pemakaian' => fn (array $ids) => $this->hitung([['trainings', 'category_id'], ['pustakas', 'category_id']], $ids),
            ],
            'tujuan-nasional' => [
                'judul' => 'Tujuan Nasional',
                'info' => 'Tujuan/agenda nasional (mis. Pembukaan UUD 1945, Asta Cita, RPJMN) sebagai dimensi pencarian materi.',
                'model' => TujuanNasional::class,
                'tabel' => 'tujuan_nasional',
                'urut' => 'urutan',
                'cari' => ['kode', 'nama', 'sumber'],
                'kolom' => [['Kode', 'kode'], ['Tujuan', 'nama'], ['Sumber', 'sumber'], ['Urutan', 'urutan'], ['Status', 'is_active', 'status']],
                'fields' => [
                    ['kode', 'Kode', 'text', 2],
                    ['nama', 'Tujuan nasional', 'text', 6],
                    ['sumber', 'Sumber', 'text', 4, ['default' => 'Pembukaan UUD 1945']],
                    ['deskripsi', 'Deskripsi', 'textarea', 8, ['opsional' => true]],
                    ['urutan', 'Urutan', 'number', 2, ['default' => 0]],
                    ['is_active', 'Aktif', 'checkbox', 2, ['default' => true]],
                ],
                'rules' => fn (?int $id) => [
                    'kode' => ['required', 'string', 'max:30', Rule::unique('tujuan_nasional', 'kode')->ignore($id)],
                    'nama' => ['required', 'string', 'max:255'],
                    'sumber' => ['required', 'string', 'max:255'],
                    'deskripsi' => ['nullable', 'string', 'max:2000'],
                    'urutan' => ['required', 'integer', 'between:0,9999'],
                ],
                'pemakaian' => fn (array $ids) => $this->hitung([['tujuan_nasional_item', 'tujuan_nasional_id']], $ids),
            ],
            'visi-misi' => [
                'judul' => 'Visi-Misi Daerah',
                'info' => 'Visi, misi, dan program prioritas daerah per periode RPJMD. Isi sesuai dokumen resmi.',
                'model' => VisiMisiDaerah::class,
                'tabel' => 'visi_misi_daerah',
                'urut' => 'urutan',
                'cari' => ['kode', 'uraian'],
                'kolom' => [['Jenis', 'jenis'], ['Kode', 'kode'], ['Uraian', 'uraian'], ['Periode', 'periode_mulai', 'periode'], ['Status', 'is_active', 'status']],
                'fields' => [
                    ['jenis', 'Jenis', 'select', 3, ['opsi' => ['Visi', 'Misi', 'Program Prioritas']]],
                    ['kode', 'Kode', 'text', 3, ['bantuan' => 'mis. Misi 1']],
                    ['periode_mulai', 'Periode mulai', 'number', 3, ['default' => 2025]],
                    ['periode_akhir', 'Periode akhir', 'number', 3, ['default' => 2030]],
                    ['uraian', 'Uraian', 'textarea', 8],
                    ['urutan', 'Urutan', 'number', 2, ['default' => 0]],
                    ['is_active', 'Aktif', 'checkbox', 2, ['default' => true]],
                ],
                'rules' => fn (?int $id) => [
                    'jenis' => ['required', Rule::in(['Visi', 'Misi', 'Program Prioritas'])],
                    'kode' => ['required', 'string', 'max:30'],
                    'uraian' => ['required', 'string', 'max:3000'],
                    'periode_mulai' => ['required', 'integer', 'between:2000,2100'],
                    'periode_akhir' => ['required', 'integer', 'between:2000,2100', 'gte:periode_mulai'],
                    'urutan' => ['required', 'integer', 'between:0,9999'],
                ],
                'unik' => ['jenis', 'kode', 'periode_mulai'],
                'pemakaian' => fn (array $ids) => $this->hitung([['visi_misi_item', 'visi_misi_daerah_id']], $ids),
            ],
            'opd' => [
                'judul' => 'Perangkat Daerah (OPD)',
                'info' => 'Daftar OPD penyelenggara dan asal pegawai. Endpoint API dipakai untuk sinkronisasi data pegawai.',
                'model' => Opd::class,
                'tabel' => 'opds',
                'urut' => 'nama_opd',
                'cari' => ['nama_opd', 'singkatan', 'kode_opd'],
                'kolom' => [['Kode', 'kode_opd'], ['Nama OPD', 'nama_opd'], ['Singkatan', 'singkatan'], ['Jenis', 'kategori_unit'], ['Status', 'is_active', 'status']],
                'fields' => [
                    ['kode_opd', 'Kode OPD', 'text', 3],
                    ['nama_opd', 'Nama OPD', 'text', 6],
                    ['singkatan', 'Singkatan', 'text', 3, ['opsional' => true, 'bantuan' => 'dipakai pada nomor sertifikat']],
                    ['kategori_unit', 'Jenis unit', 'select', 3, ['opsi' => ['Sekretariat', 'Inspektorat', 'Dinas', 'Badan', 'Kapanewon', 'RSUD']]],
                    ['api_endpoint', 'API endpoint pegawai', 'url', 7, ['opsional' => true]],
                    ['is_active', 'Aktif', 'checkbox', 2, ['default' => true]],
                ],
                'rules' => fn (?int $id) => [
                    'kode_opd' => ['required', 'string', 'max:30', Rule::unique('opds', 'kode_opd')->ignore($id)],
                    'nama_opd' => ['required', 'string', 'max:255'],
                    'singkatan' => ['nullable', 'string', 'max:50'],
                    'kategori_unit' => ['required', Rule::in(['Sekretariat', 'Inspektorat', 'Dinas', 'Badan', 'Kapanewon', 'RSUD'])],
                    'api_endpoint' => ['nullable', 'url:http,https', 'max:255'],
                ],
                'pemakaian' => fn (array $ids) => $this->hitung([['users', 'opd_id'], ['trainings', 'opd_id']], $ids),
            ],
            default => abort(404),
        };
    }

    /** @return array<int,int> jumlah pemakaian per id referensi */
    private function hitung(array $sumber, array $ids): array
    {
        $total = [];
        foreach ($sumber as [$tabel, $kolom]) {
            $baris = DB::table($tabel)->whereIn($kolom, $ids)->selectRaw("$kolom as rid, count(*) as n")->groupBy($kolom)->pluck('n', 'rid');
            foreach ($baris as $rid => $n) {
                $total[$rid] = ($total[$rid] ?? 0) + $n;
            }
        }

        return $total;
    }

    public function index(Request $request, string $entitas): View
    {
        $def = $this->definisi($entitas);
        $model = $def['model'];

        $baris = $model::query()
            ->when($request->filled('q'), function ($q) use ($request, $def) {
                $kw = '%' . trim((string) $request->input('q')) . '%';
                $q->where(function ($s) use ($def, $kw) {
                    foreach ($def['cari'] as $kolom) {
                        $s->orWhere($kolom, 'like', $kw);
                    }
                });
            })
            ->orderBy($def['urut'])->orderBy('id')
            ->paginate(25)->withQueryString();

        $pakai = ($def['pemakaian'])($baris->pluck('id')->all());

        return view('master.index', [
            'entitas' => $entitas,
            'def' => $def,
            'baris' => $baris,
            'pakai' => $pakai,
            'daftarEntitas' => collect(self::ENTITAS)->mapWithKeys(fn ($e) => [$e => $this->definisi($e)['judul']]),
        ]);
    }

    private function validasi(Request $request, array $def, ?int $id): array
    {
        $rules = ($def['rules'])($id);
        $data = $request->validate($rules);

        // Kombinasi unik (mis. Visi-Misi: jenis + kode + periode mulai)
        if (! empty($def['unik'])) {
            $q = DB::table($def['tabel']);
            foreach ($def['unik'] as $k) {
                $q->where($k, $data[$k]);
            }
            if ($id) {
                $q->where('id', '!=', $id);
            }
            if ($q->exists()) {
                throw ValidationException::withMessages([$def['unik'][1] ?? $def['unik'][0] => 'Data dengan kombinasi ' . implode(' + ', $def['unik']) . ' yang sama sudah ada.']);
            }
        }

        foreach ($def['fields'] as $f) {
            if ($f[2] === 'checkbox') {
                $data[$f[0]] = $request->boolean($f[0]);
            }
        }

        return $data;
    }

    public function store(Request $request, string $entitas): RedirectResponse
    {
        $def = $this->definisi($entitas);
        $data = $this->validasi($request, $def, null);

        if ($entitas === 'kategori') {
            $data['slug'] = $this->slugUnik($data['nama_kategori']);
        }

        $def['model']::create($data);

        return back()->with('success', $def['judul'] . ' ditambahkan.');
    }

    public function update(Request $request, string $entitas, int $id): RedirectResponse
    {
        $def = $this->definisi($entitas);
        $baris = $def['model']::findOrFail($id);
        $baris->update($this->validasi($request, $def, $id));

        return back()->with('success', 'Perubahan disimpan.');
    }

    public function destroy(string $entitas, int $id): RedirectResponse
    {
        $def = $this->definisi($entitas);
        $baris = $def['model']::findOrFail($id);

        $dipakai = ($def['pemakaian'])([$id])[$id] ?? 0;
        if ($dipakai > 0) {
            return back()->with('error', "Tidak dapat dihapus: masih dipakai {$dipakai} data."
                . (array_key_exists('is_active', $baris->getAttributes()) ? ' Nonaktifkan saja agar riwayat tetap utuh.' : ' Pindahkan datanya ke referensi lain terlebih dahulu.'));
        }

        $baris->delete();

        return back()->with('success', 'Data dihapus.');
    }

    private function slugUnik(string $nama): string
    {
        $dasar = Str::slug($nama) ?: 'kategori';
        $slug = $dasar;
        $i = 2;
        while (TrainingCategory::where('slug', $slug)->exists()) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }
}
