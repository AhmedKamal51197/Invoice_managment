<?php

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\UserController;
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

Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    Route::controller(InvoiceController::class)->group(function () {
        Route::prefix('contracts/{contract}')->group(function () {
            Route::post('/invoices', 'store');
            Route::get('/invoices', 'index');
            Route::get('/summary', 'summary');
        });
        Route::prefix('invoices/{invoice}')->group(function () {
            Route::get('/', 'show');
            Route::post('/payments', 'recordPayment');
        });
    });
});

Route::post('/login', [UserController::class, 'login']);
