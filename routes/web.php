<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Auth\AuthController;

// ─── PUBLIC ROUTES ───────────────────────────────────────────────
Route::get('/',        [CurrencyController::class, 'index'])->name('currency.index');
Route::get('/rates',   [CurrencyController::class, 'rates'])->name('currency.rates');
Route::post('/convert',[CurrencyController::class, 'convert'])->name('currency.convert');

// ─── AUTH ────────────────────────────────────────────────────────
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register'])->name('register.post');
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

// ─── PROTECTED (harus login) ─────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/buy/{currency}',      [TransactionController::class, 'showBuy'])->name('buy.show');
    Route::post('/buy',                [TransactionController::class, 'storeBuy'])->name('buy.store');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'result'])->name('transaction.result');
    Route::get('/dashboard',           [TransactionController::class, 'history'])->name('dashboard');
});

// ─── MIDTRANS WEBHOOK (CSRF dikecualikan di bootstrap/app.php) ───
Route::post('/midtrans/callback', [TransactionController::class, 'callback'])
    ->name('midtrans.callback');