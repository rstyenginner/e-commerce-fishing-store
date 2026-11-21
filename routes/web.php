<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Storefront\AddressController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\OrderController;
use App\Http\Controllers\Storefront\PaymentController;
use App\Http\Controllers\Storefront\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware('resolve-cart')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('produk', [ProductController::class, 'index'])->name('products.index');
    Route::get('produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

    Route::get('keranjang', [CartController::class, 'show'])->name('cart.show');
    Route::post('keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::patch('keranjang/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('keranjang/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::middleware('auth')->group(function () {
        Route::get('checkout', [CheckoutController::class, 'show'])->name('checkout.show');
        Route::post('checkout/ongkos-kirim', [CheckoutController::class, 'shippingOptions'])->name('checkout.shipping-options');
        Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('pembayaran/{order}', [PaymentController::class, 'show'])->name('payment.show');
});

Route::post('midtrans/callback', [PaymentController::class, 'callback'])->name('midtrans.callback');

Route::middleware('auth')->resource('alamat', AddressController::class)
    ->names('addresses')
    ->parameters(['alamat' => 'address'])
    ->except('show');
Route::middleware('auth')->patch('alamat/{address}/utama', [AddressController::class, 'setDefault'])->name('addresses.setDefault');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
