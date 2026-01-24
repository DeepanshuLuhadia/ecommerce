<?php

use App\Livewire\ProductListing;
use App\Livewire\ProductDetail;
use Illuminate\Support\Facades\Route;

Route::get('/', ProductListing::class)->name('home');
Route::get('/product/{slug}', ProductDetail::class)->name('product.detail');

// Placeholder for other routes
Route::get('/cart', \App\Livewire\CartPage::class)->name('cart');

Route::get('/login', \App\Livewire\LoginPage::class)->name('login')->middleware('guest');
Route::get('/checkout', \App\Livewire\CheckoutPage::class)->name('checkout');

Route::middleware(['auth'])->group(function () {
    Route::get('/wishlist', \App\Livewire\WishlistPage::class)->name('wishlist');
    Route::get('/orders', \App\Livewire\OrderHistory::class)->name('order.history');
    Route::get('/orders/{orderNumber}', \App\Livewire\OrderDetail::class)->name('order.detail');
});

Route::post('/logout', function() {
    auth()->logout();
    return redirect()->route('home');
})->name('logout');

Route::get('/set-mode/{mode}', function ($mode) {
    if (in_array($mode, ['basic', 'luke'])) {
        session(['mode' => $mode]);
    }
    return response()->json(['status' => 'success']);
});
