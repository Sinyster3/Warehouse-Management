<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\LogController;

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| Dashboard & Logs
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/logs', [LogController::class, 'index'])
        ->name('logs');

    Route::resource('products', ProductController::class)
        ->only([
            'index',
            'store',
            'update',
            'destroy'
        ]);
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/stock-in', [StockTransactionController::class, 'stockIn'])
        ->name('stock.in');

    Route::post('/stock-in', [StockTransactionController::class, 'storeIn'])
        ->name('stock.in.store');

    Route::get('/stock-out', [StockTransactionController::class, 'stockOut'])
        ->name('stock.out');

    Route::post('/stock-out', [StockTransactionController::class, 'storeOut'])
        ->name('stock.out.store');
});

/*
|--------------------------------------------------------------------------
| Management
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:management'])->group(function () {

    Route::get('/activity-log', [LogController::class, 'index'])
        ->name('logs.index');

});

require __DIR__.'/auth.php';