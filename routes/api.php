<?php

use App\Http\Controllers\Api\IncomesController;
use App\Http\Controllers\Api\OrdersController;
use App\Http\Controllers\Api\SalesController;
use App\Http\Controllers\Api\StocksController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('api_key')->group(function (){
  Route::get('/sales', [SalesController::class,'index']);
    Route::get('/orders', [OrdersController::class,'index']);
    Route::get('/stocks', [StocksController::class,'index']);
    Route::get('/incomes', [IncomesController::class,'index']);
});
