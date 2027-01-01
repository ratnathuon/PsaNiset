<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ListingController as AdminListingController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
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

Route::middleware(['auth', 'not_suspended'])->group(function () {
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
    Route::post('/marketplace/{slug}/report', [ReportController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('marketplace.report');

    Route::get('/my/listings', [ListingController::class, 'index'])->name('my.listings.index');
    Route::get('/my/listings/create', [ListingController::class, 'create'])->name('my.listings.create');
    Route::post('/my/listings', [ListingController::class, 'store'])->name('my.listings.store');
    Route::get('/my/listings/{listing}/edit', [ListingController::class, 'edit'])->name('my.listings.edit');
    Route::put('/my/listings/{listing}', [ListingController::class, 'update'])->name('my.listings.update');
    Route::patch('/my/listings/{listing}/sold', [ListingController::class, 'markSold'])->name('my.listings.sold');
    Route::delete('/my/listings/{listing}', [ListingController::class, 'destroy'])->name('my.listings.destroy');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::patch('/users/{user}/suspend', [AdminUserController::class, 'suspend'])->name('users.suspend');
        Route::patch('/users/{user}/reactivate', [AdminUserController::class, 'reactivate'])->name('users.reactivate');

        Route::get('/listings', [AdminListingController::class, 'index'])->name('listings.index');
        Route::get('/listings/{listing}', [AdminListingController::class, 'show'])->name('listings.show');
        Route::get('/listings/{listing}/edit', [AdminListingController::class, 'edit'])->name('listings.edit');
        Route::put('/listings/{listing}', [AdminListingController::class, 'update'])->name('listings.update');
        Route::patch('/listings/{listing}/remove', [AdminListingController::class, 'remove'])->name('listings.remove');
        Route::patch('/listings/{listing}/restore', [AdminListingController::class, 'restore'])->name('listings.restore');

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::patch('/reports/{report}/dismiss', [AdminReportController::class, 'dismiss'])->name('reports.dismiss');
        Route::patch('/reports/{report}/remove-listing', [AdminReportController::class, 'removeListing'])->name('reports.remove-listing');
    });
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
