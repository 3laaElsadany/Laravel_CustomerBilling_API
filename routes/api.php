<?php

use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\InvoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'v1', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::apiResource('customers', CustomerController::class);
    Route::post('invoices/bulk-insert', [InvoiceController::class, 'bulkInsert']);
    Route::apiResource('invoices', InvoiceController::class)->only(['index', 'show']);
});
