<?php

namespace App\Http\Controllers\Kelola;

use App\Http\Controllers\Controller;
use App\Models\TrainingModule;
use App\Support\HtmlBersih;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MateriController extends Controller
{
    use ResolvesTraining;

    private function rules(Request $request, bool $baru): array
    {
        $tipe = $request->input('tipe_konten');

        return [
            'judul_materi' => ['required', 'string', 'max:255'],
            'tipe_konten' => ['required', Rule::in(TrainingModule::TIPE)],
            'durasi_menit' => ['required', 'integer', 'between:1,600'],
            'konten_atau_url' => match ($tipe) {
                'Video', 'Link' => ['required', 'url:http,https', 'max:500'],
                'Teks' => ['required', 'string', 'max:60000'],
                default => ['nullable'],
            },
            'berkas' => [$tipe === 'PDF' && $baru ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:20480'],
        ];
    }

    private function modul(int $trainingId, int $modulId): TrainingModule
    {
        return TrainingModule::where('training_id', $trainingId)->findOrFail($modulId);
    }

    /** Urutkan ulang 1..n agar tidak ada celah/duplikat. */
    private function rapikanUrutan(int $trainingId): void
    {
        TrainingModule::where('training_id', $trainingId)->orderBy('urutan')->orderBy('id')->get()
            ->each(fn ($m, $i) => $m->urutan !== $i + 1 ? $m->update(['urutan' => $i + 1]) : null);
    }

    public function index(int $id): View
    {
        $training = $this->kelolaTraining($id);
        $modules = $training->modules()->withCount('completions')->get();
        $pesertaAktif = $training->enrollments()->whereIn('status_pendaftaran', ['Diterima', 'Lulus', 'Tidak Lulus'])->count();

        return view('kelola.materi', compact('training', 'modules', 'pesertaAktif'));
    }

    public function store(Request $request, int $id): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        $data = $request->validate($this->rules($request, true));

        $this->simpan(new TrainingModule(['training_id' => $training->id]), $data, $request, $training->modules()->max('urutan') + 1);

        return back()->with('success', 'Materi ditambahkan.');
    }

    public function update(Request $request, int $id, int $modulId): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        $modul = $this->modul($training->id, $modulId);
        $data = $request->validate($this->rules($request, false));

        $this->simpan($modul, $data, $request, $modul->urutan);

        return back()->with('success', 'Materi diperbarui.');
    }

    private function simpan(TrainingModule $modul, array $data, Request $request, int $urutan): void
    {
        $tipe = $data['tipe_konten'];
        $filePath = $modul->file_path;

        if ($tipe === 'PDF') {
            if ($request->hasFile('berkas')) {
                $baru = $request->file('berkas')->store('materi/' . $modul->training_id, 'local');
                if ($filePath) {
                    Storage::disk('local')->delete($filePath);
                }
                $filePath = $baru;
            }
            if (! $filePath) {
                throw ValidationException::withMessages(['berkas' => 'Berkas PDF wajib diunggah untuk jenis materi PDF.']);
            }
        } elseif ($filePath) {
            Storage::disk('local')->delete($filePath);
            $filePath = null;
        }

        $konten = match ($tipe) {
            'Teks' => HtmlBersih::bersihkan($data['konten_atau_url']),
            'Video', 'Link' => $data['konten_atau_url'],
            default => null,
        };

        $modul->fill([
            'judul_materi' => $data['judul_materi'],
            'tipe_konten' => $tipe,
            'durasi_menit' => (int) $data['durasi_menit'],
            'konten_atau_url' => $konten,
            'file_path' => $filePath,
            'urutan' => $urutan,
        ])->save();
    }

    public function destroy(int $id, int $modulId): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        $modul = $this->modul($training->id, $modulId);

        DB::transaction(function () use ($modul, $training) {
            if ($modul->file_path) {
                Storage::disk('local')->delete($modul->file_path);
            }
            $modul->delete();
            $this->rapikanUrutan($training->id);
        });

        return back()->with('success', 'Materi dihapus beserta catatan penyelesaiannya.');
    }

    public function pindah(Request $request, int $id, int $modulId): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        $arah = $request->validate(['arah' => ['required', Rule::in(['naik', 'turun'])]])['arah'];

        DB::transaction(function () use ($training, $modulId, $arah) {
            $this->rapikanUrutan($training->id);
            $daftar = TrainingModule::where('training_id', $training->id)->orderBy('urutan')->lockForUpdate()->get()->values();
            $i = $daftar->search(fn ($m) => $m->id === $modulId);
            $j = $arah === 'naik' ? $i - 1 : $i + 1;

            if ($i === false || $j < 0 || $j >= $daftar->count()) {
                return;
            }
            [$a, $b] = [$daftar[$i]->urutan, $daftar[$j]->urutan];
            $daftar[$i]->update(['urutan' => $b]);
            $daftar[$j]->update(['urutan' => $a]);
        });

        return back();
    }

    public function pengaturan(Request $request, int $id): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        $training->update(['materi_wajib_sebelum_posttest' => $request->boolean('materi_wajib_sebelum_posttest')]);

        return back()->with('success', 'Pengaturan materi disimpan.');
    }
}
