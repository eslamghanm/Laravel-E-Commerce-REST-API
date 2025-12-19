<?php
use App\Http\Controllers\Api\AuthController;
use Illuminate\support\facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;



// Auth routes
Route::post('/signup',[AuthController::class ,'singup']) ;
Route::post('/signin',[AuthController::class ,'signin']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
// product routes
Route::get('/products',[ProductController::class ,'index']);
Route::get('/products/{id}',[ProductController::class ,'show']);

// cart routes
Route::middleware('auth:sanctum')->group(function (){
    Route::get('/cart',[CartController::class ,'index']);
    Route::post('/cart/add',[CartController::class ,'store']);
    Route::patch('/cart/{product}',[CartController::class ,'update']);
    Route::delete('/cart/{product}',[CartController::class ,'destroy']);
});

// order routes 
use App\Http\Controllers\Api\OrderController;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
});

