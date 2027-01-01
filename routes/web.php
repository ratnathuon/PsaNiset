<?php

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SellerProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace');
Route::get('/marketplace/{slug}', [MarketplaceController::class, 'show'])->name('marketplace.show');
Route::view('/cart', 'cart.index')->name('cart');
Route::view('/how-it-works', 'how-it-works.index')->name('how-it-works');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    Route::get('/my/profile', [SellerProfileController::class, 'edit'])->name('my.profile.edit');
    Route::patch('/my/profile', [SellerProfileController::class, 'update'])->name('my.profile.update');
    Route::view('/checkout', 'checkout.index')->name('checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/my/orders', [OrderController::class, 'index'])->name('my.orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/accept', [OrderController::class, 'accept'])->name('orders.accept');
    Route::patch('/orders/{order}/confirm-handover', [OrderController::class, 'confirmHandover'])->name('orders.confirm-handover');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/payments/bakong', [PaymentController::class, 'start'])->name('payments.bakong.start');
    Route::get('/orders/{order}/payments/bakong/status', [PaymentController::class, 'status'])->name('payments.bakong.status');

    Route::get('/my/listings', [ListingController::class, 'index'])->name('my.listings.index');
    Route::get('/my/listings/create', [ListingController::class, 'create'])->name('my.listings.create');
    Route::post('/my/listings', [ListingController::class, 'store'])->name('my.listings.store');
    Route::get('/my/listings/{listing}/edit', [ListingController::class, 'edit'])->name('my.listings.edit');
    Route::put('/my/listings/{listing}', [ListingController::class, 'update'])->name('my.listings.update');
    Route::patch('/my/listings/{listing}/sold', [ListingController::class, 'markSold'])->name('my.listings.sold');
    Route::delete('/my/listings/{listing}', [ListingController::class, 'destroy'])->name('my.listings.destroy');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
