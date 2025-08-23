<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\UserCookieCheckMiddleware;
use App\Http\Middleware\UserLoginCheckMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(UserLoginCheckMiddleware::class)->group(function(){
    Route::get('/register-page',[AuthController::class,'registerPage'])->name('register.page');
    Route::get('/login-page',[AuthController::class,'loginPage'])->name('login.page');
});

    Route::post('/register',[AuthController::class,'register'])->name('register'); //for use route name need to add name method
    Route::post('/login',[AuthController::class,'login'])->name('login');

Route::middleware('cookie-check')->group(function(){
    Route::get('/dashboard',[DashboardController::class,'dashboard'])->name('dashboard');
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
});