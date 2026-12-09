<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\JarController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalesInvoiceController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/invitations/{token}', [InvitationController::class, 'showAccept'])->name('invitations.accept');
    Route::post('/invitations/{token}', [InvitationController::class, 'accept'])->name('invitations.accept.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', GlobalSearchController::class)->name('search');

    Route::middleware('permission:users.manage')->group(function () {
        Route::post('/invitations', [InvitationController::class, 'store'])->name('invitations.store');
    });

    Route::middleware('permission:settings.manage')->prefix('onboarding')->name('onboarding.')->group(function () {
        Route::get('/', [OnboardingController::class, 'index'])->name('index');
        Route::post('/business', [OnboardingController::class, 'saveBusinessInfo'])->name('business');
        Route::post('/financial', [OnboardingController::class, 'saveFinancialSettings'])->name('financial');
        Route::post('/warehouses', [OnboardingController::class, 'addWarehouse'])->name('warehouses');
        Route::post('/payment-accounts', [OnboardingController::class, 'addPaymentAccount'])->name('payment-accounts');
    });

    Route::middleware('permission:inventory.manage')->group(function () {
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    });

    Route::middleware('permission:suppliers.manage')->group(function () {
        Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
        Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    });

    Route::middleware('permission:purchases.create')->group(function () {
        Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::post('/purchases/{purchase}/post', [PurchaseController::class, 'post'])->name('purchases.post');
    });

    Route::middleware('permission:customers.manage')->group(function () {
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    });

    Route::middleware('permission:sales.view')->group(function () {
        Route::get('/sales', [SalesInvoiceController::class, 'index'])->name('sales.index');
    });

    Route::middleware('permission:production.manage')->group(function () {
        Route::get('/production', [ProductionController::class, 'index'])->name('production.index');
    });

    Route::middleware('permission:payments.manage')->group(function () {
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    });

    Route::middleware('permission:inventory.manage')->group(function () {
        Route::get('/jars', [JarController::class, 'index'])->name('jars.index');
    });

    Route::middleware('permission:expenses.view')->group(function () {
        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    });
    Route::middleware('permission:expenses.manage')->group(function () {
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    });

    Route::middleware('permission:reports.pnl')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    Route::middleware('permission:users.manage')->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    });
});
