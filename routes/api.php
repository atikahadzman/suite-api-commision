<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RatesController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\SalesController;

Route::get('/ping', function () {
    return 'API OK';
});

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('user', UserController::class);
    Route::apiResource('rates', RatesController::class);
    Route::apiResource('roles', RolesController::class);
    Route::apiResource('sales', SalesController::class);
    Route::get('/managers', [UserController::class, 'managerList']);
});