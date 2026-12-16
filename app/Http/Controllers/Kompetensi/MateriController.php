<?php

namespace App\Http\Controllers\Kompetensi;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\ModuleCompletion;
use App\Models\Training;
use App\Models\TrainingModule;
use App\Services\KelulusanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MateriController extends Controller
{
    /** Peserta aktif atau pengelola pelatihan. Mengembalikan [training, enrollment|null]. */
    private function akses(Request $request, int $trainingId): array
    {
        $training = Training::findOrFail($trainingId);
        $user = $request->user();

        $enrollment = Enrollment::where('training_id', $trainingId)
            ->where('user_id', $user->id)
            ->whereIn('status_pendaftaran', ['Diterima', 'Lulus', 'Tidak Lulus'])
            ->first();

        abort_unless($enrollment || $user->bisaKelola($training), 403);

        return [$training, $enrollment];
    }

    public function show(Request $request, int $id, int $modulId): View
    {
        [$training, $enrollment] = $this->akses($request, $id);

        $modules = $training->modules()->get();
        $modul = $modules->firstWhere('id', $modulId) ?? abort(404);
        $idx = $modules->search(fn ($m) => $m->id === $modul->id);

        return view('kompetensi.materi', [
            'training' => $training,
            'modul' => $modul,
            'sebelumnya' => $idx > 0 ? $modules[$idx - 1] : null,
            'berikutnya' => $modules[$idx + 1] ?? null,
            'enrollment' => $enrollment,
            'selesai' => $enrollment ? $enrollment->moduleCompletions()->where('training_module_id', $modul->id)->exists() : false,
            'embed' => $modul->embedUrl(),
        ]);
    }

    /** PDF disajikan lewat controller (disimpan privat, tidak bisa diakses via URL langsung). */
    public function berkas(Request $request, int $id, int $modulId)
    {
        [$training] = $this->akses($request, $id);
        $modul = TrainingModule::where('training_id', $training->id)->findOrFail($modulId);

        abort_unless($modul->tipe_konten === 'PDF' && $modul->file_path && Storage::disk('local')->exists($modul->file_path), 404);

        return Storage::disk('local')->response(
            $modul->file_path,
            Str::slug($modul->judul_materi) . '.pdf',
            ['Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff'],
            'inline'
        );
    }

    public function selesai(Request $request, int $id, int $modulId, KelulusanService $kelulusan): RedirectResponse
    {
        [$training, $enrollment] = $this->akses($request, $id);
        abort_unless($enrollment, 403);

        $modul = TrainingModule::where('training_id', $training->id)->findOrFail($modulId);

        ModuleCompletion::firstOrCreate(
            ['enrollment_id' => $enrollment->id, 'training_module_id' => $modul->id],
            ['selesai_at' => now()]
        );
        $kelulusan->sinkron($enrollment);

        $berikutnya = $training->modules()->where('urutan', '>', $modul->urutan)->first();

        return $berikutnya
            ? redirect()->route('kompetensi.materi.show', [$training->id, $berikutnya->id])->with('success', 'Materi ditandai selesai.')
            : redirect()->route('kompetensi.ruang-belajar.index', ['katalog' => $training->id])->with('success', 'Materi ditandai selesai. Semua materi sudah dilalui.');
    }
}
