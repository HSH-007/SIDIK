<?php

namespace App\Http\Controllers\Kelola;

use App\Models\Training;

trait ResolvesTraining
{
    /** Ambil pelatihan dan pastikan pengguna berhak mengelolanya. */
    protected function kelolaTraining(int $id): Training
    {
        $training = Training::findOrFail($id);
        abort_unless(auth()->user()->bisaKelola($training), 403);

        return $training;
    }

    protected function csv(string $filename, array $header, iterable $rows)
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, $header);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
