<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', [App\Http\Controllers\FrontController::class, 'index'])->name('front.index');
Route::get('/products', [App\Http\Controllers\FrontController::class, 'products'])->name('products.index');
Route::get('/products/category/{category}', [App\Http\Controllers\FrontController::class, 'byCategory'])->name('products.byCategory');
Route::get('/products/brand/{brand}', [App\Http\Controllers\FrontController::class, 'byBrand'])->name('products.byBrand');

// Admin Routes
Route::prefix('admin')->group(function () {
    // Authentication Routes
    Route::get('/login', [App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [App\Http\Controllers\Admin\AuthController::class, 'login']);
    Route::get('/logout', [App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('admin.logout');
    Route::get('/forgot-password', [App\Http\Controllers\Admin\AuthController::class, 'showForgotPasswordForm'])->name('admin.password.request');
    Route::post('/forgot-password', [App\Http\Controllers\Admin\AuthController::class, 'sendResetLinkEmail'])->name('admin.password.email');
    
    // Protected Admin Routes (assuming you want these to be authenticated)aut
    // Route::middleware(['auth:admin'])->group(function () {
    //     Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
    //     // Resource Routes
    //     Route::resource('brands', App\Http\Controllers\Admin\BrandController::class);
    //     Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    //     Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    //     Route::resource('sales', App\Http\Controllers\Admin\SaleController::class);
    // });
    Route::get('/admin/products/{product}/inventory', function(Product $product) {
        return response()->json(['inventory' => $product->inventory]);
    })->name('products.inventory');

    Route::name('admin.')->middleware(['auth:admin'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
            ->name('dashboard'); // This will be 'admin.dashboard'
        
        // Resource Routes
        Route::resource('brands', App\Http\Controllers\Admin\BrandController::class);
        // Will generate routes like:
        // admin.brands.index
        // admin.brands.create
        // admin.brands.store
        // etc.

        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
        Route::post('bulk-products', [App\Http\Controllers\Admin\ProductController::class, 'bulkUpdate'])->name('products.bulk-upload');
        Route::get('bulk-logs', [App\Http\Controllers\Admin\ProductController::class, 'bulkLogs'])->name('bulk-logs');
        Route::get('bulk-logs/{id}/details', [App\Http\Controllers\Admin\ProductController::class, 'getLogDetails'])->name('bulk-logs.details');
        Route::get('/sales/{sale}/invoice', [App\Http\Controllers\Admin\SaleController::class, 'invoice'])->name('sales.invoice');
        Route::resource('sales', App\Http\Controllers\Admin\SaleController::class);
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

    });
});