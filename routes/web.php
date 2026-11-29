<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AiAdvisorController;
use App\Http\Controllers\PdfExportController;
use App\Http\Controllers\CsvExportController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\RecurringTransactionController;
use App\Http\Controllers\DataResetController;

Route::redirect('/', '/login');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [TransactionController::class, 'dashboard'])
        ->name('dashboard');

    // Transactions
    Route::post('/transactions', [TransactionController::class, 'store'])
        ->name('transactions.store');

    Route::put('/transactions/{id}', [TransactionController::class, 'update'])
        ->name('transactions.update');

    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])
        ->name('transactions.destroy');

    // AI Advisor
    Route::post('/ai-advisor', [AiAdvisorController::class, 'analyze'])
        ->name('ai.advisor')
        ->middleware('throttle:30,1');

    // Export
    Route::get('/export-pdf', [PdfExportController::class, 'export'])
        ->name('export.pdf');

    Route::get('/export-csv', [CsvExportController::class, 'export'])
        ->name('export.csv');

    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])
        ->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');

    // Accounts
    Route::get('/accounts', [AccountController::class, 'index'])
        ->name('accounts.index');
    Route::post('/accounts', [AccountController::class, 'store'])
        ->name('accounts.store');
    Route::put('/accounts/{id}', [AccountController::class, 'update'])
        ->name('accounts.update');
    Route::delete('/accounts/{id}', [AccountController::class, 'destroy'])
        ->name('accounts.destroy');

    // Budgets
    Route::post('/budgets', [BudgetController::class, 'store'])
        ->name('budgets.store');
    Route::get('/budgets', [BudgetController::class, 'index'])
        ->name('budgets.index');
    Route::put('/budgets/{id}', [BudgetController::class, 'update'])
        ->name('budgets.update');
    Route::delete('/budgets/{id}', [BudgetController::class, 'destroy'])
        ->name('budgets.destroy');

    // Recurring Transactions
    Route::get('/recurring-transactions', [RecurringTransactionController::class, 'index'])
        ->name('recurring.index');
    Route::post('/recurring-transactions', [RecurringTransactionController::class, 'store'])
        ->name('recurring.store');
    Route::put('/recurring-transactions/{id}', [RecurringTransactionController::class, 'update'])
        ->name('recurring.update');
    Route::delete('/recurring-transactions/{id}', [RecurringTransactionController::class, 'destroy'])
        ->name('recurring.destroy');

    // Data Reset
    Route::post('/reset-data', [DataResetController::class, 'reset'])
        ->name('data.reset');
});

require __DIR__.'/auth.php';
