<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;

Route::get('/', [PageController::class, 'home'])
    ->name('home');

Route::get('/about', [PageController::class, 'about'])
    ->name('about');

Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu');

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

// M4 - Customer Orders

Route::get('/orders/create', [OrderController::class, 'create'])
    ->name('orders.create');

Route::post('/orders', [OrderController::class, 'store'])
    ->name('orders.store');

Route::get('/orders/status', [OrderController::class, 'status'])
    ->name('orders.status');

// M5 - Administrator Authentication


// M5 - Administrator Authentication

Route::get(
    '/admin/login',
    [\App\Http\Controllers\Admin\AdminAuthController::class, 'showLogin']
)->name('admin.login');

Route::post(
    '/admin/login',
    [\App\Http\Controllers\Admin\AdminAuthController::class, 'login']
)->middleware('throttle:5,1')->name('admin.login.submit');

// M5 - Protected Administrator Pages

Route::prefix('admin')
    ->name('admin.')
    ->middleware(\App\Http\Middleware\AdminMiddleware::class)
    ->group(function () {

        Route::get(
            '/',
            [\App\Http\Controllers\Admin\DashboardController::class, 'index']
        )->name('dashboard');

        Route::post(
            '/logout',
            [\App\Http\Controllers\Admin\AdminAuthController::class, 'logout']
        )->name('logout');

        // Menu CRUD
        Route::resource(
            'menu',
            \App\Http\Controllers\Admin\MenuController::class
        )->except(['show']);

        // Order Management
        Route::get(
            '/orders',
            [\App\Http\Controllers\Admin\OrderController::class, 'index']
        )->name('orders.index');

        Route::patch(
            '/orders/{order}/status',
            [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus']
        )->name('orders.updateStatus');

    });

// M5 - Public JSON API

Route::get(
    '/api/catalog',
    [\App\Http\Controllers\CatalogApiController::class, 'index']
)->name('api.catalog');
