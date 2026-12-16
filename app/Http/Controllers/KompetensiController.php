<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Models\Pustaka;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Models\TrainingModule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KompetensiController extends Controller
{
    // --- KATALOG & PENDAFTARAN ---

    public function katalog(Request $request)
    {
        $categories = TrainingCategory::orderBy('nama_kategori')->get();

        $query = Training::with(['category', 'opd'])
            ->whereIn('status', ['Dibuka', 'Berlangsung']);

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_pelatihan', $request->jenis);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $trainings = $query->latest('tanggal_mulai')->paginate(9)->withQueryString();

        return view('modules.kompetensi.katalog', compact('trainings', 'categories'));
    }

    public function detail(Training $training)
    {
        $training->load(['category', 'opd', 'modules']);
        $enrollment = null;

        if (Auth::check()) {
            $enrollment = Enrollment::where('training_id', $training->id)
                ->where('user_id', Auth::id())
                ->first();
        }

        return view('modules.kompetensi.detail', compact('training', 'enrollment'));
    }

    public function daftar(Request $request, Training $training)
    {
        $user = Auth::user();

        // Validasi target peserta
        if ($training->target_peserta === 'ASN' && $user->role === 'umum') {
            return back()->with('error', 'Pelatihan ini khusus diperuntukkan bagi peserta ASN.');
        }

        if ($training->target_peserta === 'Umum' && $user->role !== 'umum') {
            return back()->with('error', 'Pelatihan ini khusus diperuntukkan bagi peserta Umum.');
        }

        // Cek duplikasi pendaftaran
        $existing = Enrollment::where('training_id', $training->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return redirect()->route('kompetensi.ruang-belajar', $training->slug)
                ->with('info', 'Anda sudah terdaftar pada pelatihan ini.');
        }

        // Validasi kuota
        $sisaKuota = $training->sisaKuota();
        if (!is_null($sisaKuota) && $sisaKuota <= 0) {
            return back()->with('error', 'Kuota peserta pelatihan sudah penuh.');
        }

        // Validasi passcode jika kelas tertutup
        if (!empty($training->passcode) && $request->input('passcode') !== $training->passcode) {
            return back()->with('error', 'Kode akses (passcode) kelas tidak valid.');
        }

        // Pelatihan Mandiri bisa langsung Diterima; lainnya Menunggu Verifikasi
        $statusAwal = $training->jenis_pelatihan === 'Mandiri' ? 'Diterima' : 'Menunggu Verifikasi';

        Enrollment::create([
            'training_id'        => $training->id,
            'user_id'            => $user->id,
            'status_pendaftaran' => $statusAwal,
            'progres_persen'     => 0,
        ]);

        return redirect()->route('kompetensi.pelatihan-saya')
            ->with('success', 'Pendaftaran pelatihan berhasil dikirim.');
    }

    public function pelatihanSaya()
    {
        $enrollments = Enrollment::with(['training.category', 'certificate'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('modules.kompetensi.pelatihan-saya', compact('enrollments'));
    }

    // --- RUANG BELAJAR: MATERI, PRESENSI, TEST & EVALUASI ---

    public function ruangBelajar(Training $training)
    {
        $enrollment = Enrollment::with(['attendances', 'evaluation', 'certificate'])
            ->where('training_id', $training->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!in_array($enrollment->status_pendaftaran, ['Diterima', 'Lulus', 'Tidak Lulus'])) {
            return redirect()->route('kompetensi.pelatihan-saya')
                ->with('error', 'Pendaftaran Anda masih menunggu verifikasi penyelenggara.');
        }

        $training->load(['modules', 'assessments']);
        $pretests = $training->assessments->where('tipe', 'Pretest')->values();
        $posttests = $training->assessments->where('tipe', 'Posttest')->values();

        return view('modules.kompetensi.ruang-belajar', compact(
            'training', 'enrollment', 'pretests', 'posttests'
        ));
    }

    public function presensi(Request $request, Training $training)
    {
        $request->validate([
            'sesi' => ['required', 'string', 'max:100'],
        ]);

        $enrollment = Enrollment::where('training_id', $training->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $today = now()->toDateString();

        $sudahAbsen = Attendance::where('enrollment_id', $enrollment->id)
            ->where('tanggal_presensi', $today)
            ->where('sesi', $request->sesi)
            ->exists();

        if ($sudahAbsen) {
            return back()->with('info', 'Presensi untuk sesi ini hari ini sudah tercatat.');
        }

        Attendance::create([
            'enrollment_id'    => $enrollment->id,
            'tanggal_presensi' => $today,
            'sesi'             => $request->sesi,
            'waktu_hadir'      => now(),
            'status_kehadiran' => 'Hadir',
        ]);

        $this->recalculateProgress($enrollment);

        return back()->with('success', 'Presensi kehadiran berhasil dicatat.');
    }

    public function submitTest(Request $request, Training $training)
    {
        $request->validate([
            'tipe'     => ['required', 'in:Pretest,Posttest'],
            'jawaban'  => ['required', 'array'],
        ]);

        $enrollment = Enrollment::where('training_id', $training->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $questions = Assessment::where('training_id', $training->id)
            ->where('tipe', $request->tipe)
            ->get();

        if ($questions->isEmpty()) {
            return back()->with('error', 'Soal ' . $request->tipe . ' belum tersedia.');
        }

        $benar = 0;
        foreach ($questions as $q) {
            $pilihanUser = strtoupper((string) ($request->jawaban[$q->id] ?? ''));
            if ($pilihanUser === strtoupper($q->kunci_jawaban)) {
                $benar++;
            }
        }

        $skor = round(($benar / $questions->count()) * 100, 2);

        if ($request->tipe === 'Pretest') {
            $enrollment->update(['nilai_pretest' => $skor]);
        } else {
            $enrollment->update(['nilai_posttest' => $skor]);
        }

        $this->recalculateProgress($enrollment->fresh());

        return back()->with('success', "Nilai {$request->tipe} Anda: {$skor}");
    }

    public function simpanEvaluasi(Request $request, Training $training)
    {
        $data = $request->validate([
            'rating_materi'          => ['required', 'integer', 'min:1', 'max:5'],
            'rating_narasumber'      => ['required', 'integer', 'min:1', 'max:5'],
            'rating_penyelenggaraan' => ['required', 'integer', 'min:1', 'max:5'],
            'saran_masukan'          => ['nullable', 'string', 'max:1000'],
        ]);

        $enrollment = Enrollment::where('training_id', $training->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        Evaluation::updateOrCreate(
            ['enrollment_id' => $enrollment->id],
            $data
        );

        $enrollment->update(['sudah_evaluasi' => true]);
        $this->recalculateProgress($enrollment->fresh());

        return back()->with('success', 'Evaluasi penyelenggaraan berhasil disimpan.');
    }

    protected function recalculateProgress(Enrollment $enrollment): void
    {
        $training = $enrollment->training;
        $totalModules = max(1, $training->modules()->count());
        $attendanceCount = $enrollment->attendances()->count();

        $skor = 0;
        // Bobot: Presensi (25%), Pretest (15%), Posttest (35%), Evaluasi (25%)
        if ($attendanceCount > 0) {
            $skor += 25;
        }
        if (!is_null($enrollment->nilai_pretest)) {
            $skor += 15;
        }
        if (!is_null($enrollment->nilai_posttest)) {
            $skor += 35;
        }
        if ($enrollment->sudah_evaluasi) {
            $skor += 25;
        }

        $statusBaru = $enrollment->status_pendaftaran;

        // Jika posttest sudah dikerjakan & evaluasi selesai, tentukan kelulusan & draft sertifikat
        if (!is_null($enrollment->nilai_posttest) && $enrollment->sudah_evaluasi) {
            if ($enrollment->nilai_posttest >= $training->kkm_posttest) {
                $statusBaru = 'Lulus';
                $this->generateDraftCertificate($enrollment);
            } else {
                $statusBaru = 'Tidak Lulus';
            }
        }

        $enrollment->update([
            'progres_persen'     => min(100, $skor),
            'status_pendaftaran' => $statusBaru,
        ]);
    }

    protected function generateDraftCertificate(Enrollment $enrollment): void
    {
        if ($enrollment->certificate) {
            return;
        }

        $nomor = 'CERT/SIDIK-KLP/' . now()->format('Y/m') . '/' . strtoupper(Str::random(6));

        Certificate::create([
            'enrollment_id'    => $enrollment->id,
            'nomor_sertifikat' => $nomor,
            'jumlah_jp'        => $enrollment->training->total_jp,
            'tanggal_terbit'   => now()->toDateString(),
            'status_tte'       => 'Menunggu TTE',
            'tte_hash_token'   => hash('sha256', $nomor . '|' . $enrollment->id . '|' . Str::random(16)),
        ]);
    }

    // --- SERTIFIKAT & TTE ---

    public function sertifikatIndex()
    {
        $certificates = Certificate::with(['enrollment.training', 'penandatangan'])
            ->whereHas('enrollment', fn($q) => $q->where('user_id', Auth::id()))
            ->latest()
            ->get();

        return view('modules.kompetensi.sertifikat', compact('certificates'));
    }

    public function antreanTte()
    {
        $certificates = Certificate::with(['enrollment.user.opd', 'enrollment.training'])
            ->where('status_tte', 'Menunggu TTE')
            ->latest()
            ->get();

        return view('modules.kompetensi.tte-sertifikat', compact('certificates'));
    }

    public function prosesTte(Request $request, Certificate $certificate)
    {
        $request->validate([
            'aksi' => ['required', 'in:setujui,tolak'],
        ]);

        if ($request->aksi === 'setujui') {
            $certificate->update([
                'status_tte'       => 'Ditandatangani',
                'penandatangan_id' => Auth::id(),
                'tte_signed_at'    => now(),
            ]);

            return back()->with('success', 'Sertifikat ' . $certificate->nomor_sertifikat . ' berhasil ditandatangani secara elektronik (TTE).');
        }

        $certificate->update([
            'status_tte'       => 'Ditolak',
            'penandatangan_id' => Auth::id(),
        ]);

        return back()->with('warning', 'Pengajuan TTE sertifikat ditolak.');
    }

    // --- KELOLA PELATIHAN & VERIFIKASI PESERTA (ADMIN OPD & SUPERADMIN) ---

    public function kelolaIndex()
    {
        $user = Auth::user();
        $categories = TrainingCategory::all();

        $query = Training::with(['category', 'opd'])->withCount('enrollments');
        if ($user->role === 'admin_opd') {
            $query->where('opd_id', $user->opd_id);
        }

        $trainings = $query->latest()->get();

        return view('modules.kompetensi.kelola', compact('trainings', 'categories'));
    }

    public function storeTraining(Request $request)
    {
        $data = $request->validate([
            'category_id'       => ['required', 'exists:training_categories,id'],
            'judul'             => ['required', 'string', 'max:255'],
            'jenis_pelatihan'   => ['required', 'in:Mandiri,Webinar,Pelatihan Teknis,Klasikal,Blended'],
            'target_peserta'    => ['required', 'in:ASN,Umum,Semua'],
            'deskripsi'         => ['required', 'string'],
            'total_jp'          => ['required', 'integer', 'min:1'],
            'kuota'             => ['required', 'integer', 'min:0'],
            'kkm_posttest'      => ['required', 'numeric', 'min:0', 'max:100'],
            'tanggal_mulai'     => ['required', 'date'],
            'tanggal_selesai'   => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'lokasi_atau_link'  => ['nullable', 'string', 'max:255'],
            'passcode'          => ['nullable', 'string', 'max:50'],
            'status'            => ['required', 'in:Draft,Dibuka,Berlangsung,Selesai,Arsip'],
        ]);

        $user = Auth::user();
        $slug = Str::slug($data['judul']) . '-' . Str::lower(Str::random(4));

        DB::transaction(function () use ($data, $user, $slug) {
            $training = Training::create([
                ...$data,
                'slug'       => $slug,
                'opd_id'     => $user->opd_id,
                'created_by' => $user->id,
            ]);

            // Materi awal default agar ruang belajar siap digunakan
            TrainingModule::create([
                'training_id'     => $training->id,
                'urutan'          => 1,
                'judul_materi'    => 'Pendahuluan & Panduan Pembelajaran',
                'tipe_konten'     => 'Teks',
                'konten_atau_url' => $data['deskripsi'],
                'durasi_menit'    => 30,
            ]);
        });

        return back()->with('success', 'Program pelatihan berhasil ditambahkan.');
    }

    public function pesertaIndex()
    {
        $user = Auth::user();

        $query = Enrollment::with(['user.opd', 'training'])->latest();
        if ($user->role === 'admin_opd') {
            $query->whereHas('user', fn($q) => $q->where('opd_id', $user->opd_id));
        }

        $enrollments = $query->get();

        return view('modules.kompetensi.peserta', compact('enrollments'));
    }

    public function verifikasiPeserta(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'status_pendaftaran'  => ['required', 'in:Diterima,Ditolak'],
            'catatan_verifikator' => ['nullable', 'string', 'max:500'],
        ]);

        $enrollment->update([
            'status_pendaftaran'  => $request->status_pendaftaran,
            'catatan_verifikator' => $request->catatan_verifikator,
        ]);

        return back()->with('success', 'Status pendaftaran peserta berhasil diperbarui.');
    }

    // --- PUSTAKA & INOVASI KRENOVA ---

    public function pustakaIndex(Request $request)
    {
        $query = Pustaka::with('uploader')->latest();

        if ($request->filled('kategori')) {
            $query->where('kategori_pustaka', $request->kategori);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('penulis_atau_inovator', 'like', "%{$q}%");
            });
        }

        $pustakas = $query->paginate(10)->withQueryString();

        return view('modules.kompetensi.pustaka', compact('pustakas'));
    }

    public function storePustaka(Request $request)
    {
        $data = $request->validate([
            'judul'                 => ['required', 'string', 'max:255'],
            'kategori_pustaka'      => ['required', 'in:' . implode(',', \App\Models\Pustaka::KATEGORI)],
            'penulis_atau_inovator' => ['required', 'string', 'max:255'],
            'tahun_terbit'          => ['required', 'digits:4'],
            'ringkasan'             => ['nullable', 'string'],
            'tautan_eksternal'      => ['nullable', 'url', 'max:255'],
            'file_dokumen'          => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx', 'max:10240'],
        ]);

        $path = null;
        if ($request->hasFile('file_dokumen')) {
            $path = $request->file('file_dokumen')->store('pustaka', 'public');
        }

        Pustaka::create([
            ...$data,
            'uploaded_by'  => Auth::id(),
            'file_dokumen' => $path,
        ]);

        return back()->with('success', 'Dokumen/inovasi berhasil dipublikasikan ke Pustaka.');
    }
}