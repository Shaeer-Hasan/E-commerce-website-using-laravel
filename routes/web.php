<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC ROUTES (Everyone can access)
|--------------------------------------------------------------------------
*/
Route::middleware(['preventAdmin'])->group(function () {

    Route::get('/', [WebsiteController::class, 'index'])->name('home');
    Route::get('/shop', [WebsiteController::class, 'shop'])->name('shop');
    Route::get('/product/{slug}', [WebsiteController::class, 'productDetail'])->name('product.detail');
    Route::get('/category/{slug}', [WebsiteController::class, 'shop'])->name('category.show');
    Route::get('/search-products', [ProductController::class, 'search'])->name('products.search');
});

// Guest Routes (Login pages)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::get('/admin/login', [AuthenticatedSessionController::class, 'adminLogin'])->name('admin.login');
});

/*
|--------------------------------------------------------------------------
| 2. CUSTOMER/USER ROUTES (Protected - Admin Blocked Here)
|--------------------------------------------------------------------------
| preventAdmin middleware admin will be stopped from coming here
*/
Route::middleware(['auth', 'preventAdmin'])->group(function () {

    // Profile Management
    Route::controller(ProfileController::class)->prefix('profile')->name('profile.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::patch('/', 'update')->name('update');
        Route::delete('/', 'destroy')->name('destroy');
    });

    // Cart & Checkout Logic
    Route::controller(CartController::class)->group(function () {
        Route::get('/cart', 'index')->name('cart.index');
        Route::post('/cart/add', 'add')->name('cart.add');
        Route::post('/cart/update', 'update')->name('cart.update');
        Route::post('/cart/remove', 'remove')->name('cart.remove');
        Route::get('/checkout', 'checkout')->name('checkout');
        Route::post('/stripe/payment', 'stripePayment')->name('stripe.payment');
    });

    // Order Placement & Payment Success
    Route::controller(OrderController::class)->group(function () {
        Route::post('/place-order', 'placeOrder')->name('order.place');
        Route::get('/paypal/success', 'paypalSuccess')->name('paypal.success');
        Route::get('/paypal/cancel', 'paypalCancel')->name('paypal.cancel');
        Route::get('/stripe/success', 'stripeSuccess')->name('stripe.success');
        Route::get('/cod/success', [OrderController::class, 'codSuccess'])->name('cod.success');
    });
    // Reviews
    Route::post('/reviews/store', [ReviewController::class, 'store'])->name('reviews.store');
});

/*
|--------------------------------------------------------------------------
| 3. ADMIN ROUTES (Protected - Customers Blocked Here)
|--------------------------------------------------------------------------
| isAdmin middleware Only admins can come here
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Admin Order Management
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::post('/{id}/update-status', [OrderController::class, 'updateStatus'])->name('updateStatus');
    });

    // Admin Product Management
    Route::controller(AdminController::class)->prefix('products')->name('products.')->group(function () {
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}/update', 'update')->name('update');
        Route::delete('/{id}/delete', 'destroy')->name('delete');
    });

    // Admin Category Management
    Route::controller(CategoryController::class)->prefix('categories')->name('categories.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
    });
});

require __DIR__ . '/auth.php';
