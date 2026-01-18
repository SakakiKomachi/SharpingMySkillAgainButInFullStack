<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;


Route::middleware(['auth'])->group(function () {

    Route::resource('products', ProductController::class);

    Route::get('/transactions/create', [TransactionController::class, 'create'])
        ->name('transactions.create');

    Route::post('/transactions', [TransactionController::class, 'store'])
        ->name('transactions.store');

    Route::get('/transactions/{id}/print', [TransactionController::class, 'print'])
        ->name('transactions.print');
    Route::get('/dashboard', function () {
    return view('dashboard');
    })->name('dashboard');

    Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('products', ProductController::class);

    Route::post('/transactions', [TransactionController::class, 'store'])
        ->name('transactions.store');

    Route::get('/transactions/{id}/print', [TransactionController::class, 'print'])
        ->name('transactions.print');
});
        
});
require __DIR__.'/auth.php';
