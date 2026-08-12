<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\StoreController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\UserRoleController;
use App\Http\Controllers\Api\WarehouseController;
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

// ============================================================
// Phase 2: Master Data
// ============================================================

Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/tree', [CategoryController::class, 'tree']);
Route::get('categories/{id}', [CategoryController::class, 'show']);
Route::middleware('auth:api')->group(function () {
    Route::middleware('role:owner')->group(function () {
        Route::post('categories', [CategoryController::class, 'store']);
        Route::put('categories/{id}', [CategoryController::class, 'update']);
        Route::delete('categories/{id}', [CategoryController::class, 'destroy']);
    });
});

Route::middleware('auth:api')->group(function () {
    Route::get('stores', [StoreController::class, 'index']);
    Route::get('stores/{id}', [StoreController::class, 'show']);
    Route::get('stores/{id}/employees', [StoreController::class, 'employees'])->middleware('role:manager,owner');
    Route::middleware('role:owner')->group(function () {
        Route::post('stores', [StoreController::class, 'store']);
        Route::put('stores/{id}', [StoreController::class, 'update']);
        Route::delete('stores/{id}', [StoreController::class, 'destroy']);
    });
});

Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,owner')->group(function () {
        Route::get('employees', [EmployeeController::class, 'index']);
        Route::get('employees/technicians', [EmployeeController::class, 'technicians']);
        Route::get('employees/{id}', [EmployeeController::class, 'show']);
        Route::get('employees/{id}/performance', [EmployeeController::class, 'performance']);
        Route::put('employees/{id}', [EmployeeController::class, 'update']);
        Route::put('employees/{id}/status', [EmployeeController::class, 'updateStatus']);
    });
    Route::post('employees', [EmployeeController::class, 'store'])->middleware('role:owner');
    Route::delete('employees/{id}', [EmployeeController::class, 'destroy'])->middleware('role:owner');
});

Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('customers', [CustomerController::class, 'index']);
        Route::get('customers/{id}', [CustomerController::class, 'show']);
        Route::get('customers/{id}/loyalty-points', [CustomerController::class, 'loyaltyPoints']);
        Route::post('customers', [CustomerController::class, 'store']);
        Route::put('customers/{id}', [CustomerController::class, 'update']);
    });
    Route::delete('customers/{id}', [CustomerController::class, 'destroy'])->middleware('role:owner');
    Route::put('customers/{id}/tier', [CustomerController::class, 'updateTier'])->middleware('role:manager,owner');
});

Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('warehouses', [WarehouseController::class, 'index']);
        Route::get('warehouses/{id}', [WarehouseController::class, 'show']);
    });
    Route::post('warehouses', [WarehouseController::class, 'store'])->middleware('role:owner');
    Route::put('warehouses/{id}', [WarehouseController::class, 'update'])->middleware('role:manager,owner');
    Route::delete('warehouses/{id}', [WarehouseController::class, 'destroy'])->middleware('role:owner');
});

Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('suppliers', [SupplierController::class, 'index']);
        Route::get('suppliers/{id}', [SupplierController::class, 'show']);
    });
    Route::post('suppliers', [SupplierController::class, 'store'])->middleware('role:manager,owner');
    Route::put('suppliers/{id}', [SupplierController::class, 'update'])->middleware('role:manager,owner');
    Route::put('suppliers/{id}/status', [SupplierController::class, 'updateStatus'])->middleware('role:manager,owner');
    Route::delete('suppliers/{id}', [SupplierController::class, 'destroy'])->middleware('role:owner');
});
