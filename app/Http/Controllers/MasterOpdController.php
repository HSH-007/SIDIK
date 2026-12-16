<?php

namespace App\Http\Controllers;

use App\Models\Opd;
use App\Models\User;
use App\Services\OpdSyncService;
use Illuminate\Http\Request;

class MasterOpdController extends Controller
{
    public function index(Request $request)
    {
        $query = Opd::withCount('users')->orderBy('nama_opd');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_opd', 'like', "%{$q}%")
                    ->orWhere('singkatan', 'like', "%{$q}%");
            });
        }

        $opds = $query->paginate(15)->withQueryString();

        return view('modules.master.opd', compact('opds'));
    }

    public function updateEndpoint(Request $request, Opd $opd)
    {
        $validated = $request->validate([
            'api_endpoint' => ['nullable', 'url', 'max:255'],
        ], [
            'api_endpoint.url' => 'Format URL API Endpoint harus valid (contoh: https://simpeg.kulonprogokab.go.id/api/pegawai).',
        ]);

        $opd->update([
            'api_endpoint' => $validated['api_endpoint'],
        ]);

        return back()->with('success', "API Endpoint untuk {$opd->singkatan} berhasil disimpan.");
    }

    public function syncSingle(Opd $opd, OpdSyncService $syncService)
    {
        $result = $syncService->syncOpd($opd);

        return back()->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    public function syncAll(OpdSyncService $syncService)
    {
        $reports = $syncService->syncAllOpds();
        $berhasil = collect($reports)->where('success', true)->count();
        $total = count($reports);

        return back()->with(
            'success',
            "Sinkronisasi massal selesai: {$berhasil} dari {$total} OPD berhasil diproses."
        );
    }

    public function usersIndex(Request $request)
    {
        $query = User::with('opd')->latest();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('opd_id')) {
            $query->where('opd_id', $request->opd_id);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('nip', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();
        $opds = Opd::orderBy('nama_opd')->get();

        return view('modules.master.users', compact('users', 'opds'));
    }
}