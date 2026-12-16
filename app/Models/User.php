<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'opd_id', 'name', 'nip', 'nik', 'jabatan', 'pangkat_golongan',
        'email', 'no_hp', 'password', 'role', 'google_id', 'avatar', 'is_active'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function studyLeaves()
    {
        return $this->hasMany(StudyLeave::class);
    }

    /** Akun kepegawaian (bukan peserta umum Gmail). */
    public function isPegawai(): bool
    {
        return in_array($this->role, ['asn', 'admin_opd', 'superadmin', 'kepala_opd'], true);
    }

    /** Kurator ide KRENOVA: Superadmin, atau Admin OPD dari OPD kurator (BAPPERIDA; lihat config sidik.krenova). */
    public function bisaKurasiKrenova(): bool
    {
        if ($this->role === 'superadmin') {
            return true;
        }

        return $this->role === 'admin_opd'
            && $this->opd
            && strcasecmp((string) $this->opd->singkatan, (string) config('sidik.krenova.opd_kurator')) === 0;
    }

    public function isPengelolaPelatihan(): bool
    {
        return in_array($this->role, ['superadmin', 'admin_opd'], true);
    }

    /** Superadmin: semua; Admin OPD: hanya pelatihan penyelenggara OPD-nya. */
    public function bisaKelola(object $training): bool
    {
        return $this->role === 'superadmin'
            || ($this->role === 'admin_opd' && $this->opd_id && (int) $training->opd_id === (int) $this->opd_id);
    }

    // Helper total JP yang sudah lulus & ber-TTE
    public function totalJpTerkumpul(): int
    {
        return Certificate::whereHas('enrollment', fn($q) => $q->where('user_id', $this->id))
            ->where('status_tte', 'Ditandatangani')
            ->sum('jumlah_jp');
    }
}
