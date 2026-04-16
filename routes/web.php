<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\RapportController;

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| PRODUITS
|--------------------------------------------------------------------------
*/
Route::resource('products', ProductController::class);


/*
|--------------------------------------------------------------------------
| VENTES & CAISSE (POS)
|--------------------------------------------------------------------------
*/
Route::prefix('sales')->name('sales.')->group(function () {

    // --- CAISSE ---
    Route::get('/caisse', [SaleController::class, 'caisse'])->name('caisse');
    Route::post('/add', [SaleController::class, 'add'])->name('add');
    Route::post('/remove', [SaleController::class, 'remove'])->name('remove');
    Route::post('/pay', [SaleController::class, 'pay'])->name('pay');

    // --- FACTURE ---
    Route::get('/invoice/{id}', [SaleController::class, 'invoice'])->name('invoice');

    // --- HISTORIQUE ---
    Route::get('/', [SaleController::class, 'index'])->name('index');

    // --- CRUD OPTIONNEL ---
    Route::get('/create', [SaleController::class, 'create'])->name('create');
    Route::resource('/crud', SaleController::class)->except(['show']);
});


/*
|--------------------------------------------------------------------------
| STOCK
|--------------------------------------------------------------------------
*/
Route::prefix('stock')->name('stock.')->group(function () {
    Route::controller(StockController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/alerts', 'alerts')->name('alerts');
    });
});

// Accès direct (tests)
Route::resource('stock', StockController::class);
Route::get('stock-alerts', [StockController::class, 'alerts'])
    ->name('stock.alerts');


/*
|--------------------------------------------------------------------------
| FOURNISSEURS & RAPPORTS (FR)
|--------------------------------------------------------------------------
*/
Route::resource('fournisseurs', FournisseurController::class);

Route::prefix('rapports')->group(function () {
    Route::get('/', [RapportController::class, 'index']);
    Route::get('/ventes', [RapportController::class, 'ventes']);
    Route::get('/credits', [RapportController::class, 'credits']);
});


/*
|--------------------------------------------------------------------------
| AUTRES MODULES
|--------------------------------------------------------------------------
*/
Route::resources([
    'credits'   => CreditController::class,
    'suppliers' => SupplierController::class,
    'reports'   => ReportController::class,
]);


