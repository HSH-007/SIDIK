<?php

namespace App\Exceptions;

use RuntimeException;

/** Pendaftaran ditolak karena aturan bisnis; pesan aman ditampilkan ke pengguna. */
class PendaftaranException extends RuntimeException
{
}
