<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UsageController;


/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/



Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/get-plans', [PlanController::class, 'get_plans']);
Route::get('/update-subscription', [SubscriptionController::class, 'checkAndUpdateSubscriptions']);

Route::middleware('api.auth')->group(function () {
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe']);
    Route::get('/subscription', [SubscriptionController::class, 'mySubscription']);

    Route::post('/usage/consume', [UsageController::class, 'consume']);
    Route::get('/usage/stats', [UsageController::class, 'stats']);
});
