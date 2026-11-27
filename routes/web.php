<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public site (navbar + footer) ───────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/recursos', [SiteController::class, 'features'])->name('features');
Route::get('/precos', [SiteController::class, 'pricing'])->name('pricing');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only, blank layout) ─────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (operation — sidebar + topbar, auth-gated mock) ─────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/pdv', [AppController::class, 'pdv'])->name('app.pdv');
    Route::get('/app/vendas', [AppController::class, 'sales'])->name('app.sales');
    Route::get('/app/produtos', [AppController::class, 'products'])->name('app.products');
    Route::get('/app/fornecedores', [AppController::class, 'suppliers'])->name('app.suppliers');
    Route::get('/app/caixa', [AppController::class, 'cash'])->name('app.cash');
    Route::get('/app/relatorios', [AppController::class, 'reports'])->name('app.reports');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
