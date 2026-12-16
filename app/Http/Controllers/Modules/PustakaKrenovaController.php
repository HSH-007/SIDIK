<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PustakaKrenovaController extends Controller
{
    public function index(Request $request): View
    {
        $pustakaQuery = DB::table('pustakas as p')
            ->leftJoin('users as u', 'u.id', '=', 'p.uploaded_by')
            ->select([
                'p.*',
                'u.name as nama_pengunggah',
            ]);

        if ($request->filled('kategori')) {
            $pustakaQuery->where('p.kategori_pustaka', $request->input('kategori'));
        }

        if ($request->filled('q')) {
            $q = '%' . trim((string) $request->input('q')) . '%';
            $pustakaQuery->where(function ($sub) use ($q) {
                $sub->where('p.judul', 'like', $q)
                    ->orWhere('p.penulis_atau_inovator', 'like', $q)
                    ->orWhere('p.ringkasan', 'like', $q)
                    ->orWhere('p.ide_krenova', 'like', $q);
            });
        }

        $pustakaItems = $pustakaQuery->orderByDesc('p.id')->get();

        $ideKrenovaList = DB::table('ide_krenova as ik')
            ->leftJoin('opds as o', 'o.id', '=', 'ik.opd_id')
            ->leftJoin('users as u', 'u.id', '=', 'ik.diusulkan_oleh')
            ->select([
                'ik.*',
                'o.nama_opd',
                'u.name as nama_pengusul',
            ])
            ->orderByDesc('ik.id')
            ->get();

        $perangkatDaerah = DB::table('opds')->orderBy('nama_opd')->get();

        return view('modules.pustaka.index', compact(
            'pustakaItems',
            'ideKrenovaList',
            'perangkatDaerah'
        ));
    }

    public function storePustaka(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori_pustaka' => ['required', 'in:Modul Diklat,Regulasi,Jurnal/Kajian,Inovasi KRENOVA'],
            'penulis_atau_inovator' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'min:1990', 'max:2100'],
            'ringkasan' => ['nullable', 'string'],
            'tautan_eksternal' => ['nullable', 'url', 'max:500'],
            'potensi_krenova' => ['nullable', 'boolean'],
            'ide_krenova' => ['nullable', 'string', 'max:255'],
            'file_dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx', 'max:15360'],
        ]);

        $filePath = null;
        if ($request->hasFile('file_dokumen')) {
            $filePath = $request->file('file_dokumen')->store('pustaka', 'local');
        }

        DB::table('pustakas')->insert([
            'uploaded_by' => auth()->id(),
            'judul' => $data['judul'],
            'kategori_pustaka' => $data['kategori_pustaka'],
            'penulis_atau_inovator' => $data['penulis_atau_inovator'],
            'tahun_terbit' => $data['tahun_terbit'],
            'ringkasan' => $data['ringkasan'] ?? null,
            'file_dokumen' => $filePath,
            'tautan_eksternal' => $data['tautan_eksternal'] ?? null,
            'potensi_krenova' => $request->boolean('potensi_krenova'),
            'ide_krenova' => $data['ide_krenova'] ?? null,
            'jumlah_unduhan' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Dokumen/arsip pustaka berhasil disimpan.');
    }

    public function unduhPustaka(int $pustakaId): StreamedResponse|RedirectResponse
    {
        $item = DB::table('pustakas')->where('id', $pustakaId)->first();

        if (! $item) {
            abort(404);
        }

        DB::table('pustakas')
            ->where('id', $pustakaId)
            ->increment('jumlah_unduhan');

        if ($item->file_dokumen && Storage::disk('local')->exists($item->file_dokumen)) {
            return Storage::disk('local')->download($item->file_dokumen);
        }

        if ($item->tautan_eksternal) {
            return redirect()->away($item->tautan_eksternal);
        }

        return back()->withErrors(['pustaka' => 'Berkas dokumen tidak tersedia pada penyimpanan.']);
    }

    public function storeIdeKrenova(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pustaka_id' => ['nullable', 'integer', 'exists:pustakas,id'],
            'judul_ide' => ['required', 'string', 'max:255'],
            'sumber_arsip' => ['required', 'string', 'max:255'],
            'opd_id' => ['nullable', 'integer', 'exists:opds,id'],
            'masalah' => ['required', 'string'],
            'gagasan' => ['required', 'string'],
        ]);

        DB::table('ide_krenova')->insert([
            'pustaka_id' => $data['pustaka_id'] ?? null,
            'diusulkan_oleh' => auth()->id(),
            'judul_ide' => $data['judul_ide'],
            'sumber_arsip' => $data['sumber_arsip'],
            'opd_id' => $data['opd_id'] ?? auth()->user()->opd_id ?? null,
            'masalah' => $data['masalah'],
            'gagasan' => $data['gagasan'],
            'status_kurasi' => 'Tahap Kurasi / Pengembangan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Gagasan inovasi KRENOVA berhasil diajukan untuk kurasi/pengembangan bersama BAPPERIDA.');
    }
}