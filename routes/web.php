<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminSectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::get('/admin/{section}', AdminSectionController::class)->whereIn('section', ['orders', 'products', 'categories', 'customers', 'delivery', 'payments', 'reports', 'settings'])->name('admin.section');
