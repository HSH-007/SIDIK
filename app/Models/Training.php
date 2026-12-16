<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use \App\Models\Concerns\Klasifikasi;

    protected $guarded = ['id'];

    public const JENIS = ['Mandiri', 'Webinar', 'Pelatihan Teknis', 'Klasikal', 'Blended'];
    public const TARGET = ['ASN', 'Umum', 'Semua'];
    public const KELAS = ['Umum', 'Khusus'];
    public const STATUS = ['Draft', 'Dibuka', 'Berlangsung', 'Selesai', 'Arsip'];
    public const STATUS_PENDAFTARAN_AKTIF = ['Dibuka', 'Berlangsung'];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'kuota' => 'integer',
        'perlu_verifikasi' => 'boolean',
        'acak_soal' => 'boolean',
        'materi_wajib_sebelum_posttest' => 'boolean',
        'durasi_tes_menit' => 'integer',
        'maks_percobaan_posttest' => 'integer',
        'min_kehadiran_persen' => 'integer',
        'passcode' => 'encrypted',
    ];

    protected $hidden = ['passcode'];

    public function category()
    {
        return $this->belongsTo(TrainingCategory::class, 'category_id');
    }

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }

    public function modules()
    {
        return $this->hasMany(TrainingModule::class)->orderBy('urutan');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function sessions()
    {
        return $this->hasMany(TrainingSession::class)->orderBy('tanggal')->orderBy('jam_mulai');
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function isKhusus(): bool
    {
        return $this->kategori_kelas === 'Khusus';
    }

    /** Peserta yang menempati kuota (semua kecuali yang ditolak). */
    public function terisi(): int
    {
        return $this->enrollments()->where('status_pendaftaran', '!=', 'Ditolak')->count();
    }

    /** null = tidak terbatas */
    public function sisaKuota(): ?int
    {
        if ($this->kuota <= 0) {
            return null;
        }

        return max(0, $this->kuota - $this->terisi());
    }

    public function passcodeCocok(?string $input): bool
    {
        $asli = (string) $this->passcode;

        return $asli !== '' && hash_equals($asli, trim((string) $input));
    }

    public function diperuntukkanBagi(User $user): bool
    {
        return match ($this->target_peserta) {
            'ASN' => $user->isPegawai(),
            'Umum' => $user->role === 'umum',
            default => true,
        };
    }

    /** Alasan pengguna belum dapat mendaftar (null = boleh). Passcode dicek terpisah. */
    public function alasanTidakBisaDaftar(User $user): ?string
    {
        if (! in_array($this->status, self::STATUS_PENDAFTARAN_AKTIF, true)) {
            return 'Pendaftaran belum dibuka atau sudah ditutup.';
        }
        if (! $this->diperuntukkanBagi($user)) {
            return $this->target_peserta === 'ASN'
                ? 'Pelatihan ini khusus ASN (login dengan akun kepegawaian).'
                : 'Pelatihan ini diperuntukkan bagi peserta umum.';
        }
        if ($this->sisaKuota() === 0) {
            return 'Kuota peserta sudah penuh.';
        }

        return null;
    }
}
