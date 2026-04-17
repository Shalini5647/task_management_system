<?php
use Illuminate\Supports\Facades\Routes;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;

// Register  api
Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout']);

//store
Route::middleware('auth:sanctum')->post('/tasks',[TaskController::class,'store']);

//Get
Route::middleware('auth:sanctum')->get('/tasks',[TaskController::class,'index']);

//Update
Route::middleware('auth:sanctum')->put('/tasks/{id}',[TaskController::class,'update']);

//delete
Route::middleware('auth:sanctum')->delete('/tasks/{id}',[TaskController::class,'destroy']);

//show
Route::middleware('auth:sanctum')->get('/tasks/{id}',[Taskcontroller::class,'show']);
