<?php
use Illuminate\Supports\Facades\Routes;
use App\Http\Controllers\AuthController;

// Register  api
Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout']);