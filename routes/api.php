<?php

use App\Http\Controllers\CustomerController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [CustomerController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/', [CustomerController::class, 'index']);

    Route::post('/customer', [CustomerController::class, 'store']);
    Route::post('/customer-excel', [CustomerController::class, 'importExcel']);
    Route::put('/customer/{customer}', [CustomerController::class, 'update']);
    Route::delete('/customer/{id}', [CustomerController::class, 'delete']);

});





