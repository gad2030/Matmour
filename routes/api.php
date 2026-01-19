<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\CitizenRequestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Citizen Requests API (Public)
Route::get('requests', [CitizenRequestController::class, 'index']);
Route::post('requests', [CitizenRequestController::class, 'store']);
Route::get('requests/{citizenRequest}', [CitizenRequestController::class, 'show']);

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::match(['put', 'patch'], 'requests/{citizenRequest}', [CitizenRequestController::class, 'update']);
    Route::delete('requests/{citizenRequest}', [CitizenRequestController::class, 'destroy']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
Route::get('statistics', [CitizenRequestController::class, 'statistics']);

// Categories
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/suggest', [CategoryController::class, 'suggest']); // New Endpoint
Route::get('/categories/{category}', [CategoryController::class, 'show']);

// Chat API
Route::post('chat', [ChatController::class, 'send']);
Route::get('chat/history', [ChatController::class, 'history']);
