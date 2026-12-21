<?php

use App\Http\Controllers\Auth\DualAuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KepalaOpd\PersetujuanTteController;
use App\Http\Controllers\Kelola\PesertaController;
use App\Http\Controllers\Kelola\HasilController;
use App\Http\Controllers\MasterOpdController;
use App\Http\Controllers\Master\ReferensiController;
use App\Http\Controllers\Kelola\MateriController as KelolaMateriController;
use App\Http\Controllers\Kompetensi\MateriController;
use App\Http\Controllers\Kelola\PresensiController;
use App\Http\Controllers\Kelola\SoalController;
use App\Http\Controllers\Kompetensi\EvaluasiController;
use App\Http\Controllers\Kompetensi\TesController;
use App\Http\Controllers\Kompetensi\PresensiMandiriController;
use App\Http\Controllers\Kompetensi\KatalogController;
use App\Http\Controllers\Kompetensi\RuangBelajarController;
use App\Http\Controllers\Kompetensi\SertifikatController;
use App\Http\Controllers\Pustaka\KrenovaController;
use App\Http\Controllers\Pustaka\PustakaController;
use App\Http\Controllers\VerifikasiSertifikatController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function (Request $request) {
    if ($request->user()) {
        return redirect()->route('dashboard');
    }

    $categories = Schema::hasTable('training_categories')
        ? DB::table('training_categories')->orderBy('nama_kategori')->get()
        : collect();

    $trainings = collect();
    if (Schema::hasTable('trainings')) {
        $query = DB::table('trainings as t')
            ->leftJoin('training_categories as tc', 'tc.id', '=', 't.category_id')
            ->where('t.status', '!=', 'Draft')
            ->select('t.*', 'tc.nama_kategori as kategori');

        if ($request->filled('q')) {
            $keyword = '%' . trim($request->input('q')) . '%';
            $query->where(function ($sub) use ($keyword) {
                $sub->where('t.judul', 'like', $keyword)
                    ->orWhere('t.deskripsi', 'like', $keyword);
            });
        }

        if ($request->filled('category_id')) {
            $query->where('t.category_id', $request->input('category_id'));
        }

        $trainings = $query->orderByDesc('t.id')->limit(12)->get();
    }

    $stats = [
        'pelatihan' => Schema::hasTable('trainings') ? DB::table('trainings')->where('status', '!=', 'Draft')->count() : 0,
        'pustaka' => Schema::hasTable('pustakas') ? DB::table('pustakas')->count() : 0,
        'krenova' => Schema::hasTable('ide_krenova') ? DB::table('ide_krenova')->count() : 0,
    ];

    // Pustaka yang terbuka untuk umum & ide KRENOVA yang lolos kurasi (tanpa data pribadi pengusul)
    $pustakaPublik = Schema::hasTable('pustakas')
        ? DB::table('pustakas')->where('terbuka_umum', true)->latest('id')->limit(4)->get(['id', 'judul', 'kategori_pustaka', 'tahun_terbit'])
        : collect();

    $ideKrenova = Schema::hasTable('ide_krenova')
        ? DB::table('ide_krenova as i')->leftJoin('opds as o', 'o.id', '=', 'i.opd_id')
            ->where('i.status_kurasi', 'Masuk KRENOVA')->latest('i.id')->limit(4)
            ->get(['i.judul_ide', 'o.singkatan as opd'])
        : collect();

    return view('beranda', compact('categories', 'trainings', 'stats', 'pustakaPublik', 'ideKrenova'));
})->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/login', [DualAuthController::class, 'showLogin'])->name('login');
    Route::post('/login/pegawai', [DualAuthController::class, 'loginPegawai'])->name('login.pegawai');
    Route::post('/login/dev', [DualAuthController::class, 'devLogin'])->name('login.dev');
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [DualAuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('kompetensi')->name('kompetensi.')->group(function () {
        Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');

        // Pengelolaan pelatihan: Superadmin & Admin OPD (kepemilikan OPD dicek di controller)
        Route::middleware('role:superadmin,admin_opd')->group(function () {
            Route::get('/katalog/tambah', [KatalogController::class, 'create'])->name('katalog.create');
            Route::post('/katalog', [KatalogController::class, 'store'])->name('katalog.store');
            Route::get('/katalog/{id}/edit', [KatalogController::class, 'edit'])->whereNumber('id')->name('katalog.edit');
            Route::put('/katalog/{id}', [KatalogController::class, 'update'])->whereNumber('id')->name('katalog.update');
        });

        Route::get('/katalog/{id}', [KatalogController::class, 'show'])->whereNumber('id')->name('katalog.show');
        Route::post('/katalog/{id}/daftar', [KatalogController::class, 'enroll'])
            ->whereNumber('id')->middleware('throttle:10,1')->name('katalog.enroll');
        Route::post('/katalog/{id}/presensi', [PresensiMandiriController::class, 'store'])
            ->whereNumber('id')->middleware('throttle:20,1')->name('katalog.presensi');
        Route::get('/ruang-belajar', [RuangBelajarController::class, 'index'])->name('ruang-belajar.index');
        Route::get('/ruang-belajar/{id}/materi/{modulId}', [MateriController::class, 'show'])
            ->whereNumber(['id', 'modulId'])->name('materi.show');
        Route::get('/ruang-belajar/{id}/materi/{modulId}/berkas', [MateriController::class, 'berkas'])
            ->whereNumber(['id', 'modulId'])->name('materi.berkas');
        Route::post('/ruang-belajar/{id}/materi/{modulId}/selesai', [MateriController::class, 'selesai'])
            ->whereNumber(['id', 'modulId'])->middleware('throttle:30,1')->name('materi.selesai');
        Route::get('/ruang-belajar/{id}/tes/{tipe}', [TesController::class, 'mulai'])
            ->whereNumber('id')->whereIn('tipe', ['pretest', 'posttest'])->name('tes.mulai');
        Route::post('/ruang-belajar/{id}/tes/{tipe}', [TesController::class, 'kirim'])
            ->whereNumber('id')->whereIn('tipe', ['pretest', 'posttest'])->middleware('throttle:10,1')->name('tes.kirim');
        Route::post('/ruang-belajar/{id}/evaluasi', [EvaluasiController::class, 'store'])
            ->whereNumber('id')->middleware('throttle:10,1')->name('evaluasi.store');
        Route::get('/sertifikat', [SertifikatController::class, 'index'])->name('sertifikat.index');
        Route::get('/sertifikat/{id}/unduh', [SertifikatController::class, 'unduh'])->whereNumber('id')->name('sertifikat.unduh');
    });

    // Kelola peserta & presensi (Superadmin; Admin OPD hanya pelatihan OPD-nya, dicek di controller)
    Route::prefix('kelola/pelatihan/{id}')->name('kelola.')
        ->middleware('role:superadmin,admin_opd')
        ->whereNumber(['id', 'sesiId', 'soalId', 'modulId'])
        ->group(function () {
            Route::get('/peserta', [PesertaController::class, 'index'])->name('peserta.index');
            Route::post('/peserta/verifikasi', [PesertaController::class, 'verifikasi'])->name('peserta.verifikasi');
            Route::get('/peserta/export', [PesertaController::class, 'export'])->name('peserta.export');

            Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index');
            Route::get('/presensi/export', [PresensiController::class, 'export'])->name('presensi.export');
            Route::post('/presensi/sesi', [PresensiController::class, 'storeSesi'])->name('presensi.sesi.store');
            Route::get('/presensi/sesi/{sesiId}', [PresensiController::class, 'rekap'])->name('presensi.rekap');
            Route::put('/presensi/sesi/{sesiId}', [PresensiController::class, 'updateSesi'])->name('presensi.sesi.update');
            Route::post('/presensi/sesi/{sesiId}/rekap', [PresensiController::class, 'simpanRekap'])->name('presensi.rekap.simpan');
            Route::delete('/presensi/sesi/{sesiId}', [PresensiController::class, 'destroySesi'])->name('presensi.sesi.destroy');

            // Materi pembelajaran
            Route::get('/materi', [KelolaMateriController::class, 'index'])->name('materi.index');
            Route::post('/materi', [KelolaMateriController::class, 'store'])->name('materi.store');
            Route::put('/materi/pengaturan', [KelolaMateriController::class, 'pengaturan'])->name('materi.pengaturan');
            Route::put('/materi/{modulId}', [KelolaMateriController::class, 'update'])->name('materi.update');
            Route::post('/materi/{modulId}/pindah', [KelolaMateriController::class, 'pindah'])->name('materi.pindah');
            Route::delete('/materi/{modulId}', [KelolaMateriController::class, 'destroy'])->name('materi.destroy');

            // Bank soal & pengaturan tes
            Route::get('/soal', [SoalController::class, 'index'])->name('soal.index');
            Route::get('/soal/template', [SoalController::class, 'template'])->name('soal.template');
            Route::post('/soal', [SoalController::class, 'store'])->name('soal.store');
            Route::post('/soal/impor', [SoalController::class, 'impor'])->name('soal.impor');
            Route::post('/soal/salin', [SoalController::class, 'salin'])->name('soal.salin');
            Route::put('/soal/pengaturan', [SoalController::class, 'pengaturan'])->name('soal.pengaturan');
            Route::put('/soal/{soalId}', [SoalController::class, 'update'])->name('soal.update');
            Route::delete('/soal/{soalId}', [SoalController::class, 'destroy'])->name('soal.destroy');

            // Hasil: nilai, kelulusan, evaluasi
            Route::get('/hasil', [HasilController::class, 'index'])->name('hasil.index');
            Route::get('/hasil/export', [HasilController::class, 'export'])->name('hasil.export');
            Route::post('/hasil/sinkron', [HasilController::class, 'sinkron'])->name('hasil.sinkron');
            Route::post('/hasil/ajukan-sertifikat', [HasilController::class, 'ajukanSertifikat'])->name('hasil.ajukan');
        });

    // Master data referensi (Superadmin)
    Route::prefix('superadmin/master')->name('superadmin.master.')->middleware('role:superadmin')->group(function () {
        Route::get('/', fn () => redirect()->route('superadmin.master.list', 'kategori'))->name('index');
        Route::post('/opd/sinkron', [MasterOpdController::class, 'syncAll'])->name('opd.sync-all');
        Route::post('/opd/{opd}/sinkron', [MasterOpdController::class, 'syncSingle'])->whereNumber('opd')->name('opd.sync');

        $entitas = ReferensiController::ENTITAS;
        Route::get('/{entitas}', [ReferensiController::class, 'index'])->whereIn('entitas', $entitas)->name('list');
        Route::post('/{entitas}', [ReferensiController::class, 'store'])->whereIn('entitas', $entitas)->name('store');
        Route::put('/{entitas}/{id}', [ReferensiController::class, 'update'])->whereIn('entitas', $entitas)->whereNumber('id')->name('update');
        Route::delete('/{entitas}/{id}', [ReferensiController::class, 'destroy'])->whereIn('entitas', $entitas)->whereNumber('id')->name('destroy');
    });

    // ACC TTE sertifikat: hanya Kepala OPD, hanya untuk pengajuan OPD-nya (dicek di service)
    Route::prefix('kepala-opd')->name('kepala-opd.')->middleware('role:kepala_opd')->group(function () {
        Route::get('/tte', [PersetujuanTteController::class, 'index'])->name('tte.index');
        Route::post('/tte/setujui', [PersetujuanTteController::class, 'setujui'])->name('tte.setujui');
        Route::post('/tte/{id}/tolak', [PersetujuanTteController::class, 'tolak'])->whereNumber('id')->name('tte.tolak');
    });

    // Pustaka arsip pelatihan & ide KRENOVA
    Route::prefix('pustaka')->name('pustaka.')->group(function () {
        Route::get('/', [PustakaController::class, 'index'])->name('index');

        Route::middleware('role:superadmin,admin_opd')->group(function () {
            Route::get('/tambah', [PustakaController::class, 'create'])->name('create');
            Route::post('/', [PustakaController::class, 'store'])->name('store');
        });

        // KRENOVA (didefinisikan sebelum {id} agar tidak bentrok)
        Route::prefix('krenova')->name('krenova.')->group(function () {
            Route::get('/', [KrenovaController::class, 'index'])->name('index');
            Route::get('/tambah', [KrenovaController::class, 'create'])->name('create');
            Route::get('/export', [KrenovaController::class, 'export'])->name('export');
            Route::post('/', [KrenovaController::class, 'store'])->name('store');
            Route::get('/{id}', [KrenovaController::class, 'show'])->whereNumber('id')->name('show');
            Route::get('/{id}/edit', [KrenovaController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('/{id}', [KrenovaController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('/{id}', [KrenovaController::class, 'destroy'])->whereNumber('id')->name('destroy');
            Route::post('/{id}/kurasi', [KrenovaController::class, 'kurasi'])->whereNumber('id')->name('kurasi');
        });

        Route::get('/{id}', [PustakaController::class, 'show'])->whereNumber('id')->name('show');
        Route::get('/{id}/unduh', [PustakaController::class, 'unduh'])->whereNumber('id')->name('unduh');
        Route::post('/{id}/potensi', [PustakaController::class, 'potensi'])->whereNumber('id')->name('potensi');
        Route::get('/{id}/edit', [PustakaController::class, 'edit'])->whereNumber('id')->name('edit');
        Route::put('/{id}', [PustakaController::class, 'update'])->whereNumber('id')->name('update');
        Route::delete('/{id}', [PustakaController::class, 'destroy'])->whereNumber('id')->name('destroy');
    });
});

// Verifikasi keaslian sertifikat (publik, tujuan QR)
Route::get('/verifikasi/{token}', [VerifikasiSertifikatController::class, 'show'])
    ->where('token', '[A-Za-z0-9]{24}')->middleware('throttle:60,1')->name('sertifikat.verifikasi');
