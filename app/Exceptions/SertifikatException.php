<?php

namespace App\Exceptions;

use RuntimeException;

/** Proses sertifikat/TTE ditolak karena aturan bisnis; pesan aman ditampilkan. */
class SertifikatException extends RuntimeException
{
}
