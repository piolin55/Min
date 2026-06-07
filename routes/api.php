<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReporteController;

Route::get('/ping', function () {
    return response()->json([
        'message' => 'API funcionando correctamente'
    ]);
});

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/auth/google', [AuthController::class, 'googleLogin']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/reportes', [ReporteController::class, 'index']);
    Route::post('/reportes', [ReporteController::class, 'store']);

    Route::get('/reportes/{id}', [ReporteController::class, 'show']);
    Route::post('/reportes/{id}', [ReporteController::class, 'update']);

    Route::delete('/reportes/{id}', [ReporteController::class, 'destroy']);

});
