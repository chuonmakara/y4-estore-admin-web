<?php

use App\Http\Controllers\Admin\Auth\AuthController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/admin/catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::post('/admin/catalog/categories', [CatalogController::class, 'storeCategory'])->name('catalog.categories.store');
    Route::post('/admin/catalog/brands', [CatalogController::class, 'storeBrand'])->name('catalog.brands.store');

    Route::get('/admin/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/admin/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/admin/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])
        ->whereNumber('product')
        ->name('products.edit');
    Route::put('/admin/products/{product}', [ProductController::class, 'update'])
        ->whereNumber('product')
        ->name('products.update');
    Route::get('/admin/products/{product}', [ProductController::class, 'show'])
        ->whereNumber('product')
        ->name('products.show');

    Route::get('/admin/search', [SearchController::class, 'index'])->name('admin.search');

    Route::get('/admin/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::patch('/admin/settings/store', [SettingsController::class, 'updateStore'])->name('settings.store.update');
    Route::patch('/admin/settings/notifications', [SettingsController::class, 'updateNotifications'])->name('settings.notifications.update');
    Route::patch('/admin/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
    Route::patch('/admin/settings/security', [SettingsController::class, 'updateSecurity'])->name('settings.security.update');

    Route::get('/admin/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/admin/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('/admin/inventory/stock-in', [InventoryController::class, 'stockIn'])->name('inventory.stock-in');
    Route::post('/admin/inventory/stock-in', [InventoryController::class, 'storeStockIn'])->name('inventory.stock-in.store');
    Route::get('/admin/inventory/stock-out', [InventoryController::class, 'stockOut'])->name('inventory.stock-out');
    Route::post('/admin/inventory/stock-out', [InventoryController::class, 'storeStockOut'])->name('inventory.stock-out.store');
    Route::get('/admin/inventory/low-stock', [InventoryController::class, 'lowStock'])->name('inventory.low-stock');

    $pages = [
        'customers' => 'Customers',
        'orders' => 'Orders',
        'payments' => 'Payments',
        'reports' => 'Reports',
        'roles' => 'Roles',
        'staff' => 'Staff',
    ];

    foreach ($pages as $slug => $title) {
        Route::get("/admin/{$slug}", function () use ($slug, $title) {
            return response()
                ->view('admin.placeholder', [
                    'title' => $title,
                    'slug' => $slug,
                    'description' => "Manage {$title} for your store.",
                ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache');
        })->name("{$slug}.index");
    }

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});

// Order Management route

Route::controller(OrderController::class)->prefix('admin/orders')->name('orders.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{order}', 'show')->name('show');
    Route::post('/{order}/confirm', 'confirm')->name('confirm');
    Route::post('/{order}/prepare', 'prepare')->name('prepare');
    Route::post('/{order}/ship', 'ship')->name('ship');
    Route::post('/{order}/deliver', 'deliver')->name('deliver');
    Route::post('/{order}/cancel', 'cancel')->name('cancel');
});

// Payment Management route

Route::controller(PaymentController::class)->prefix('admin/payments')->name('payments.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/export', 'export')->name('export');

    Route::get('/{payment}', 'show')->name('show');
Route::post('/{payment}/verify', 'verify')->name('verify');
Route::post('/{payment}/approve', 'approve')->name('approve');
Route::post('/{payment}/reject', 'reject')->name('reject');
Route::post('/{payment}/cash-received', 'markCashReceived')->name('cash');
Route::post('/{payment}/refund', 'refund')->name('refund');
});

// Customer Management route 
Route::controller(CustomerController::class)->prefix('admin/customers')->name('customers.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{customer}', 'show')->name('show');
    Route::post('/{customer}/disable', 'disable')->name('disable');
    Route::post('/{customer}/enable', 'enable')->name('enable');
    Route::post('/{customer}/reset-link', 'sendResetLink')->name('reset');
});