<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('index');
})->name("welcome");

Route::get('/shop', function () {
    return view('shop');
})->name("shop");

// Auth Routes (Login, Register, Logout)
Auth::routes();

// Redirect from /home to root (Landing Page)
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    
    // Cart Routes
    Route::get('/cart', [CartController::class, 'cart'])->name('chart');
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart-items/{id}/quantity', [CartController::class, 'updateQty'])->name('updateQty');
    Route::delete('/cart-items/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    
    // Checkout/Order Routes
    Route::post('/checkout', [OrderController::class, 'submitCheckout'])->name('checkout.submit');
    Route::get('/order/success', [OrderController::class, 'orderSuccess'])->name('order.success');

    // Admin Specific Routes
    Route::middleware('is_admin')->group(function () {
        Route::get('/admin/home', [HomeController::class, 'adminHome'])->name('admin.home');
        
        // Katalog Management
        Route::get('/katalog-list', [KatalogController::class, 'index'])->name('admin.katalog');
        Route::get('/add-katalog', [KatalogController::class, 'addKatalog'])->name('admin.katalog.add');
        Route::post('/save-katalog', [KatalogController::class, 'saveKatalog'])->name('admin.katalog.save');
        Route::get('/edit-katalog/{id}', [KatalogController::class, 'editKatalog'])->name('admin.katalog.edit');
        Route::post('/update-katalog', [KatalogController::class, 'updateKatalog'])->name('admin.katalog.update');
        Route::get('/delete-katalog/{id}', [KatalogController::class, 'deleteKatalog'])->name('admin.katalog.delete');
        
        // Order Management
        Route::get('/delete-order/{id}', [KatalogController::class, 'deleteorder'])->name('admin.order.delete');
        Route::post('/order/{orderId}/done', [OrderController::class, 'markOrderDone'])->name('admin.order.done');
    });
});
