<?php

use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceiptScanController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Read-only routes accessible even before email verification
    Route::get('/wallets', [WalletController::class, 'index'])->name('wallets.index');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/budgets', [BudgetController::class, 'index'])->name('budgets.index');

    // Write routes require verified email
    Route::middleware('verified')->group(function () {
        Route::get('/wallets/create', [WalletController::class, 'create'])->name('wallets.create');
        Route::post('/wallets', [WalletController::class, 'store'])->name('wallets.store');
        Route::get('/wallets/{wallet}/edit', [WalletController::class, 'edit'])->name('wallets.edit');
        Route::put('/wallets/{wallet}', [WalletController::class, 'update'])->name('wallets.update');
        Route::delete('/wallets/{wallet}', [WalletController::class, 'destroy'])->name('wallets.destroy');
        Route::post('/wallets/{wallet}/archive', [WalletController::class, 'archive'])->name('wallets.archive');
        Route::post('/wallets/{wallet}/adjust', [WalletController::class, 'adjust'])->name('wallets.adjust');

        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::post('/categories/{category}/archive', [CategoryController::class, 'archive'])->name('categories.archive');

        Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
        Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
        Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
        Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

        Route::post('/budgets', [BudgetController::class, 'store'])->name('budgets.store');
        Route::post('/budgets/copy-previous', [BudgetController::class, 'copyPrevious'])->name('budgets.copy-previous');

        Route::post('/receipts/scan', ReceiptScanController::class)->name('receipts.scan');
    });
});

require __DIR__.'/auth.php';
