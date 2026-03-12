<?php
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
	use App\Http\Controllers\ReturnsController;
	use App\Http\Controllers\OrderPanelController;
	use App\Http\Controllers\ProductOutController;
	use App\Http\Controllers\ProductController;
	use App\Http\Controllers\ReportsController;
	use App\Http\Controllers\MoneyController;
	use App\Http\Controllers\EmployeeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

Route::get('/', function () {
	return view('auth.login');
});

Auth::routes();

// MFA Verification Routes
Route::get('mfa/verify', 'Auth\MfaController@showVerifyForm')->name('mfa.verify.form');
Route::post('mfa/verify', 'Auth\MfaController@verify')->name('mfa.verify');
Route::post('mfa/resend', 'Auth\MfaController@resend')->name('mfa.resend');

// Custom Register Routes (Manager-only)
Route::get('register', 'Auth\RegisterController@showRegistrationForm')
    ->name('register')
    ->middleware(['auth', 'role:manager']);

	// AJAX check if employee email exists
Route::post('check-employee-email', 'Auth\RegisterController@checkEmployeeEmail')
    ->name('check-employee-email')
    ->middleware(['auth', 'role:manager']);


Route::post('register', 'Auth\RegisterController@register')
    ->middleware(['auth', 'role:manager']);

Route::get('password/forgot', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');

// send the reset link email (rate-limited)
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email')
    ->middleware('throttle:5,1');

// show "reset password" form (link the email contains routes to password.reset with token)
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm']) 
    ->name('password.reset');

// handle actual password reset (rate-limited)
Route::post('password/reset', [ResetPasswordController::class, 'reset'])
    ->name('password.update')
    ->middleware('throttle:5,1');

Route::get('/check-app-url', function() {
    return config('app.url');
})->middleware('auth');

Route::get('/home', 'DashboardController@index')->name('home')->middleware('auth');


Route::get('dashboard', function () {
	return view('layouts.master');
});

Route::group(['middleware' => 'auth'], function () {
	Route::resource('categories', 'CategoryController');
	Route::get('/apiCategories', 'CategoryController@apiCategories')->name('api.categories');
	Route::get('/api/archived-categories', 'CategoryController@apiArchivedCategories');
	Route::post('/categories/unarchive/{id}', 'CategoryController@unarchive');
	Route::get('/exportCategoriesAll', 'CategoryController@exportCategoriesAll')->name('exportPDF.categoriesAll');
	Route::get('/exportCategoriesAllExcel', 'CategoryController@exportExcel')->name('exportExcel.categoriesAll');

	Route::resource('customers', 'CustomerController');

	// routes/web.php

	Route::group(['middleware' => ['role:sales_associate']], function () {
    Route::get('/product_out/panel', [ProductOutController::class, 'panel'])->name('product_out.panel');
});

// Ensure store route is present (your ProductOutController@store)
	Route::post('/product-out', [ProductOutController::class, 'store'])->name('product-out.store');
	Route::get('/customers/{customer}/products', [ReturnsController::class, 'customerProducts'])->name('customers.products');

	Route::get('api/manual-stock-outs', [App\Http\Controllers\ProductOutController::class, 'apiManualStockOuts'])->name('api.manualStockOuts');
	Route::get('api/manual-stock-outs/archived', [App\Http\Controllers\ProductOutController::class, 'apiManualStockOutsArchived'])->name('api.manualStockOuts.archived');



	Route::get('/apiCustomers', 'CustomerController@apiCustomers')->name('api.customers');
	Route::get('/api/archived-customers', 'CustomerController@apiArchivedCustomers');
	Route::post('/customers/unarchive/{id}', 'CustomerController@unarchive');
	Route::post('/importCustomers', 'CustomerController@ImportExcel')->name('import.customers');
	Route::get('/exportCustomersAll', 'CustomerController@exportCustomersAll')->name('exportPDF.customersAll');
	Route::get('/exportCustomersAllExcel', 'CustomerController@exportExcel')->name('exportExcel.customersAll');

	Route::resource('sales', 'SaleController');
	Route::get('/apiSales', 'SaleController@apiSales')->name('api.sales');
	Route::post('/importSales', 'SaleController@ImportExcel')->name('import.sales');
	Route::get('/exportSalesAll', 'SaleController@exportSalesAll')->name('exportPDF.salesAll');
	Route::get('/exportSalesAllExcel', 'SaleController@exportExcel')->name('exportExcel.salesAll');

	Route::resource('suppliers', 'SupplierController');
	Route::get('/apiSuppliers', 'SupplierController@apiSuppliers')->name('api.suppliers');
	Route::post('/importSuppliers', 'SupplierController@ImportExcel')->name('import.suppliers');
	Route::get('/exportSupplierssAll', 'SupplierController@exportSuppliersAll')->name('exportPDF.suppliersAll');
	Route::get('/exportSuppliersAllExcel', 'SupplierController@exportExcel')->name('exportExcel.suppliersAll');
	Route::get('api/archived-suppliers', 'SupplierController@apiArchivedSuppliers');
	Route::post('suppliers/unarchive/{id}', 'SupplierController@unarchive');

	Route::resource('inventory', 'InventoryController');#
	Route::get('/api/inventory-by-supplier', 'InventoryController@apiInventoryBySupplier')->name('api.inventory.by_supplier');
	Route::get('/api/inventory', 'InventoryController@apiInventory')->name('api.inventory');
	Route::get('/api/inventory/archived', 'InventoryController@apiArchivedInventory')->name('api.inventory.archived');
	Route::post('/inventory/unarchive/{id}', 'InventoryController@unarchive')->name('inventory.unarchive');

	Route::resource('products', 'ProductController');
	Route::get('/api/products', 'ProductController@apiProducts')->name('api.products');
	Route::get('/api/archived-products', 'ProductController@apiArchivedProducts')->name('api.archived-products');
	Route::post('/products/unarchive/{id}', 'ProductController@unarchive');
	Route::get('/exportProductsAll', 'ProductController@exportProductInAll')->name('exportPDF.productsAll');


	Route::resource('productsOut', 'ProductOutController');
	// Example: points to ProductOutController@index
	Route::get('product-out/sales', 'MoneyController@index')->name('product_out.sales');


	Route::get('/apiProductsOut', 'ProductOutController@apiProductsOut')->name('api.productsOut');
	Route::get('/exportProductOutAll', 'ProductOutController@exportProductOutAll')->name('exportPDF.productOutAll');
	Route::get('/exportProductOutAllExcel', 'ProductOutController@exportExcel')->name('exportExcel.productOutAll');
	Route::get('/exportProductOut/{id}', 'ProductOutController@exportProductOut')->name('exportPDF.productOut');
	Route::get('api/productsOut', 'ProductOutController@apiProductsOut');
	Route::get('api/archived-products-out', 'ProductOutController@apiArchivedProductsOut');
	Route::post('productsOut/unarchive/{id}', 'ProductOutController@unarchive');

	Route::resource('productsIn', 'ProductInController');
	Route::get('/apiProductsIn', 'ProductInController@apiProductsIn')->name('api.productsIn');
	Route::get('/exportProductInAll', 'ProductInController@exportProductInAll')->name('exportPDF.productInAll');
	Route::get('/exportProductInAllExcel', 'ProductInController@exportExcel')->name('exportExcel.productInAll');
	Route::get('/exportProductIn/{id}', 'ProductInController@exportProductIn')->name('exportPDF.productIn');
	Route::get('api/productsIn', 'ProductInController@apiProductsIn');
	Route::get('api/archived-products-in', 'ProductInController@apiArchivedProductsIn');
	Route::post('productsIn/unarchive/{id}', 'ProductInController@unarchive');
	Route::get('/product-in/{id}/details', 'ProductInController@details')->name('productIn.details');


	Route::get('returns', [ReturnsController::class, 'viewPage'])->name('returns.index');
	Route::post('returns', [ReturnsController::class, 'store'])->name('returns.store');
	Route::get('returns/export-pdf', [ReturnsController::class, 'exportPDF'])->name('exportPDF.returnsAll');

	Route::get('/customers/{customer}/products', [ReturnsController::class, 'customerProducts'])->name('customers.products');

	Route::get('api/returns', [ReturnsController::class, 'index']);
	Route::get('api/returns/archived', [ReturnsController::class, 'archived']);
	Route::get('api/returns/check-eligibility', [ReturnsController::class, 'checkEligibility']);

	//reports
	// Reports main page
Route::get('reports', 'ReportsController@index')->name('reports.index');

// Form submission -> redirects
Route::post('reports/generate', 'ReportsController@generate')->name('reports.generate');

// Inventory report
Route::get('reports/inventory', 'ReportsController@inventoryReport')->name('reports.inventory');

// Export inventory to PDF
Route::get('reports/inventory/export', 'ReportsController@exportInventory')->name('reports.inventory.export');

// Sales report
Route::get('reports/sales', 'ReportsController@salesReport')->name('reports.sales');

// Export sales to PDF
Route::get('reports/sales/export', 'ReportsController@exportSales')->name('reports.sales.export');

// no 'use' required in older projects; just reference controller by string
Route::get('reports', 'ReportsController@index')->name('reports.index');
Route::post('reports/generate', 'ReportsController@generate')->name('reports.generate');

Route::get('reports/inventory', 'ReportsController@inventoryReport')->name('reports.inventory');
Route::get('reports/sales', 'ReportsController@salesReport')->name('reports.sales');

Route::get('reports/supplier', 'ReportsController@supplierReport')->name('reports.supplier');
Route::get('reports/financial', 'ReportsController@financialReport')->name('reports.financial');

Route::get('reports/export/inventory', 'ReportsController@exportInventory')->name('reports.export.inventory');
Route::get('reports/export/sales', 'ReportsController@exportSales')->name('reports.export.sales');
Route::get('reports/export/supplier', 'ReportsController@exportSupplier')->name('reports.export.supplier');
Route::get('reports/export/financial', 'ReportsController@exportFinancial')->name('reports.export.financial');

Route::get('/employee/list', [EmployeeController::class, 'apiEmployees'])->name('api.employees');
Route::get('/employee', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employee/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employee', [EmployeeController::class, 'store'])->name('employees.store');

Route::patch('products/{id}/unarchive', 'ProductController@unarchive')
    ->name('products.unarchive');


Route::get('/money/sales/{id}', [MoneyController::class, 'show'])
    ->name('money.sales.show');

	Route::resource('user', 'UserController');
	Route::get('/apiUser', 'UserController@apiUsers')->name('api.users');

	Route::get('/dashboard', 'DashboardController@index')->name('dashboard')->middleware('auth');

	// Audit Logs (manager only)
	Route::get('/audit-logs', 'AuditLogController@index')->name('audit-logs.index');
	Route::get('/api/audit-logs', 'AuditLogController@apiAuditLogs')->name('api.audit-logs');
	Route::get('/audit-logs/export-pdf', 'AuditLogController@exportPdf')->name('audit-logs.export');

});
