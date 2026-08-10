<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\DealerTransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleTransactionController;
use App\Http\Controllers\StockItemController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

 
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});
 
Route::middleware('auth')->group(function () {
    
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('dealers', DealerController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('stock', StockItemController::class);

    Route::resource('dealer-transactions', DealerTransactionController::class)
        ->only(['index', 'create', 'store', 'show']);
    Route::post('dealer-transactions/{dealerTransaction}/pay', [DealerTransactionController::class, 'pay'])
        ->name('dealer-transactions.pay');
    Route::post('dealer-transactions/{dealerTransaction}/return', [DealerTransactionController::class, 'returnItems'])
        ->name('dealer-transactions.return');
    Route::get('dealerDataAjax/{dealerTransaction}', [DealerTransactionController::class, 'dealerDataAjax'])
        ->name('dealerDataAjax');
    Route::get('dealer-transactions-collect/{dealerTransaction}', [DealerTransactionController::class, 'collectPayment'])->name('dealer-transactions.collect');


    Route::resource('sales', SaleTransactionController::class)
        ->only(['index', 'create', 'store', 'show']);
    Route::post('sales/{sale}/pay', [SaleTransactionController::class, 'pay'])
        ->name('sales.pay');
    Route::get('saleDataAjax/{sale}', [SaleTransactionController::class, 'saleDataAjax'])
        ->name('saleDataAjax');
    Route::post('print-sale', [SaleTransactionController::class, 'printSale'])
        ->name('print-sale');
    Route::post('stock-filter', [StockItemController::class, 'filter'])
        ->name('stock.filter');
   Route::get('salescollect/{sale}', [SaleTransactionController::class, 'collectPayment'])
        ->name('sales.collect');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
Route::get('/dashboard', function () {
    return "Dashboard";
})->middleware('auth');