<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;

Route::get('/health', fn() => ['ok' => true, 'ts' => now()->toDateTimeString()]);

// Products (for Admin + Customer apps)
Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);

// Orders (for Customer + POS apps)
Route::get('/orders', [OrderController::class, 'index']); // filter by ?status=pending
Route::post('/orders', [OrderController::class, 'store']); // customer places order
Route::get('/orders/{id}', [OrderController::class, 'show']); // view details
Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus']); // POS/admin updates status
