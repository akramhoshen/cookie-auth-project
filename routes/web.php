<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\UserCookieCheckMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register-page',[AuthController::class,'registerPage']);
Route::get('/login-page',[AuthController::class,'loginPage']);

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('cookie-check')->group(function(){
    Route::get('/dashboard',[DashboardController::class,'dashboard']);
    Route::post('/logout',[AuthController::class,'logout']);
});