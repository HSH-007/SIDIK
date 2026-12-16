<?php

namespace App\Console\Commands;

use App\Models\Opd;
use App\Services\OpdSyncService;
use Illuminate\Console\Command;

class SyncOpdDataCommand extends Command
{
    protected $signature = 'sidik:sync-opd {opd_id? : ID OPD tertentu (kosongkan untuk sinkronisasi semua OPD)}';
    protected $description = 'Sinkronisasi data pegawai eksternal dari api_endpoint tiap OPD ke SIDIK';

    public function handle(OpdSyncService $syncService): int
    {
        $opdId = $this->argument('opd_id');

        if ($opdId) {
            $opd = Opd::find($opdId);
            if (!$opd) {
                $this->error("OPD dengan ID {$opdId} tidak ditemukan.");
                return self::FAILURE;
            }

            $res = $syncService->syncOpd($opd);
            $res['success'] ? $this->info($res['message']) : $this->warn($res['message']);
            return $res['success'] ? self::SUCCESS : self::FAILURE;
        }

        $reports = $syncService->syncAllOpds();
        if (empty($reports)) {
            $this->warn('Tidak ada OPD yang memiliki api_endpoint terkonfigurasi.');
            return self::SUCCESS;
        }

        $this->table(
            ['OPD', 'Status', 'Disinkronkan', 'Dilewati', 'Keterangan'],
            collect($reports)->map(fn ($r) => [
                $r['singkatan'],
                $r['success'] ? 'OK' : 'GAGAL',
                $r['synced_count'],
                $r['skipped_count'],
                $r['message'],
            ])->toArray()
        );

        return self::SUCCESS;
    }
}