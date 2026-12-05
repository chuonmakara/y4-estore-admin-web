<?php

use App\Http\Controllers\Admin\Auth\AuthController;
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
