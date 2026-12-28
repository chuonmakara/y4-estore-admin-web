<?php

use App\Http\Controllers\Admin\Auth\AuthController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\CustomerController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/admin/dashboard', function () {
        return response()
            ->view('admin.dashboard.index')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    })->name('dashboard');

    $pages = [
        'customers' => 'Customers',
        'inventory' => 'Inventory',
        'orders' => 'Orders',
        'payments' => 'Payments',
        'products' => 'Products',
        'reports' => 'Reports',
        'roles' => 'Roles',
        'settings' => 'Settings',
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