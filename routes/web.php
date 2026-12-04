<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\FruitController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;

Route::get('/', fn () => redirect()->route('home'));

Auth::routes(['register' => false]);

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('categories', CategoryController::class)->only(['index']);
    Route::resource('suppliers', SupplierController::class)->only(['index']);
    Route::resource('fruits', FruitController::class)->only(['index']);
    Route::resource('sales', SaleController::class)
        ->only(['index', 'create', 'store', 'destroy']);

    Route::resource('sales', SaleController::class)
    ->only(['index', 'create', 'store', 'destroy']);


    Route::middleware('can:admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['index', 'show']);
        Route::resource('suppliers', SupplierController::class)->except(['index', 'show']);
        Route::resource('fruits', FruitController::class)->except(['index', 'show']);
        
        Route::resource('purchases', PurchaseController::class)
            ->only(['index', 'create', 'store', 'destroy']);
    });
});