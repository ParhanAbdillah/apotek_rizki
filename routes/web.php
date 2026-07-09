<?php

use App\Http\Controllers\Admin\MedicineController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\Admin\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    //Categories moved to gudang


});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Manajemen Staf
    Route::resource('staf', \App\Http\Controllers\Admin\StafController::class)->except(['create', 'show', 'edit']);
    Route::patch('/staf/{staf}/toggle-status', [\App\Http\Controllers\Admin\StafController::class, 'toggleStatus'])->name('staf.toggle-status');

    // Pengaturan Sistem
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

    // Laporan Keuangan
    Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak-penjualan', [\App\Http\Controllers\Admin\LaporanController::class, 'cetakPenjualan'])->name('laporan.cetak-penjualan');
    Route::get('/laporan/cetak-pembelian', [\App\Http\Controllers\Admin\LaporanController::class, 'cetakPembelian'])->name('laporan.cetak-pembelian');

    // Medicines moved to gudang

    // Kartu Stok (Admin)
    Route::get('/kartu-stok', [\App\Http\Controllers\KartuStokController::class, 'index'])->name('kartu-stok.index');
    Route::get('/kartu-stok/{id}', [\App\Http\Controllers\KartuStokController::class, 'show'])->name('kartu-stok.show');
});

Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    // Kasir
    Route::get('/pos', [\App\Http\Controllers\Kasir\KasirController::class, 'index'])->name('pos.index');
    Route::get('/pos/search', [\App\Http\Controllers\Kasir\KasirController::class, 'searchObat'])->name('pos.search');
    Route::post('/pos/checkout', [\App\Http\Controllers\Kasir\KasirController::class, 'checkout'])->name('pos.checkout');
    Route::get('/pos/struk/{id}', [\App\Http\Controllers\Kasir\KasirController::class, 'printStruk'])->name('pos.struk');

    // Retur
    Route::get('/retur-penjualan/search-invoice', [\App\Http\Controllers\Kasir\ReturPenjualanController::class, 'searchPenjualan'])->name('retur-penjualan.search');
    Route::resource('retur-penjualan', \App\Http\Controllers\Kasir\ReturPenjualanController::class);
});

Route::middleware(['auth', 'role:gudang'])->prefix('gudang')->name('gudang.')->group(function () {
    Route::resource('supplier', \App\Http\Controllers\Gudang\SupplierController::class);
    Route::resource('stok-masuk', \App\Http\Controllers\Gudang\StokMasukController::class);
    Route::get('retur-pembelian/cetak/{id}', [\App\Http\Controllers\Gudang\ReturPembelianController::class, 'cetak'])->name('retur-pembelian.cetak');
    Route::resource('retur-pembelian', \App\Http\Controllers\Gudang\ReturPembelianController::class);
    Route::resource('stock-opname', \App\Http\Controllers\Gudang\StockOpnameController::class);
});

// Categories & Medicines (Gudang only)
Route::middleware(['auth', 'role:gudang'])->group(function () {
    Route::get('/categories', [CategoriesController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoriesController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoriesController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoriesController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoriesController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

    Route::get('/medicines', [MedicineController::class, 'index'])->name('medicines.index');
    Route::get('/medicines/create', [MedicineController::class, 'create'])->name('medicines.create');
    Route::post('/medicines', [MedicineController::class, 'store'])->name('medicines.store');
    Route::get('/medicines/{medicine}', [MedicineController::class, 'show'])->name('medicines.show');
    Route::get('/medicines/{medicine}/edit', [MedicineController::class, 'edit'])->name('medicines.edit');
    Route::put('/medicines/{medicine}', [MedicineController::class, 'update'])->name('medicines.update');
    Route::delete('/medicines/{medicine}', [MedicineController::class, 'destroy'])->name('medicines.destroy');
});

// Kartu Stok (Admin & Gudang)
Route::middleware(['auth', 'role:admin|gudang'])->group(function () {
    Route::get('/kartu-stok', [\App\Http\Controllers\KartuStokController::class, 'index'])->name('kartu-stok.index');
    Route::get('/kartu-stok/{id}', [\App\Http\Controllers\KartuStokController::class, 'show'])->name('kartu-stok.show');
});


 
require __DIR__ . '/auth.php';
