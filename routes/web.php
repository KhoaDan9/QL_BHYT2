<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CustomerController::class, 'index']);
Route::get('/them-khach-hang', function () {
    return view('createCustomer');
});
Route::get('/them-khach-hang-voi-excel', function () {
    return view('createCustomerWithExcel');
});

Route::post('/customer', [CustomerController::class, 'store']);
Route::post('/customer-excel', [CustomerController::class, 'importExcel']);
