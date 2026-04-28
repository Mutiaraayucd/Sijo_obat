<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TabelObatController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PenjualanDetailController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PembelianDetailController;
use App\Http\Controllers\ApotekerController;
use App\Http\Controllers\KeranjangController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

// halaman login
Route::get('/login', [AuthController::class, 'login'])->name('login');

// root arahkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// proses login
Route::post('/login', [AuthController::class, 'loginAction'])->name('login.action');

// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//register
// register pelanggan
Route::get('/register-pelanggan', [PelangganController::class, 'register'])
    ->name('register.pelanggan');
Route::post('/register-pelanggan', [PelangganController::class, 'registerStore'])
    ->name('register.pelanggan.store');


/*
|--------------------------------------------------------------------------
| ROUTE SETELAH LOGIN
|--------------------------------------------------------------------------
*/

// middleware admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('supplier', SupplierController::class);
    Route::resource('apoteker', ApotekerController::class);
    Route::resource('pelanggan', PelangganController::class);
     Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

});


Route::middleware(['auth','admin_apoteker'])->group(function () {

    // ======================
    // DASHBOARD ADMIN
    // ======================
   

    // ======================
    // DASHBOARD APOTEKER
    // ======================
    Route::get('/dashboard-apoteker', [DashboardController::class, 'dashboardApoteker'])
        ->name('dashboard.apoteker');

    // ======================
    // DASHBOARD APOTEKER
    // ======================

    

    // ======================
    // HALAMAN OBAT (PELANGGAN)
    // ======================
    Route::get('/obat-pelanggan', [TabelObatController::class, 'indexPelanggan'])
        ->name('pelanggan.obat.index');
            // detail_obat
   


    // ======================
    // MASTER DATA
    // ======================
    Route::resource('obat', TabelObatController::class);
    


    // ======================
    // OBAT KHUSUS
    // ======================
    Route::get('/obat-hampir-kadaluarsa', [TabelObatController::class, 'hampirKadaluarsa'])
        ->name('obat.hampir_kadaluarsa');

    Route::get('/obat-kadaluarsa', [TabelObatController::class, 'kadaluarsa'])
        ->name('obat.kadaluarsa');

    Route::put('/obat/{id}/status', [TabelObatController::class, 'ubahStatus'])
        ->name('obat.status');


    // ======================
    // TRANSAKSI PENJUALAN
    // ======================
    Route::resource('penjualan', PenjualanController::class);

    Route::get('/penjualan-detail', [PenjualanDetailController::class, 'index'])
        ->name('penjualan-detail.index');

    Route::get('/laporan/penjualan', 
    [PenjualanController::class, 'laporanPenjualan']
)->name('laporan.penjualan');

    // ======================
    // TRANSAKSI PEMBELIAN
    // ======================
    Route::resource('pembelian', PembelianController::class);
    Route::resource('pembelian-detail', PembelianDetailController::class);

    // ajax obat by supplier
    Route::get('/get-obat-by-supplier/{kd_supplier}', 
        [PembelianController::class, 'getObatBySupplier']
    );


    // ======================
    // SUPPORTING
    // ======================
    Route::get('/get-supplier', [SupplierController::class, 'getSupplier'])
        ->name('get.supplier');


    // ======================
    // LAPORAN
    // ======================
    Route::get('/laporan-penjualan', [PenjualanController::class, 'laporanPenjualan'])
        ->name('laporan.penjualan');

});



Route::get('/dashboard-pelanggan', [DashboardController::class, 'dashboardPelanggan'])
        ->name('dashboard.pelanggan');

    //dirole apoteker
        Route::get('/obat-terjual', [DashboardController::class, 'obatTerjual'])
    ->name('obat.terjual')
    ->middleware('auth');

    //keranjang pelanggan

    // Chckout pelanggan
    // authenticated pelanggan
    Route::middleware(['auth'])->group(function () {
        Route::post(
            '/keranjang/tambah/{kd_obat}',
            [KeranjangController::class, 'tambah']
        )
            ->name('keranjang.tambah');

        Route::get(
            '/keranjang',
            [KeranjangController::class, 'index']
        )
            ->name('keranjang.index');


        Route::post('/keranjang/update', [KeranjangController::class, 'updateQty'])
            ->name('keranjang.update');

        Route::post('/keranjang/checkout', [KeranjangController::class, 'checkout'])
            ->name('keranjang.checkout');

        Route::get('/dashboard-pelanggan', [DashboardController::class, 'dashboardPelanggan'])
            ->name('dashboard.pelanggan');

        Route::post(
            '/keranjang/update-qty',
            [KeranjangController::class, 'updateQtyAjax']
        )
            ->name('keranjang.updateQtyAjax');

                // detail_obat
    Route::get('/obat_pelanngan/{id}', [PelangganController::class, 'detail_obat'])
        ->name('pelanggan.obat.detail');
    });