<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')->middleware(['auth','auth_check','verified'])->name('dashboard');

require __DIR__.'/settings.php';

Route::get('admin_dashboard',[AdminController::class,'adminDashboard'])->middleware(['auth','auth_check','verified'])->name('admin_dashboard');