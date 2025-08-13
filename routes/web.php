<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register-page',[AuthController::class,'registerPage']);
Route::get('/login-page',[AuthController::class,'loginPage']);

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::get('/dashboard',[DashboardController::class,'dashboard']);