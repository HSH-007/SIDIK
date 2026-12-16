<?php

namespace App\Services;

use App\Models\Opd;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class OpdSyncService
{
    /**
     * Sinkronisasi data pegawai untuk satu OPD tertentu.
     *
     * @return array{success: bool, message: string, synced_count: int, skipped_count: int, source: string}
     */
    public function syncOpd(Opd $opd): array
    {
        $endpoint = trim((string) $opd->api_endpoint);
        $timeout = (int) config('services.opd_sync.timeout', 15);
        $token = config('services.opd_sync.bearer_token');

        if ($endpoint === '') {
            return [
                'success'       => false,
                'message'       => "OPD {$opd->singkatan} belum memiliki api_endpoint yang dikonfigurasi.",
                'synced_count'  => 0,
                'skipped_count' => 0,
                'source'        => 'none',
            ];
        }

        try {
            $request = Http::timeout($timeout)
                ->acceptJson()
                ->retry(2, 200);

            if (!empty($token)) {
                $request = $request->withToken($token);
            }

            $response = $request->get($endpoint);

            if ($response->failed()) {
                return [
                    'success'       => false,
                    'message'       => "Endpoint {$endpoint} merespons status HTTP {$response->status()}.",
                    'synced_count'  => 0,
                    'skipped_count' => 0,
                    'source'        => 'http_error',
                ];
            }

            $payload = $response->json();
            $records = $this->extractEmployeeRecords(is_array($payload) ? $payload : []);

            $result = $this->upsertEmployees($opd, $records);

            return [
                'success'       => true,
                'message'       => "Sinkronisasi {$opd->singkatan} berhasil: {$result['synced']} pegawai diperbarui, {$result['skipped']} dilewati.",
                'synced_count'  => $result['synced'],
                'skipped_count' => $result['skipped'],
                'source'        => 'api',
            ];
        } catch (Throwable $e) {
            Log::warning("Gagal sinkronisasi API OPD [{$opd->singkatan}]: " . $e->getMessage());

            return [
                'success'       => false,
                'message'       => "Gagal menghubungi endpoint {$endpoint}: " . $e->getMessage(),
                'synced_count'  => 0,
                'skipped_count' => 0,
                'source'        => 'exception',
            ];
        }
    }

    /**
     * Sinkronisasi seluruh OPD yang memiliki api_endpoint.
     *
     * @return array<int, array<string, mixed>>
     */
    public function syncAllOpds(): array
    {
        $opds = Opd::whereNotNull('api_endpoint')
            ->where('api_endpoint', '!=', '')
            ->orderBy('nama_opd')
            ->get();

        $reports = [];
        foreach ($opds as $opd) {
            $res = $this->syncOpd($opd);
            $reports[] = [
                'opd_id'   => $opd->id,
                'opd_nama' => $opd->nama_opd,
                'singkatan'=> $opd->singkatan,
                ...$res,
            ];
        }

        return $reports;
    }

    /**
     * Ekstrak array data pegawai dari berbagai kemungkinan format JSON API OPD.
     */
    protected function extractEmployeeRecords(array $payload): array
    {
        if (isset($payload['data']) && is_array($payload['data'])) {
            return $payload['data'];
        }

        if (isset($payload['pegawai']) && is_array($payload['pegawai'])) {
            return $payload['pegawai'];
        }

        if (array_is_list($payload)) {
            return $payload;
        }

        return [];
    }

    /**
     * Simpan atau perbarui data pegawai ASN ke tabel users.
     *
     * @return array{synced: int, skipped: int}
     */
    protected function upsertEmployees(Opd $opd, array $records): array
    {
        $synced = 0;
        $skipped = 0;

        foreach ($records as $row) {
            if (!is_array($row)) {
                $skipped++;
                continue;
            }

            $nip = preg_replace('/\D/', '', (string) ($row['nip'] ?? ''));
            $nama = trim((string) ($row['nama'] ?? $row['name'] ?? ''));

            if (strlen($nip) !== 18 || $nama === '') {
                $skipped++;
                continue;
            }

            $existing = User::where('nip', $nip)->first();

            // Jangan timpa role akun struktural/admin/superadmin/umum jika NIP sudah ada
            if ($existing && $existing->role !== 'asn') {
                $existing->update([
                    'name'             => $nama,
                    'opd_id'           => $opd->id,
                    'jabatan'          => $row['jabatan'] ?? $existing->jabatan,
                    'pangkat_golongan' => $row['pangkat_golongan'] ?? $row['golongan'] ?? $existing->pangkat_golongan,
                ]);
                $synced++;
                continue;
            }

            $email = trim((string) ($row['email'] ?? ''));
            if ($email === '') {
                $email = $existing?->email ?: "{$nip}@kulonprogokab.go.id";
            }

            // Hindari bentrok unique email dengan user lain
            $emailTakenByOther = User::where('email', $email)
                ->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))
                ->exists();

            if ($emailTakenByOther) {
                $email = "{$nip}." . Str::lower(Str::random(4)) . "@kulonprogokab.go.id";
            }

            User::updateOrCreate(
                ['nip' => $nip],
                [
                    'name'             => $nama,
                    'email'            => $email,
                    'opd_id'           => $opd->id,
                    'jabatan'          => $row['jabatan'] ?? 'Pegawai Negeri Sipil',
                    'pangkat_golongan' => $row['pangkat_golongan'] ?? $row['golongan'] ?? '-',
                    'role'             => 'asn',
                    'is_active'        => isset($row['is_active']) ? (bool) $row['is_active'] : true,
                    'password'         => $existing?->password ?? Hash::make(Str::random(24)),
                ]
            );

            $synced++;
        }

        return ['synced' => $synced, 'skipped' => $skipped];
    }
}