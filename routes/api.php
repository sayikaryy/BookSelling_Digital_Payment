<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\WebhookController;
use App\Http\Controllers\Api\AuthController;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/products', [ProductController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::post('/payments/generate-qr', [PaymentController::class, 'generateQr']);
    Route::get('/payments/{uuid}/status', [PaymentController::class, 'status']);
    Route::post('/payments/{uuid}/simulate-scan', [PaymentController::class, 'simulateScan']);
});

Route::post('/webhooks/gateway', [WebhookController::class, 'receive'])
    ->middleware('webhook.signature');
