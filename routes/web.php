<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SellerOrderController;
use App\Http\Controllers\AdminUmkmController;
use App\Http\Controllers\SellerProductController;
use App\Http\Controllers\UmkmProfileController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\SellerPaymentVerificationController;
use App\Http\Controllers\BuyerOrderHistoryController;
use App\Http\Controllers\PlatformReportController;
use App\Http\Controllers\PublicDirectoryController;
use App\Http\Controllers\ProductReviewController;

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

Route::get('/', function () {

    $products = DB::table('products')
        ->where('status_tersedia', true)
        ->get();

    return view('katalog', compact('products'));

})->name('katalog');

Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        return view('dashboard', ['roleName' => 'Admin Kecamatan Kramatwatu']);
    } elseif ($role === 'penjual') {
        return view('dashboard', ['roleName' => 'Pemilik UMKM (Jajanan Ndes)']);
    }
    
    return view('dashboard', ['roleName' => 'Pembeli Kuliner Lokal']);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/produk/{id}', function ($id) {

    $product = DB::table('products')
        ->where('id', $id)
        ->first();

    if (!$product) {
        abort(404);
    }

    return view('detail-produk', compact('product'));

})->whereNumber('id')->name('produk.detail');

Route::middleware('auth')->group(function () {

    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('keranjang');

    Route::post('/keranjang/tambah', [CartController::class, 'store'])
        ->name('keranjang.tambah');

    Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])
        ->name('keranjang.hapus');

});

Route::middleware('auth')->group(function () {

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/pesanan/{id}/sukses', [CheckoutController::class, 'sukses'])
        ->name('pesanan.sukses');

});

Route::middleware('auth')->group(function () {

    Route::get('/pembayaran/{id}',
        [PaymentController::class, 'create'])
        ->name('pembayaran.form');

    Route::post('/pembayaran/{id}',
        [PaymentController::class, 'store'])
        ->name('pembayaran.store');

});

Route::middleware('auth')->group(function () {

    Route::get('/penjual/pesanan',
        [SellerOrderController::class, 'index'])
        ->name('penjual.pesanan');

    Route::patch('/penjual/pesanan/{id}',
        [SellerOrderController::class, 'update'])
        ->name('penjual.pesanan.update');

});

Route::middleware('auth')->group(function () {

    Route::get(
        '/admin/umkm',
        [AdminUmkmController::class, 'index']
    )->name('admin.umkm');

    Route::patch(
        '/admin/umkm/{id}/verifikasi',
        [AdminUmkmController::class, 'verifikasi']
    )->name('admin.umkm.verifikasi');

});

Route::middleware('auth')->group(function () {

    Route::get(
        '/penjual/produk',
        [SellerProductController::class, 'index']
    )->name('penjual.produk');

    Route::post(
        '/penjual/produk',
        [SellerProductController::class, 'store']
    )->name('penjual.produk.store');

    Route::put(
        '/penjual/produk/{id}',
        [SellerProductController::class, 'update']
    )->name('penjual.produk.update');

    Route::delete(
        '/penjual/produk/{id}',
        [SellerProductController::class, 'destroy']
    )->name('penjual.produk.destroy');

});

Route::middleware('auth')->group(function () {
    Route::get('/penjual/profil-usaha', [UmkmProfileController::class,'edit'])->name('fitur.profil');
    Route::post('/penjual/profil-usaha', [UmkmProfileController::class,'save'])->name('fitur.profil.simpan');
    Route::delete('/penjual/profil-usaha', [UmkmProfileController::class,'destroy'])->name('fitur.profil.hapus');

    Route::get('/admin/master', [MasterDataController::class,'index'])->name('fitur.master');
    Route::post('/admin/master/kategori', [MasterDataController::class,'categorySave'])->name('fitur.kategori.buat');
    Route::put('/admin/master/kategori/{id}', [MasterDataController::class,'categorySave'])->name('fitur.kategori.ubah');
    Route::delete('/admin/master/kategori/{id}', [MasterDataController::class,'categoryDelete'])->name('fitur.kategori.hapus');
    Route::post('/admin/master/desa', [MasterDataController::class,'villageSave'])->name('fitur.desa.buat');
    Route::put('/admin/master/desa/{id}', [MasterDataController::class,'villageSave'])->name('fitur.desa.ubah');
    Route::delete('/admin/master/desa/{id}', [MasterDataController::class,'villageDelete'])->name('fitur.desa.hapus');

    Route::get('/penjual/verifikasi-pembayaran', [SellerPaymentVerificationController::class,'index'])->name('fitur.pembayaran');
    Route::get('/penjual/verifikasi-pembayaran/{id}/bukti', [SellerPaymentVerificationController::class,'proof'])->name('fitur.pembayaran.bukti');
    Route::patch('/penjual/verifikasi-pembayaran/{id}', [SellerPaymentVerificationController::class,'verify'])->name('fitur.pembayaran.verifikasi');

    Route::get('/pembeli/riwayat', [BuyerOrderHistoryController::class,'index'])->name('fitur.riwayat');
    Route::get('/pembeli/riwayat/{id}', [BuyerOrderHistoryController::class,'show'])->name('fitur.riwayat.detail');

    Route::get('/laporan-platform', [PlatformReportController::class,'index'])->name('fitur.laporan');
});

// HALAMAN DIREKTORI UMKM
Route::get('/direktori', [
    PublicDirectoryController::class,
    'index'
])->name('fitur.direktori');

// HALAMAN DETAIL UMKM
Route::get('/direktori/umkm/{id}', [
    PublicDirectoryController::class,
    'show'
])->name('fitur.umkm.detail');

// =======================================
// FITUR NILAI TAMBAH: RATING DAN ULASAN
// =======================================

// MENAMPILKAN ULASAN PRODUK
Route::get(
    '/produk/{product}/ulasan',
    [ProductReviewController::class, 'index']
)->name('nilai-tambah.ulasan');


// MENYIMPAN DAN MENGHAPUS ULASAN
Route::middleware('auth')->group(function () {

    // MENYIMPAN RATING DAN KOMENTAR
    Route::post(
        '/produk/{product}/ulasan',
        [ProductReviewController::class, 'store']
    )->name('nilai-tambah.ulasan.simpan');

    // MENGHAPUS ULASAN
    Route::delete(
        '/produk/{product}/ulasan',
        [ProductReviewController::class, 'destroy']
    )->name('nilai-tambah.ulasan.hapus');

});
require __DIR__.'/auth.php';
