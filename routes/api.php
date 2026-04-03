<?php

use App\Http\Controllers\DeviceController;
use App\Http\Controllers\FideliteController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ParrainageController;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::apiResource('annonces', App\Http\Controllers\AnnonceController::class);
Route::post('/register-device', [DeviceController::class, 'store']);

Route::get('notifications', [NotificationController::class, 'index']);
Route::post('notifications/{notification_id}/markAsRead', [NotificationController::class, 'markAsRead']);
Route::post('notifications/markAsUnread', [NotificationController::class, 'markAsUnread']);
Route::post('notifications/markAllAsRead', [NotificationController::class, 'markAllAsRead']);

Route::get('notifications/send', [NotificationController::class, 'sendToUser']);
Route::get('notifications/delete', [NotificationController::class, 'delete']);


Route::get('/services', [DeviceController::class, 'index']);
Route::get('/all_services', [DeviceController::class, 'showAll']);
Route::post('/admin/services/{id}/toggle-block', [DeviceController::class, 'toggleBlock']);


Route::prefix('fidelite')->group(function() {
    Route::get('/historique/{userId}', [FideliteController::class, 'historique']);
    Route::put('/ratio/{programmeId}', [FideliteController::class, 'updateRatio']);
});


Route::prefix('parrainage')->group(function() {
    Route::get('/historique', [ParrainageController::class, 'historique']);
    Route::put('/points/{filleulId}', [ParrainageController::class, 'updatePoints']);
});
