<?php

namespace App\Services;

use App\Models\Certificate;
use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Support\Carbon;

/**
 * Membuat PDF sertifikat (A4 landscape) dengan QR verifikasi.
 * Memerlukan: composer require dompdf/dompdf endroid/qr-code
 */
class SertifikatPdfService
{
    public function render(Certificate $cert): string
    {
        $data = $this->data($cert);
        $html = view('sertifikat.pdf', $data)->render();

        return $this->pdf($html);
    }

    /** Data siap-pakai untuk template (format teks dilakukan di sini agar template tetap sederhana). */
    public function data(Certificate $cert): array
    {
        $cert->loadMissing(['enrollment.user', 'enrollment.training.opd', 'penandatangan']);

        $e = $cert->enrollment;
        $t = $e->training;
        $ttd = $cert->penandatangan;
        $warna = [
            'utama' => config('sidik.sertifikat.warna_utama', '#3b1c71'),
            'aksen' => config('sidik.sertifikat.warna_aksen', '#c8962e'),
            'judul' => config('sidik.sertifikat.warna_judul', '#c8102e'),
        ];

        $namaOpd = (string) ($t->opd?->nama_opd ?? 'Badan Kepegawaian dan Pengembangan Sumber Daya Manusia');
        $daerah = (string) config('sidik.sertifikat.nama_daerah', 'KABUPATEN KULON PROGO');
        $lembaga = mb_strtoupper($namaOpd) . (str_contains(mb_strtoupper($namaOpd), 'KULON PROGO') ? '' : ' ' . $daerah);

        return [
            'nomor' => $cert->nomor_sertifikat,
            'lembaga' => $lembaga,
            'jabatanPenandatangan' => $ttd?->jabatan ?: 'Kepala ' . $namaOpd . ' ' . ucwords(strtolower($daerah)),
            'dasar' => config('sidik.sertifikat.dasar_hukum'),
            'nama' => $e->user->name,
            'nip' => $e->user->nip,
            'jenisJudul' => $this->gabungJenis($t->jenis_pelatihan, $t->judul),
            'ukuranNama' => $this->ukuranNama($e->user->name),
            'penyelenggara' => $namaOpd . ' ' . ucwords(strtolower($daerah)),
            'tanggalAcara' => $this->rentangTanggal($t->tanggal_mulai, $t->tanggal_selesai),
            'jp' => $cert->jumlah_jp,
            'predikat' => $this->predikat($e->nilai_posttest),
            'tempat' => config('sidik.sertifikat.tempat_terbit', 'Wates'),
            'tanggalTerbit' => $cert->tanggal_terbit->copy()->locale('id')->translatedFormat('j F Y'),
            'ttdNama' => $ttd?->name,
            'ttdPangkat' => $ttd?->pangkat_golongan,
            'ttdNip' => $ttd?->nip,
            'qr' => $this->qrDataUri($cert->urlVerifikasi()),
            'logo' => $this->logoTransparan(public_path('images/logo-bkpsdm.jpg')),
            'dekor' => $this->dekor($warna['utama'], $warna['aksen']),
            'warna' => $warna,
        ];
    }

    public function pdf(string $html): string
    {
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->output();
    }

    /** "Webinar" + "Webinar Sosialisasi X" -> "Webinar Sosialisasi X" (hindari kata ganda). */
    private function gabungJenis(string $jenis, string $judul): string
    {
        return str_contains(mb_strtolower($judul), mb_strtolower($jenis)) ? $judul : $jenis . ' ' . $judul;
    }

    /** Ukuran huruf nama (pt) menyesuaikan panjang agar tidak menabrak blok tanda tangan. */
    private function ukuranNama(string $nama): int
    {
        $n = mb_strlen($nama);

        return $n <= 34 ? 22 : ($n <= 52 ? 17 : 14);
    }

    /**
     * Logo JPG berlatar putih -> PNG transparan (piksel putih menjadi bening) agar watermark tidak berbingkai.
     * Memerlukan ekstensi GD; bila tidak ada/gagal, logo asli dipakai apa adanya.
     */
    private function logoTransparan(string $path): ?string
    {
        static $cache = [];
        if (! is_file($path)) {
            return null;
        }
        if (isset($cache[$path])) {
            return $cache[$path];
        }

        $mentah = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($path));
        if (! function_exists('imagecreatefromjpeg') || ! ($src = @imagecreatefromjpeg($path))) {
            return $cache[$path] = $mentah;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $dst = imagecreatetruecolor($w, $h);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $rgb = imagecolorat($src, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $opak = min(1, (255 - min($r, $g, $b)) / 90);   // putih -> bening, warna pekat -> penuh
                imagesetpixel($dst, $x, $y, imagecolorallocatealpha($dst, $r, $g, $b, 127 - (int) round($opak * 127)));
            }
        }

        ob_start();
        imagepng($dst);
        $png = ob_get_clean();

        return $cache[$path] = 'data:image/png;base64,' . base64_encode($png);
    }

    private function predikat($nilai): ?string
    {
        if ($nilai === null) {
            return null;
        }

        return $nilai >= 85 ? 'Sangat Baik' : ($nilai >= 70 ? 'Baik' : 'Cukup');
    }

    private function rentangTanggal(Carbon $mulai, Carbon $selesai): string
    {
        $mulai = $mulai->copy()->locale('id');
        $selesai = $selesai->copy()->locale('id');

        if ($mulai->isSameDay($selesai)) {
            return $mulai->translatedFormat('j F Y');
        }
        if ($mulai->format('Y-m') === $selesai->format('Y-m')) {
            return $mulai->translatedFormat('j') . ' – ' . $selesai->translatedFormat('j F Y');
        }

        return $mulai->translatedFormat('j F Y') . ' – ' . $selesai->translatedFormat('j F Y');
    }

    /** Pita diagonal pada empat sudut (SVG polygon sederhana agar kompatibel dengan dompdf). */
    private function dekor(string $utama, string $aksen): array
    {
        $W = 220;
        $H = 88;
        $pita = [
            [$utama, 150, 0],       // pita utama
            [$aksen, 166, 150],     // pita emas
            ['#8b6fcf', 174, 166],  // pita tipis
        ];
        $rasio = $H / $W;

        $buat = function (bool $flipX, bool $flipY) use ($W, $H, $pita, $rasio) {
            $map = fn ($x, $y) => ($flipX ? $W - $x : $x) . ',' . ($flipY ? $H - $y : $y);
            $poly = '';
            foreach ($pita as [$warna, $luar, $dalam]) {
                $titik = [$map($dalam, 0), $map($luar, 0), $map(0, round($luar * $rasio, 2)), $map(0, round($dalam * $rasio, 2))];
                $poly .= '<polygon points="' . implode(' ', array_unique($titik)) . '" fill="' . $warna . '"/>';
            }
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $W . '" height="' . $H . '" viewBox="0 0 ' . $W . ' ' . $H . '">' . $poly . '</svg>';

            return 'data:image/svg+xml;base64,' . base64_encode($svg);
        };

        return ['tl' => $buat(false, false), 'tr' => $buat(true, false), 'bl' => $buat(false, true), 'br' => $buat(true, true)];
    }

    private function qrDataUri(string $data): string
    {
        $qr = new QrCode(data: $data, size: 240, margin: 0);
        // PNG bila ekstensi GD tersedia; SVG sebagai cadangan
        $writer = extension_loaded('gd') ? new PngWriter() : new SvgWriter();

        return $writer->write($qr)->getDataUri();
    }
}
