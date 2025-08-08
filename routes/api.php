<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SmsWebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('api')->group(function () {
    
    // SMS Webhooks (no authentication required for provider webhooks)
    Route::prefix('sms')->group(function () {
        Route::post('/webhook/incoming', [SmsWebhookController::class, 'incoming'])->name('sms.webhook.incoming');
        Route::post('/webhook/status', [SmsWebhookController::class, 'status'])->name('sms.webhook.status');
    });
    
    // Authenticated API routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', function (Request $request) {
            return $request->user();
        });
    });
});