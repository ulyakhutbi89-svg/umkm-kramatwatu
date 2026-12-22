<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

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
require __DIR__.'/auth.php';
