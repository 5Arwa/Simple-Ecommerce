<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Frontend\ProductController as FrontProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\OrderController;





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







Route::get('/', [FrontProductController::class, 'index'])->name('shop');
Route::get('/shop/{slug}', [FrontProductController::class, 'show'])->name('shop.show');


Route::middleware(['auth','admin'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);

});
Route::middleware('auth')->group(function () {
    Route::post('/cart/add/{product}', [CartController::class,'add'])->name('cart.add');
    Route::get('/cart', [CartController::class,'index'])->name('cart.index');
    Route::delete('/cart/item/{id}', [CartController::class,'remove'])->name('cart.remove');
});

Route::middleware('auth')->group(function () {
    Route::post('/checkout', [OrderController::class,'store'])->name('checkout');
    Route::get('/my-orders', [OrderController::class,'index'])->name('orders.index');
});



require __DIR__.'/auth.php';

