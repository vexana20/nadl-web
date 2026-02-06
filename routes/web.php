<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminBrandController;
use App\Http\Controllers\Admin\AdminInventoryController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminProfileController;

use App\Http\Controllers\StoreController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Auth\GoogleController;

//===================
// GOOGLE OAUTH ROUTES
//===================
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

//===================
// STORE ROUTES
//===================
Route::get('/', [StoreController::class, 'home'])->name('store.home');
Route::get('/p/{slug}', [StoreController::class, 'show'])->name('store.product.show');

//===================
// CART ROUTES
//===================
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

//===================
// CHECKOUT ROUTES
//===================
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

//===================
// PAYMENT ROUTES
//===================
Route::get('/payment/{code}', [PaymentController::class, 'show'])->name('payment.show');
Route::post('/payment/{code}/process', [PaymentController::class, 'process'])->name('payment.process');
Route::post('/payment/{code}/confirm', [PaymentController::class, 'confirm'])->name('payment.confirm');
Route::get('/payment/{code}/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/{code}/finish', [PaymentController::class, 'finish'])->name('payment.finish');

// Midtrans Webhook (exclude CSRF)
Route::post('/midtrans/webhook', [PaymentController::class, 'webhook'])->name('midtrans.webhook');


//===================
// ADMIN ROUTES
//===================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Products Management
        Route::resource('products', AdminProductController::class);
        
        // Categories Management
        Route::resource('categories', AdminCategoryController::class);
        
        // Brands Management
        Route::resource('brands', AdminBrandController::class);
        
        // Inventory Management
        Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
        Route::patch('/inventory/{product}', [AdminInventoryController::class, 'update'])->name('inventory.update');
        Route::post('/inventory/bulk-update', [AdminInventoryController::class, 'bulkUpdate'])->name('inventory.bulk-update');
        
        // Order Management
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
        
        // Notifications
        Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/recent', [AdminNotificationController::class, 'getRecent'])->name('notifications.recent');
        Route::post('/notifications/{notification}/read', [AdminNotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [AdminNotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
        Route::delete('/notifications/{notification}', [AdminNotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::post('/notifications/clear-all', [AdminNotificationController::class, 'clearAll'])->name('notifications.clear-all');
        
        // Settings
        Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings/hero-slides', [AdminSettingsController::class, 'updateHeroSlides'])->name('settings.hero-slides');
        Route::post('/settings/hero-slides/add', [AdminSettingsController::class, 'addHeroSlide'])->name('settings.hero-slides.add');
        Route::delete('/settings/hero-slides', [AdminSettingsController::class, 'deleteHeroSlide'])->name('settings.hero-slides.delete');
        Route::post('/settings/store', [AdminSettingsController::class, 'updateStore'])->name('settings.store');
        
        // Admin Profile
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
        
        // Responsive Preview
        Route::get('/preview', function() {
            return view('admin.preview.index');
        })->name('preview.index');
    });


//===================
// AUTH & LOGOUT
//===================
Route::get('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');



Route::middleware(['auth', 'admin'])->get('/admin-test', function () {
    return 'ADMIN OK';
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
