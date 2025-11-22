<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CategoryController;

use App\Http\Controllers\Admin\ProductController;
use App\Models\Products;
use Faker\Guesser\Name;

Route::get('/', function () {
    return view('frontend.index');
});
Route::get('/shop', [ProductController::class, 'frontend_shop'])->name('frontend_shop');

Route::get('/', [ProductController::class, 'frontend_index'])->name('frontend_index');

Route::get('/product_detail/{id}', [ProductController::class, 'product_detail'])->name('product_detail');

Route::post('/add_cart/{id}', [ProductController::class, 'add_cart'])->name('add_cart');

Route::get('/cart', [ProductController::class, 'show_cart'])->name('cart');

Route::delete('/cart/{id}', [ProductController::class, 'remove_cart'])->name('remove_cart');
Route::get('/show_cart/', [ProductController::class, 'show_cart'])->name('show_cart');




Route::get('/dashboard', [HomeController::class, 'Premium'])->middleware(['auth','verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Admin Category pages
    Route::get('/read_category', [CategoryController::class, 'read_category'])->name('read_category');
    Route::get('/add_category', [CategoryController::class, 'add_category'])->name('add_category');
    Route::post('/create_category', [CategoryController::class, 'create_category'])->name('create_category');
    Route::get('/edit_category/{id}', [CategoryController::class, 'edit_category'])->name('edit_category');
    Route::post('/update_category/{id}', [CategoryController::class, 'update_category'])->name('update_category');
    Route::get('/detele_category/{id}', [CategoryController::class, 'delete_category'])->name('delete_category');
    // Admin Product pages
    Route::get('/read_product', [ProductController::class, 'read_product'])->name('read_product');
    Route::get('/add_product', [ProductController::class, 'add_product'])->name('add_product');
    Route::post('/createproduct', [ProductController::class, 'create_product'])->name('create_product');
    Route::get('/edit_product/{id}', [ProductController::class, 'edit_product'])->name('edit_product');
    Route::post('/update_product/{id}', [ProductController::class, 'update_product'])->name('update_product');
    Route::get('/detele_product/{id}', [ProductController::class, 'delete_product'])->name('delete_product');
    
        


    
});


require __DIR__.'/auth.php';
