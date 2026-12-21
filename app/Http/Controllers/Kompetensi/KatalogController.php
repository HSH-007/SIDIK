<?php

namespace App\Http\Controllers\Kompetensi;

use App\Exceptions\PendaftaranException;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\Opd;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Models\TujuanNasional;
use App\Models\VisiMisiDaerah;
use App\Services\PendaftaranService;
use App\Support\HtmlBersih;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $trainings = Training::query()
            ->leftJoin('training_categories as tc', 'tc.id', '=', 'trainings.category_id')
            ->select('trainings.*', 'tc.nama_kategori as kategori')
            // Draft hanya terlihat oleh pengelola yang berhak
            ->where(function ($q) use ($user) {
                $q->where('trainings.status', '!=', 'Draft');
                if ($user->role === 'superadmin') {
                    $q->orWhere('trainings.status', 'Draft');
                } elseif ($user->role === 'admin_opd' && $user->opd_id) {
                    $q->orWhere(fn ($d) => $d->where('trainings.status', 'Draft')->where('trainings.opd_id', $user->opd_id));
                }
            })
            ->klasifikasi($request->only(['category_id', 'tujuan_nasional_id', 'visi_misi_id', 'opd_id']))
            ->when($request->filled('jenis_pelatihan'), fn ($q) => $q->where('trainings.jenis_pelatihan', $request->input('jenis_pelatihan')))
            ->when($request->filled('kategori_kelas'), fn ($q) => $q->where('trainings.kategori_kelas', $request->input('kategori_kelas')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kw = '%' . trim((string) $request->input('q')) . '%';
                $q->where(fn ($s) => $s->where('trainings.judul', 'like', $kw)->orWhere('trainings.deskripsi', 'like', $kw));
            })
            ->orderByDesc('trainings.id')
            ->paginate(12)
            ->withQueryString();

        return view('kompetensi.katalog.index', [
            'trainings' => $trainings,
            'categories' => TrainingCategory::orderBy('nama_kategori')->get(),
            'tujuanNasional' => TujuanNasional::where('is_active', true)->orderBy('urutan')->get(),
            'visiMisi' => VisiMisiDaerah::where('is_active', true)->orderBy('urutan')->get(),
            'opds' => Opd::where('is_active', true)->orderBy('nama_opd')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->formView(null);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules($request));
        $user = auth()->user();

        $training = DB::transaction(function () use ($data, $request, $user) {
            $payload = $this->payload($data, $request);
            $payload['slug'] = $this->uniqueSlug($data['judul']);
            $payload['created_by'] = $user->id;
            // Admin OPD selalu menyelenggarakan atas nama OPD-nya
            $payload['opd_id'] = $user->role === 'admin_opd' ? $user->opd_id : ($data['opd_id'] ?? $user->opd_id);

            if ($payload['kategori_kelas'] === 'Khusus') {
                $payload['passcode'] = filled($payload['passcode'] ?? null) ? $payload['passcode'] : strtoupper(Str::random(6));
            } else {
                $payload['passcode'] = null;
            }

            $training = Training::create($payload);
            $this->syncKlasifikasi($training, $data);

            return $training;
        });

        return redirect()->route('kompetensi.katalog.show', $training->id)
            ->with('success', 'Pelatihan berhasil ditambahkan.');
    }

    public function show(int $id): View
    {
        $training = Training::with(['category', 'opd', 'tujuanNasional', 'visiMisi', 'perangkatDaerah'])->findOrFail($id);
        $user = auth()->user();

        // Draft hanya untuk pengelola yang berhak
        abort_if($training->status === 'Draft' && ! $user->bisaKelola($training), 404);

        $enrollment = Enrollment::where('training_id', $training->id)->where('user_id', $user->id)->first();

        // Presensi: sesi pelatihan + kehadiran milik peserta ini
        $sessions = $training->sessions()->get();
        $kehadiranSaya = $enrollment
            ? Attendance::where('enrollment_id', $enrollment->id)->get()->keyBy('training_session_id')
            : collect();

        return view('kompetensi.katalog.show', [
            'training' => $training,
            'sessions' => $sessions,
            'kehadiranSaya' => $kehadiranSaya,
            'enrollment' => $enrollment,
            'alasanTidakBisa' => $enrollment ? null : $training->alasanTidakBisaDaftar($user),
            'bisaKelola' => $user->bisaKelola($training),
            'sisaKuota' => $training->sisaKuota(),
            'terisi' => $training->terisi(),
        ]);
    }

    public function edit(int $id): View
    {
        $training = Training::with(['tujuanNasional', 'visiMisi', 'perangkatDaerah'])->findOrFail($id);
        abort_unless(auth()->user()->bisaKelola($training), 403);

        return $this->formView($training);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $training = Training::findOrFail($id);
        abort_unless(auth()->user()->bisaKelola($training), 403);

        $data = $request->validate($this->rules($request, $training));

        DB::transaction(function () use ($data, $request, $training) {
            $payload = $this->payload($data, $request, $training);
            if ($training->judul !== $data['judul']) {
                $payload['slug'] = $this->uniqueSlug($data['judul'], $training->id);
            }
            if (auth()->user()->role === 'superadmin' && isset($data['opd_id'])) {
                $payload['opd_id'] = $data['opd_id'];
            }

            // Passcode kosong saat edit = pertahankan yang lama
            if (blank($payload['passcode'] ?? null)) {
                unset($payload['passcode']);
            }
            if ($payload['kategori_kelas'] === 'Khusus' && blank($training->passcode) && ! isset($payload['passcode'])) {
                $payload['passcode'] = strtoupper(Str::random(6));
            }
            if ($payload['kategori_kelas'] === 'Umum') {
                $payload['passcode'] = null;
            }

            $training->update($payload);
            $this->syncKlasifikasi($training, $data);
        });

        return redirect()->route('kompetensi.katalog.show', $training->id)
            ->with('success', 'Pelatihan berhasil diperbarui.');
    }

    public function enroll(Request $request, int $id, PendaftaranService $service): RedirectResponse
    {
        $training = Training::findOrFail($id);
        $request->validate(['passcode' => ['nullable', 'string', 'max:50']]);

        try {
            $enrollment = $service->daftar($training, $request->user(), $request->input('passcode'));
        } catch (PendaftaranException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('kompetensi.katalog.show', $training->id)->with(
            'success',
            $enrollment->status_pendaftaran === 'Menunggu Verifikasi'
                ? 'Pendaftaran tercatat dan menunggu verifikasi admin.'
                : 'Pendaftaran berhasil. Anda terdaftar sebagai peserta.'
        );
    }

    // ------------------------------------------------------------------

    private function formView(?Training $training): View
    {
        return view('kompetensi.katalog.form', [
            'training' => $training,
            'isEdit' => (bool) $training,
            'categories' => TrainingCategory::orderBy('nama_kategori')->get(),
            'tujuanNasional' => TujuanNasional::where('is_active', true)->orderBy('urutan')->get(),
            'visiMisi' => VisiMisiDaerah::where('is_active', true)->orderBy('urutan')->get(),
            'opds' => Opd::where('is_active', true)->orderBy('nama_opd')->get(),
        ]);
    }

    private function rules(Request $request, ?Training $training = null): array
    {
        $khusus = $request->input('kategori_kelas') === 'Khusus';

        return [
            'judul' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:training_categories,id'],
            'opd_id' => ['nullable', 'integer', 'exists:opds,id'],
            'jenis_pelatihan' => ['required', Rule::in(Training::JENIS)],
            'target_peserta' => ['required', Rule::in(Training::TARGET)],
            'kategori_kelas' => ['required', Rule::in(Training::KELAS)],
            'kuota' => [$khusus ? 'required' : 'nullable', 'integer', $khusus ? 'min:1' : 'min:0', 'max:100000'],
            'passcode' => ['nullable', 'string', 'min:4', 'max:50'],
            'perlu_verifikasi' => ['nullable', 'boolean'],
            'total_jp' => ['required', 'integer', 'min:0', 'max:1000'],
            'kkm_posttest' => ['nullable', 'numeric', 'between:0,100'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'lokasi_atau_link' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(Training::STATUS)],
            'tujuan_kompetensi' => ['nullable', 'string'],
            'link_materi' => ['nullable', 'url:http,https', 'max:500'],
            'link_virtual_background' => ['nullable', 'url:http,https', 'max:500'],
            'link_youtube' => ['nullable', 'url:http,https', 'max:500'],
            'link_meeting' => ['nullable', 'url:http,https', 'max:500'],
            'meeting_info' => ['nullable', 'string', 'max:255'],
            'tes_setelah_acara' => ['nullable', 'boolean'],
            'deskripsi' => ['required', 'string'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'tujuan_nasional_id' => ['nullable', 'array'],
            'tujuan_nasional_id.*' => ['integer', 'exists:tujuan_nasional,id'],
            'visi_misi_id' => ['nullable', 'array'],
            'visi_misi_id.*' => ['integer', 'exists:visi_misi_daerah,id'],
            'perangkat_daerah_id' => ['nullable', 'array'],
            'perangkat_daerah_id.*' => ['integer', 'exists:opds,id'],
        ];
    }

    private function payload(array $data, Request $request, ?Training $training = null): array
    {
        $payload = [
            'judul' => $data['judul'],
            'category_id' => $data['category_id'],
            'jenis_pelatihan' => $data['jenis_pelatihan'],
            'target_peserta' => $data['target_peserta'],
            'kategori_kelas' => $data['kategori_kelas'],
            'kuota' => (int) ($data['kuota'] ?? 0),
            'passcode' => $data['passcode'] ?? null,
            'perlu_verifikasi' => $request->boolean('perlu_verifikasi'),
            'total_jp' => (int) $data['total_jp'],
            'kkm_posttest' => $data['kkm_posttest'] ?? 70,
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'lokasi_atau_link' => $data['lokasi_atau_link'] ?? null,
            'status' => $data['status'],
            'tujuan_kompetensi' => $data['tujuan_kompetensi'] ?? null,
            'link_materi' => $data['link_materi'] ?? null,
            'link_virtual_background' => $data['link_virtual_background'] ?? null,
            'link_youtube' => $data['link_youtube'] ?? null,
            'link_meeting' => $data['link_meeting'] ?? null,
            'meeting_info' => $data['meeting_info'] ?? null,
            'tes_setelah_acara' => $request->boolean('tes_setelah_acara'),
            'deskripsi' => HtmlBersih::bersihkan($data['deskripsi']),
        ];

        if ($request->hasFile('poster')) {
            if ($training?->poster_url && str_starts_with($training->poster_url, 'storage/')) {
                Storage::disk('public')->delete(Str::after($training->poster_url, 'storage/'));
            }
            $payload['poster_url'] = 'storage/' . $request->file('poster')->store('posters', 'public');
        }

        return $payload;
    }

    private function syncKlasifikasi(Training $training, array $data): void
    {
        $training->tujuanNasional()->sync($data['tujuan_nasional_id'] ?? []);
        $training->visiMisi()->sync($data['visi_misi_id'] ?? []);
        $training->perangkatDaerah()->sync($data['perangkat_daerah_id'] ?? []);
    }

    private function uniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'pelatihan';
        $slug = $base;
        $i = 2;

        while (Training::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
