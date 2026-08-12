<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);

    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

Route::prefix('profiles')->middleware('auth:api')->group(function () {
    Route::get('me', [ProfileController::class, 'me']);
    Route::put('me', [ProfileController::class, 'updateMe']);
    Route::post('me/avatar', [ProfileController::class, 'uploadAvatar']);
    Route::delete('me/avatar', [ProfileController::class, 'removeAvatar']);
    Route::get('{id}', [ProfileController::class, 'show']);
    Route::put('{id}', [ProfileController::class, 'update'])->middleware('role:owner,manager');
});

Route::middleware('auth:api')->group(function () {
    Route::middleware('role:owner,manager')->group(function () {
        Route::get('user-roles', [UserRoleController::class, 'index']);
        Route::delete('user-roles/{id}', [UserRoleController::class, 'destroy']);
        Route::get('users/{userId}/roles', [UserRoleController::class, 'rolesOfUser']);
        Route::post('users/{userId}/roles', [UserRoleController::class, 'assign']);
    });

    Route::get('roles/available', [UserRoleController::class, 'available'])->middleware('role:owner,manager');
});
