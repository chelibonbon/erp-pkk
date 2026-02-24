<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\InventoryMovementController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\PermissionController;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Categories
    Route::resource('categories', CategoryController::class);
    
    // Products
    Route::resource('products', ProductController::class);
    
    // Customers
    Route::resource('customers', CustomerController::class);
    
    // Suppliers
    Route::resource('suppliers', SupplierController::class);
    
    // Purchases
    Route::resource('purchases', PurchaseController::class);
    Route::post('/purchases/{purchase}/receive', [PurchaseController::class, 'receive'])->name('purchases.receive');
    
    // Sales
    Route::resource('sales', SaleController::class);
    Route::post('/sales/{sale}/mark-paid', [SaleController::class, 'markAsPaid'])->name('sales.mark-paid');
    Route::post('/sales/{sale}/add-payment', [SaleController::class, 'addPayment'])->name('sales.add-payment');
    
    // User Management
    Route::resource('users', UserManagementController::class);
    Route::post('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
    
    // Inventory Movements
    Route::prefix('inventory-movements')->name('inventory-movements.')->group(function () {
        Route::get('/', [InventoryMovementController::class, 'index'])->name('index');
        Route::get('/low-stock', [InventoryMovementController::class, 'lowStockAlert'])->name('low-stock');
        Route::get('/stock-report', [InventoryMovementController::class, 'stockReport'])->name('stock-report');
        Route::post('/export-stock', [InventoryMovementController::class, 'exportStockReport'])->name('export-stock');
    });
    
    // Financial Reports
    Route::prefix('financial-reports')->name('financial-reports.')->group(function () {
        Route::get('/', [FinancialReportController::class, 'index'])->name('index');
        Route::get('/profit-loss', [FinancialReportController::class, 'profitLoss'])->name('profit-loss');
        Route::get('/unpaid-sales', [FinancialReportController::class, 'unpaidSales'])->name('unpaid-sales');
        Route::post('/export-excel', [FinancialReportController::class, 'exportExcel'])->name('export-excel');
        Route::post('/export-pdf', [FinancialReportController::class, 'exportPdf'])->name('export-pdf');
    });
    
    // Payroll
    Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::get('/', [PayrollController::class, 'index'])->name('index');
        Route::post('/process/{employeeId}', [PayrollController::class, 'processPayroll'])->name('process');
        Route::post('/process-all', [PayrollController::class, 'processAllPayroll'])->name('process-all');
    });
    
        
    // Activity Logs
    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('/', [ActivityLogController::class, 'index'])->name('index');
        Route::get('/{activityLog}', [ActivityLogController::class, 'show'])->name('show');
    });
    
    // Permission Management
    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::post('/update', [PermissionController::class, 'update'])->name('update');
    });
});
