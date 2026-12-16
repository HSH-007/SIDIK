<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\View\View;

class VerifikasiSertifikatController extends Controller
{
    /** Halaman publik (tanpa login) tujuan QR pada sertifikat. */
    public function show(string $token): View
    {
        $cert = Certificate::with(['enrollment.user', 'enrollment.training.opd', 'penandatangan'])
            ->where('tte_hash_token', strtoupper($token))
            ->where('status_tte', 'Ditandatangani')
            ->first();

        return view('sertifikat.verifikasi', ['cert' => $cert]);
    }
}
