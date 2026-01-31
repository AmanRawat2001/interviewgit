<?php

use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::get('user_listing',[AdminController::class,'user_listing'])->middleware('auth:api');

Route::post('/login', [AdminController::class, 'login_user_api']);
