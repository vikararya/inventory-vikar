<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\LocationController;
use App\Http\Controllers\API\ProductLocationController;
use App\Http\Controllers\API\MutationController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class,'login']);

// routes protected by sanctum
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout', [AuthController::class,'logout']);

    Route::apiResource('products', ProductController::class);
    Route::get('products/{product}/mutations', [ProductController::class,'mutations']);

    Route::apiResource('locations', LocationController::class);

    Route::apiResource('product-locations', ProductLocationController::class);

    Route::apiResource('mutations', MutationController::class)->only(['index','show','store']);
    Route::delete('mutations/{mutation}', [MutationController::class, 'destroy']);
Route::get('mutations/history/{userId}', [MutationController::class, 'historyByUser']);
    Route::get('users/{user}/mutations', [MutationController::class,'historyByUser']);
});
