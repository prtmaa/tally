<?php

use App\Http\Controllers\BahanController;
use App\Http\Controllers\Bahan2Controller;
use App\Http\Controllers\ByprodukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RitController;
use App\Http\Controllers\TanggalBahanController;
use App\Http\Controllers\TanggalByprodukController;
use App\Http\Controllers\TanggalController;
use App\Http\Controllers\TimbanganBahanController;
use App\Http\Controllers\TimbanganByprodukController;
use App\Http\Controllers\TimbanganController;
use App\Http\Controllers\TujuanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\NamaDoController;
use App\Http\Controllers\IndBahanController;
use App\Http\Controllers\IndHasilController;
use App\Http\Controllers\IndItemMarinasiController;
use App\Http\Controllers\IndSupplierController;
use App\Http\Controllers\IndTanggalPartingController;
use App\Http\Controllers\IndPartingController;
use App\Http\Controllers\IndTimbanganPartingController;
use App\Http\Controllers\IndMarinasiHasilController;
use App\Models\IndItemMarinasi;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('auth')->group(function () {
    Route::get('/rekap/frozen', [DashboardController::class, 'dataFrozen'])->name('rekap.frozen');
    Route::get('/rekap/fresh', [DashboardController::class, 'dataFresh'])->name('rekap.fresh');
    Route::get('/rekap/bahan', [DashboardController::class, 'dataBahan'])
        ->name('rekap.bahan');
    Route::get('/rekap-susut', [DashboardController::class, 'rekapSusut'])
        ->name('rekap.susut');
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    Route::get(
        '/rekap-yield',
        [DashboardController::class, 'rekapYield']
    )->name('rekap.yield');

    Route::post(
        '/simpan-yield',
        [DashboardController::class, 'simpanYield']
    )->name('yield.simpan');

    Route::get('/dashboard/export', [DashboardController::class, 'export'])
        ->name('dashboard.export');

    Route::get('/produk/data', [ProdukController::class, 'data'])->name('produk.data');
    Route::resource('/produk', ProdukController::class);

    Route::get('/user/data', [UserController::class, 'data'])->name('user.data');
    Route::resource('/user', UserController::class);

    Route::get('/tally/data', [TanggalController::class, 'data'])->name('tally.data');
    Route::resource('/tally', TanggalController::class);

    Route::get('/tujuan/tanggal/{id}', [TujuanController::class, 'index'])->name('tujuan.index');
    Route::get('/tujuan-data/{id}', [TujuanController::class, 'data'])->name('tujuan.data');
    Route::put('/tujuan/{tujuan}/close', [TujuanController::class, 'toggleClose']);
    Route::resource('/tujuan', TujuanController::class)->except(['index']);

    // halaman timbangan per DO
    Route::get('/timbangan/{tujuan}', [TimbanganController::class, 'index'])->name('timbangan.index');

    // load data produk + timbangan
    Route::get('/timbangan/load/{tujuan}', [TimbanganController::class, 'load'])->name('timbangan.load');

    // tambah produk ke DO
    Route::post('/tujuan-produk', [TimbanganController::class, 'storeProduk'])->name('tujuan-produk.store');
    Route::put('/tujuan-produk/{id}', [TimbanganController::class, 'updateProduk']);
    Route::delete('/tujuan-produk/{id}', [TimbanganController::class, 'destroyProduk']);

    // CRUD timbangan
    Route::post('/timbangan', [TimbanganController::class, 'store'])->name('timbangan.store');
    Route::put('/timbangan/{id}', [TimbanganController::class, 'update'])->name('timbangan.update');
    Route::delete('/timbangan/{id}', [TimbanganController::class, 'destroy'])->name('timbangan.destroy');

    Route::get('/timbangan/rekap/{tujuan}', [TimbanganController::class, 'rekap']);
    Route::get('/timbangan/export/{tujuan}', [TimbanganController::class, 'export'])
        ->name('timbangan.export');
    Route::get('/print-struk/{id}', [TimbanganController::class, 'printStruk']);
    Route::get('/print-timbangan/{id}', [TimbanganController::class, 'printTimbangan']);
    Route::post('/timbangan/update-warna/{id}', [TimbanganController::class, 'updateWarna']);
    Route::get('/timbangan/rak-list/{id}', function ($id) {
        $data = \App\Models\TujuanProduk::with('timbangans')->findOrFail($id);

        $rak = $data->timbangans
            ->pluck('rak')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return response()->json([
            'rak' => $rak
        ]);
    });

    Route::get('/bahan/data', [BahanController::class, 'data'])->name('bahan.data');
    Route::resource('/bahan', BahanController::class);

    Route::get('/bahan2/data', [Bahan2Controller::class, 'data'])->name('bahan2.data');
    Route::resource('/bahan2', Bahan2Controller::class)->except(['index']);

    Route::get('/tanggalbahan/data', [TanggalBahanController::class, 'data'])->name('tanggalbahan.data');
    Route::resource('/tanggalbahan', TanggalBahanController::class);

    Route::get('/timbangan-bahan/load/{id}', [TimbanganBahanController::class, 'load'])
        ->name('timbanganbahan.load');

    Route::post('/timbangan-bahan', [TimbanganBahanController::class, 'store'])
        ->name('timbanganbahan.store');

    Route::put('/timbangan-bahan/{id}', [TimbanganBahanController::class, 'update']);

    Route::delete('/timbangan-bahan/{id}', [TimbanganBahanController::class, 'destroy'])
        ->name('timbanganbahan.destroy');

    Route::get('/timbanganbahan/{id}', [TimbanganBahanController::class, 'index'])
        ->name('timbanganbahan.index');

    Route::get('/timbanganbahan/rekap/{id}', [TimbanganBahanController::class, 'rekap']);

    Route::get('/timbangan-bahan/export/{id}', [TimbanganBahanController::class, 'export'])
        ->name('timbanganbahan.export');

    Route::get('/byproduk/data', [ByprodukController::class, 'data'])->name('byproduk.data');
    Route::resource('/byproduk', ByprodukController::class);

    Route::get('/tanggalbahan/data', [TanggalBahanController::class, 'data'])->name('tanggalbahan.data');
    Route::resource('/tanggalbahan', TanggalBahanController::class);

    Route::get('/tanggalbyproduk/data', [TanggalByprodukController::class, 'data'])->name('tanggalbyproduk.data');
    Route::resource('/tanggalbyproduk', TanggalByprodukController::class);

    Route::get('/rit/tanggal/{id}', [RitController::class, 'index'])->name('rit.index');
    Route::get('/rit-data/{id}', [RitController::class, 'data'])->name('rit.data');
    Route::resource('/rit', RitController::class)->except(['index']);

    Route::get('/timbanganbyproduk/{rit}', [TimbanganByprodukController::class, 'index'])->name('timbanganbyproduk.index');

    Route::get('/timbanganbyproduk/load/{rit}', [TimbanganByprodukController::class, 'load']);

    Route::post('/rit-byproduk', [TimbanganByprodukController::class, 'storeProduk'])->name('rit-byproduk.store');;
    Route::put('/rit-byproduk/{id}', [TimbanganByprodukController::class, 'updateProduk']);
    Route::delete('/rit-byproduk/{id}', [TimbanganByprodukController::class, 'destroyProduk']);

    Route::post('/timbanganbyproduk', [TimbanganByprodukController::class, 'store']);
    Route::put('/timbanganbyproduk/{id}', [TimbanganByprodukController::class, 'update']);
    Route::delete('/timbanganbyproduk/{id}', [TimbanganByprodukController::class, 'destroy']);

    Route::get('/timbanganbyproduk/rekap/{rit}', [TimbanganByprodukController::class, 'rekap']);
    Route::get('/timbanganbyproduk/export/{id}', [TimbanganByprodukController::class, 'export'])
        ->name('timbanganbyproduk.export');

    Route::get(
        '/rit/export-rekap-harian/{tanggal}',
        [RitController::class, 'exportRekapHarian']
    )->name('rit.exportRekapHarian');

    Route::get('/rekap-harian/{tanggal}', [TimbanganByprodukController::class, 'rekapHarian']);

    Route::get('/pengiriman', [PengirimanController::class, 'index'])->name('pengiriman.index');

    Route::get('/do/data', [NamaDoController::class, 'data'])->name('do.data');
    Route::resource('/do', NamaDoController::class);

    //indofarm

    Route::get('/indbahan/data', [IndBahanController::class, 'data'])->name('indbahan.data');
    Route::resource('/indbahan', IndBahanController::class);

    Route::get('/indhasil/data', [IndHasilController::class, 'data'])->name('indhasil.data');
    Route::resource('/indhasil', IndHasilController::class);

    Route::get('/inditemmarinasi/data', [IndItemMarinasiController::class, 'data'])->name('inditemmarinasi.data');
    Route::resource('/inditemmarinasi', IndItemMarinasiController::class);


    Route::get('/tanggalparting/data', [IndTanggalPartingController::class, 'data'])->name('tanggalparting.data');
    Route::resource('/tanggalparting', IndTanggalPartingController::class);

    Route::get('/parting/tanggal/{id}', [IndPartingController::class, 'index'])->name('parting.index');
    Route::get('/parting-data/{id}', [IndPartingController::class, 'data'])->name('parting.data');
    Route::resource('/parting', IndPartingController::class)->except(['index']);

    Route::get('/timbanganparting/{id}', [IndTimbanganPartingController::class, 'index'])->name('timbanganparting.index');
    Route::get('/parting/rekap/{id}', [IndTimbanganPartingController::class, 'rekap']);
    Route::get('/timbangan-parting/export/{parting}', [IndTimbanganPartingController::class, 'export'])
    ->name('indparting.export');

    Route::put('/parting/{id}/klorin', [IndTimbanganPartingController::class, 'updateKlorin']);

    // Bahan
    Route::get('/parting-bahan/load/{parting}', [IndTimbanganPartingController::class, 'loadBahan']);
    Route::post('/parting-bahan', [IndTimbanganPartingController::class, 'storeBahan'])->name('parting-bahan.store');
    Route::put('/parting-bahan/{id}', [IndTimbanganPartingController::class, 'updateBahan']);
    Route::delete('/parting-bahan/{id}', [IndTimbanganPartingController::class, 'destroyBahan']);

    Route::post('/timbangan-parting-bahan', [IndTimbanganPartingController::class, 'storeTimbanganBahan']);
    Route::put('/timbangan-parting-bahan/{id}', [IndTimbanganPartingController::class, 'updateTimbanganBahan']);
    Route::delete('/timbangan-parting-bahan/{id}', [IndTimbanganPartingController::class, 'destroyTimbanganBahan']);

    // Hasil
    Route::get('/parting-hasil/load/{parting}', [IndTimbanganPartingController::class, 'loadHasil']);
    Route::post('/parting-hasil', [IndTimbanganPartingController::class, 'storeHasil'])->name('parting-hasil.store');
    Route::put('/parting-hasil/{id}', [IndTimbanganPartingController::class, 'updateHasil']);
    Route::delete('/parting-hasil/{id}', [IndTimbanganPartingController::class, 'destroyHasil']);

    Route::post('/timbangan-parting-hasil', [IndTimbanganPartingController::class, 'storeTimbanganHasil']);
    Route::put('/timbangan-parting-hasil/{id}', [IndTimbanganPartingController::class, 'updateTimbanganHasil']);
    Route::delete('/timbangan-parting-hasil/{id}', [IndTimbanganPartingController::class, 'destroyTimbanganHasil']);
    Route::post('/timbangan-parting-hasil/update-warna/{id}', [IndTimbanganPartingController::class, 'updateWarna']);

    Route::get('/marinasi/{id}', [IndMarinasiHasilController::class, 'index'])->name('marinasi.index');

    Route::get('/marinasi/export/{parting}', [IndMarinasiHasilController::class, 'export'])
    ->name('indmarinasi.export');

    // Tahap 3: Bahan Marinasi — isi bumbu & air pada data Parting Hasil yang sudah ada
    Route::get('/marinasi-bahan/load/{parting}', [IndMarinasiHasilController::class, 'loadBahanMarinasi']);
    Route::put('/marinasi-bahan/timbangan/{id}', [IndMarinasiHasilController::class, 'updateBumbuAir']);

    // Tahap 4: Hasil Marinasi — item + timbangan baru
    Route::get('/marinasi-hasil/load/{parting}', [IndMarinasiHasilController::class, 'loadHasilMarinasi']);
    Route::post('/marinasi-hasil', [IndMarinasiHasilController::class, 'storeHasilMarinasi']);
    Route::put('/marinasi-hasil/{id}', [IndMarinasiHasilController::class, 'updateHasilMarinasi']);
    Route::delete('/marinasi-hasil/{id}', [IndMarinasiHasilController::class, 'destroyHasilMarinasi']);

    Route::post('/timbangan-marinasi-hasil', [IndMarinasiHasilController::class, 'storeTimbanganHasilMarinasi']);
    Route::put('/timbangan-marinasi-hasil/{id}', [IndMarinasiHasilController::class, 'updateTimbanganHasilMarinasi']);
    Route::delete('/timbangan-marinasi-hasil/{id}', [IndMarinasiHasilController::class, 'destroyTimbanganHasilMarinasi']);
    Route::get('/marinasi/rekap/{id}', [IndMarinasiHasilController::class, 'rekap']);
});

require __DIR__ . '/auth.php';
