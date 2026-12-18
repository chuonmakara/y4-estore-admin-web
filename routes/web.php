<?php

use App\Http\Controllers\Admin\Auth\AuthController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryController;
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
