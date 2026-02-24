<?php

use App\Http\Controllers\Auth\SsoAuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [SsoAuthController::class, 'showLogin'])->name('login');
Route::get('/auth/redirect', [SsoAuthController::class, 'redirect'])->name('sso.redirect');
Route::get('/auth/callback', [SsoAuthController::class, 'callback'])->name('sso.callback');
Route::get('/auth/logged-out', [SsoAuthController::class, 'loggedOut'])->name('sso.logged-out');


Route::middleware('sso.auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'user' => session('sso_user'),
        ]);
    })->name('dashboard');

    Route::post('/logout', [SsoAuthController::class, 'logout'])->name('logout');

    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', fn() => redirect()->route('inventory.products.index'))->name('dashboard');
        Route::resource('products', ProductController::class)->only(['index', 'create', 'store']);
        Route::get('sales/create/{product}', [SaleController::class, 'create'])->name('sales.create');
        Route::post('sales', [SaleController::class, 'store'])->name('sales.store');
        Route::get('journal-entries', [ReportController::class, 'journalEntries'])->name('journal-entries');
        Route::get('reports', [ReportController::class, 'index'])->name('reports');
    });
});