<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WithdrawalController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/products',[ProductController::class,'index']);

Route::get('/wallet/balance/{userId}',[
    WalletController::class,
    'balance'
]);

Route::post('/wallet/add-money',[
    WalletController::class,
    'addMoney'
]);

Route::post('/orders',[
    OrderController::class,
    'placeOrder'
]);

Route::post('/withdrawals', [
    WithdrawalController::class,
    'requestWithdrawal'
]);

Route::get(
    '/withdrawals',
    [WithdrawalController::class,'index']
);

Route::get(
    '/wallet/transactions/{userId}',
    [WithdrawalController::class, 'transactionLogs']
);