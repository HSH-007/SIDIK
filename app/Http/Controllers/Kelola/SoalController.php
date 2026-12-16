<?php

namespace App\Http\Controllers\Kelola;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SoalController extends Controller
{
    use ResolvesTraining;

    private const MAKS_BARIS_IMPOR = 500;

    private function rules(): array
    {
        return [
            'tipe' => ['required', Rule::in(Assessment::TIPE)],
            'pertanyaan' => ['required', 'string', 'max:2000'],
            'opsi_a' => ['required', 'string', 'max:500'],
            'opsi_b' => ['required', 'string', 'max:500'],
            'opsi_c' => ['required', 'string', 'max:500'],
            'opsi_d' => ['required', 'string', 'max:500'],
            'kunci_jawaban' => ['required', Rule::in(Assessment::OPSI)],
            'penjelasan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function index(int $id): View
    {
        $training = $this->kelolaTraining($id);
        $soal = Assessment::where('training_id', $training->id)->orderBy('tipe', 'desc')->orderBy('id')->get()->groupBy('tipe');

        return view('kelola.soal', [
            'training' => $training,
            'pretest' => $soal['Pretest'] ?? collect(),
            'posttest' => $soal['Posttest'] ?? collect(),
        ]);
    }

    public function store(Request $request, int $id): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        Assessment::create($request->validate($this->rules()) + ['training_id' => $training->id]);

        return back()->with('success', 'Soal ditambahkan.');
    }

    public function update(Request $request, int $id, int $soalId): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        $soal = Assessment::where('training_id', $training->id)->findOrFail($soalId);
        $soal->update($request->validate($this->rules()));

        return back()->with('success', 'Soal diperbarui.');
    }

    public function destroy(int $id, int $soalId): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        Assessment::where('training_id', $training->id)->findOrFail($soalId)->delete();

        return back()->with('success', 'Soal dihapus.');
    }

    public function pengaturan(Request $request, int $id): RedirectResponse
    {
        $training = $this->kelolaTraining($id);

        $data = $request->validate([
            'kkm_posttest' => ['required', 'numeric', 'between:0,100'],
            'durasi_tes_menit' => ['nullable', 'integer', 'between:1,600'],
            'maks_percobaan_posttest' => ['required', 'integer', 'between:1,10'],
            'min_kehadiran_persen' => ['required', 'integer', 'between:0,100'],
        ]);
        $data['acak_soal'] = $request->boolean('acak_soal');

        $training->update($data);

        return back()->with('success', 'Pengaturan tes disimpan.');
    }

    /** Salin semua soal Pre-test menjadi Post-test (hanya bila Post-test masih kosong). */
    public function salin(int $id): RedirectResponse
    {
        $training = $this->kelolaTraining($id);

        if (Assessment::where('training_id', $training->id)->where('tipe', 'Posttest')->exists()) {
            return back()->with('error', 'Post-test sudah berisi soal; hapus dulu bila ingin menyalin ulang.');
        }

        $sumber = Assessment::where('training_id', $training->id)->where('tipe', 'Pretest')->get();
        if ($sumber->isEmpty()) {
            return back()->with('error', 'Pre-test belum memiliki soal.');
        }

        DB::transaction(fn () => $sumber->each(fn ($s) => Assessment::create(
            collect($s->only(['pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'kunci_jawaban', 'penjelasan']))->all()
            + ['training_id' => $training->id, 'tipe' => 'Posttest']
        )));

        return back()->with('success', $sumber->count() . ' soal disalin ke Post-test.');
    }

    public function template()
    {
        return $this->csv(
            'template-soal.csv',
            ['tipe', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'kunci', 'penjelasan'],
            [['Pretest', 'Contoh pertanyaan?', 'Jawaban A', 'Jawaban B', 'Jawaban C', 'Jawaban D', 'B', 'Pembahasan singkat (opsional)']]
        );
    }

    /** Impor CSV (pemisah koma atau titik koma). Semua baris valid atau tidak ada yang disimpan. */
    public function impor(Request $request, int $id): RedirectResponse
    {
        $training = $this->kelolaTraining($id);
        $request->validate(['berkas' => ['required', 'file', 'mimes:csv,txt', 'max:1024']]);

        $handle = fopen($request->file('berkas')->getRealPath(), 'r');
        $baris1 = fgets($handle);
        rewind($handle);
        $pemisah = substr_count((string) $baris1, ';') > substr_count((string) $baris1, ',') ? ';' : ',';

        $header = fgetcsv($handle, 0, $pemisah);
        $header = array_map(fn ($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $header ?: []);
        $wajib = ['tipe', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'kunci'];
        if (array_diff($wajib, $header)) {
            fclose($handle);

            return back()->with('error', 'Kolom wajib: ' . implode(', ', $wajib) . '. Gunakan template.');
        }

        $rows = [];
        $galat = [];
        $no = 1;
        while (($cols = fgetcsv($handle, 0, $pemisah)) !== false) {
            $no++;
            if (count(array_filter($cols, fn ($c) => trim((string) $c) !== '')) === 0) {
                continue;
            }
            if (count($rows) >= self::MAKS_BARIS_IMPOR) {
                $galat[] = 'Maksimal ' . self::MAKS_BARIS_IMPOR . ' soal per impor.';
                break;
            }

            $r = [];
            foreach ($header as $i => $h) {
                $r[$h] = trim((string) ($cols[$i] ?? ''));
            }
            $r['tipe'] = ucfirst(strtolower($r['tipe'] ?? ''));
            $r['tipe'] = $r['tipe'] === 'Pre-test' ? 'Pretest' : ($r['tipe'] === 'Post-test' ? 'Posttest' : $r['tipe']);
            $r['kunci'] = strtoupper($r['kunci'] ?? '');

            $v = Validator::make($r, [
                'tipe' => ['required', Rule::in(Assessment::TIPE)],
                'pertanyaan' => ['required', 'max:2000'],
                'opsi_a' => ['required', 'max:500'], 'opsi_b' => ['required', 'max:500'],
                'opsi_c' => ['required', 'max:500'], 'opsi_d' => ['required', 'max:500'],
                'kunci' => ['required', Rule::in(Assessment::OPSI)],
            ]);
            if ($v->fails()) {
                $galat[] = "Baris {$no}: " . $v->errors()->first();
                continue;
            }

            $rows[] = [
                'training_id' => $training->id,
                'tipe' => $r['tipe'],
                'pertanyaan' => $r['pertanyaan'],
                'opsi_a' => $r['opsi_a'], 'opsi_b' => $r['opsi_b'], 'opsi_c' => $r['opsi_c'], 'opsi_d' => $r['opsi_d'],
                'kunci_jawaban' => $r['kunci'],
                'penjelasan' => ($r['penjelasan'] ?? '') !== '' ? $r['penjelasan'] : null,
                'created_at' => now(), 'updated_at' => now(),
            ];
        }
        fclose($handle);

        if ($galat) {
            return back()->with('error', 'Impor dibatalkan. ' . implode(' | ', array_slice($galat, 0, 5)));
        }
        if (! $rows) {
            return back()->with('error', 'Berkas tidak berisi soal.');
        }

        DB::table('assessments')->insert($rows);

        return back()->with('success', count($rows) . ' soal berhasil diimpor.');
    }
}
