<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AiAdvisorController;
use App\Http\Controllers\PdfExportController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [TransactionController::class, 'dashboard'])
        ->name('dashboard');

    Route::post('/transactions', [TransactionController::class, 'store'])
        ->name('transactions.store');

    Route::put('/transactions/{id}', [TransactionController::class, 'update'])
        ->name('transactions.update');

    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])
        ->name('transactions.destroy');

    Route::post('/ai-advisor', [AiAdvisorController::class, 'analyze'])
        ->name('ai.advisor');

    Route::get('/export-pdf', [PdfExportController::class, 'export'])
        ->name('export.pdf');
});

require __DIR__.'/auth.php';