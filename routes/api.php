<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\EmployeeController;




Route::post('/admin/register', [AuthController::class, 'register']);
Route::post('/admin/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::apiResource('employees',EmployeeController::class);

    });


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
