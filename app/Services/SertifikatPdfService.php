<?php

namespace App\Services;

use App\Models\Certificate;
use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;

/**
 * Membuat PDF sertifikat (A4 landscape) dengan QR verifikasi.
 * Memerlukan: composer require dompdf/dompdf endroid/qr-code
 */
class SertifikatPdfService
{
    public function render(Certificate $cert): string
    {
        $cert->loadMissing(['enrollment.user', 'enrollment.training.opd', 'penandatangan']);

        $logo = public_path('images/logo-bkpsdm.jpg');

        $html = view('sertifikat.pdf', [
            'cert' => $cert,
            'peserta' => $cert->enrollment->user,
            'training' => $cert->enrollment->training,
            'penandatangan' => $cert->penandatangan,
            'qr' => $this->qrDataUri($cert->urlVerifikasi()),
            'logo' => is_file($logo) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logo)) : null,
        ])->render();

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->output();
    }

    private function qrDataUri(string $data): string
    {
        $qr = new QrCode(data: $data, size: 240, margin: 0);
        // PNG bila ekstensi GD tersedia; SVG sebagai cadangan
        $writer = extension_loaded('gd') ? new PngWriter() : new SvgWriter();

        return $writer->write($qr)->getDataUri();
    }
}
